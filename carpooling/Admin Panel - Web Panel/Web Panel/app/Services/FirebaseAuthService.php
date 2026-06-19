<?php

namespace App\Services;

use Kreait\Firebase\Auth;
use Kreait\Firebase\Exception\Auth\FailedToVerifyToken;
use Kreait\Firebase\Exception\Auth\UserNotFound;
use Kreait\Firebase\Factory;
use Kreait\Firebase\ServiceAccount;

class FirebaseAuthService
{
    protected $firebaseAuth;

    public function __construct()
    {
        $factory = (new Factory)->withServiceAccount(config('firebase.credentials.file'));
        $this->firebaseAuth = $factory->createAuth();
    }

    public function verifyIdToken(string $idToken)
    {
        try {
            return $this->firebaseAuth->verifyIdToken($idToken);
        } catch (FailedToVerifyToken $e) {
            return null;
        }
    }

    public function getUser(string $uid)
    {
        try {
            return $this->firebaseAuth->getUser($uid);
        } catch (UserNotFound $e) {
            return null;
        }
    }

    public function createUser(array $properties)
    {
        return $this->firebaseAuth->createUser($properties);
    }

    public function updateUser(string $uid, array $properties)
    {
        return $this->firebaseAuth->updateUser($uid, $properties);
    }
}