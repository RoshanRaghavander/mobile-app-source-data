<?php

namespace App\Http\Middleware;

use App\Services\FirebaseAuthService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class FirebaseAuthenticate
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    protected $firebaseAuth;

    public function __construct(FirebaseAuthService $firebaseAuth)
    {
        $this->firebaseAuth = $firebaseAuth;
    }

    public function handle(Request $request, Closure $next)
    {
        $idToken = $request->bearerToken() ?? $request->input('token');

        if (!$idToken) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $verifiedToken = $this->firebaseAuth->verifyIdToken($idToken);

        if (!$verifiedToken) {
            return response()->json(['error' => 'Invalid token'], 401);
        }

        $firebaseUser = $this->firebaseAuth->getUser($verifiedToken->claims()->get('sub'));

        if (!$firebaseUser) {
            return response()->json(['error' => 'User not found'], 404);
        }

        // Find or create local user
        $user = \App\Models\User::firstOrCreate(
            ['firebase_uid' => $firebaseUser->uid],
            [
                'name' => $firebaseUser->displayName ?? '',
                'email' => $firebaseUser->email ?? '',
                'phone_number' => $firebaseUser->phoneNumber ?? null,
                'login_provider' => $firebaseUser->providerData[0]->providerId ?? null,
            ]
        );

        Auth::login($user);

        return $next($request);
    }
}
