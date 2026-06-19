<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Kreait\Firebase\Factory;
use Google_Client;

class FirebaseService
{
    protected $firebase;
    protected $projectId;
    protected $accessToken;

    public function __construct()
    {
        $credentialsPath = storage_path('app/private/firebase/credentials.json');
        $credentials = json_decode(file_get_contents($credentialsPath), true);
        $this->projectId = $credentials['project_id'];

        $this->firebase = (new Factory)->withServiceAccount($credentialsPath);
        $this->accessToken = $this->getGoogleAccessToken($credentialsPath);
    }

    // Firestore instance
    public function getFirestore()
    {
        return $this->firebase->createFirestore()->database();
    }

    // Firebase Messaging
    public function getMessaging()
    {
        return $this->firebase->createMessaging();
    }

    // Firebase Authentication
    public function getAuth()
    {
        return $this->firebase->createAuth();
    }

    // ✅ Get a Firestore document
   // In your FirebaseService class
    public function getDocument(string $collection, string $documentId)
    {
        $database = env('FIREBASE_DB', '(default)');
        $url = "https://firestore.googleapis.com/v1/projects/{$this->projectId}/databases/{$database}/documents/{$collection}/{$documentId}";

        $response = Http::withToken($this->accessToken)->get($url);

        if ($response->successful()) {
            $data = $response->json();
            return $this->decodeFirestoreData($data['fields'] ?? []);
        }

        return null;
    }

    protected function decodeFirestoreData(array $fields): array
    {
        $decoded = [];
        
        foreach ($fields as $key => $field) {
            $type = array_key_first($field);
            $value = $field[$type];
            
            switch ($type) {
                case 'stringValue':
                case 'timestampValue':
                    $decoded[$key] = $value;
                    break;
                case 'integerValue':
                    $decoded[$key] = (int)$value;
                    break;
                case 'doubleValue':
                    $decoded[$key] = (float)$value;
                    break;
                case 'booleanValue':
                    $decoded[$key] = (bool)$value;
                    break;
                case 'mapValue':
                    $decoded[$key] = $this->decodeFirestoreData($value['fields'] ?? []);
                    break;
                case 'arrayValue':
                    $decoded[$key] = $value['values'] ?? [];
                    break;
                case 'nullValue':
                    $decoded[$key] = null;
                    break;
                default:
                    $decoded[$key] = $value;
            }
        }
        
        return $decoded;
    }

    // ✅ Set (create or replace) a Firestore document
    public function setDocument(string $collection, string $documentId, array $data)
    {
        $database = env('FIREBASE_DB', '(default)');
        $url = "https://firestore.googleapis.com/v1/projects/{$this->projectId}/databases/{$database}/documents/{$collection}/{$documentId}";

        $payload = [
            'fields' => $this->encodeFirestoreData($data),
        ];

        $response = Http::withToken($this->accessToken)->patch($url, $payload);

        return $response->successful() ? $response->json() : null;
    }

    // ✅ Update a Firestore document (partial update)
public function updateDocument(string $collection, string $documentId, array $data)
{
    $updateMaskPaths = $this->generateFieldPaths($data);

    $database = env('FIREBASE_DB', '(default)');
    $url = "https://firestore.googleapis.com/v1/projects/{$this->projectId}/databases/{$database}/documents/{$collection}/{$documentId}";

    $payload = [
        'fields' => $this->encodeFirestoreData($data),
        'updateMask' => [
            'fieldPaths' => $updateMaskPaths
        ]
    ];

    $response = Http::withToken($this->accessToken)
        ->withHeaders([
            'Content-Type' => 'application/json',
        ])
        ->patch($url, $payload);

    if (!$response->successful()) {
        throw new \Exception("Firestore update failed: " . $response->body());
    }

    return $response->json();
}



protected function generateFieldPaths(array $data, string $prefix = ''): array
{
    $paths = [];
    foreach ($data as $key => $value) {
        $currentPath = $prefix ? "{$prefix}.{$key}" : $key;
        
        if (is_array($value) && !$this->isAssoc($value)) {
            // For array values
            $paths[] = $currentPath;
        } elseif (is_array($value)) {
            // For nested maps
            $paths = array_merge($paths, $this->generateFieldPaths($value, $currentPath));
        } else {
            $paths[] = $currentPath;
        }
    }
    return $paths;
}

protected function isAssoc(array $arr): bool
{
    if (array() === $arr) return false;
    return array_keys($arr) !== range(0, count($arr) - 1);
}

protected function encodeFirestoreData(array $data): array
{
    $encoded = [];
    foreach ($data as $key => $value) {
        if (is_string($value)) {
            $encoded[$key] = ['stringValue' => $value];
        } elseif (is_bool($value)) {
            $encoded[$key] = ['booleanValue' => $value];
        } elseif (is_int($value)) {
            $encoded[$key] = ['integerValue' => $value];
        } elseif (is_float($value)) {
            $encoded[$key] = ['doubleValue' => $value];
        } elseif (is_array($value)) {
            if ($this->isAssoc($value)) {
                $encoded[$key] = ['mapValue' => ['fields' => $this->encodeFirestoreData($value)]];
            } else {
                $encoded[$key] = ['arrayValue' => ['values' => array_map(function($item) {
                    if (is_string($item)) return ['stringValue' => $item];
                    if (is_bool($item)) return ['booleanValue' => $item];
                    if (is_int($item)) return ['integerValue' => $item];
                    if (is_float($item)) return ['doubleValue' => $item];
                    if (is_array($item)) return ['mapValue' => ['fields' => $this->encodeFirestoreData($item)]];
                    return ['nullValue' => null];
                }, $value)]];
            }
        } elseif (is_null($value)) {
            $encoded[$key] = ['nullValue' => null];
        }
    }
    return $encoded;
}


    // ✅ Delete a Firestore document
    public function deleteDocument(string $collection, string $documentId)
    {
        $database = env('FIREBASE_DB', '(default)');
        $url = "https://firestore.googleapis.com/v1/projects/{$this->projectId}/databases/{$database}/documents/{$collection}/{$documentId}";
        $response = Http::withToken($this->accessToken)->delete($url);

        return $response->successful();
    }

    // ✅ Add a new document with auto ID
    public function addDocument(string $collection, array $data)
    {
        if (!isset($data['id'])) {
            throw new \InvalidArgumentException('Document ID is required in the data (as "id").');
        }

        $documentId = $data['id'];

        $database = env('FIREBASE_DB', '(default)');
        $url = "https://firestore.googleapis.com/v1/projects/{$this->projectId}/databases/{$database}/documents/{$collection}/{$documentId}";

        $payload = [
            'fields' => $this->encodeFirestoreData($data),
        ];

        $response = Http::withToken($this->accessToken)->patch($url, $payload);

        return $response->successful() ? $response->json() : null;
    }

    // 🔑 Get Google Access Token
    protected function getGoogleAccessToken($credentialsPath)
    {
        putenv("GOOGLE_APPLICATION_CREDENTIALS={$credentialsPath}");

        $client = new Google_Client();
        $client->useApplicationDefaultCredentials();
        $client->addScope('https://www.googleapis.com/auth/datastore');

        return $client->fetchAccessTokenWithAssertion()['access_token'];
    }
}
