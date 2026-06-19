<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Services\FirebaseAuthService;
use App\Services\FirebaseService;
use Google\Cloud\Core\Exception\NotFoundException;
use Throwable;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    protected $firestore;
    protected $firebaseAuth;

    public function firebaseLogin(Request $request)
    {
        $data = $request->validate([
            'id_token' => 'required|string',
            'loginType' => 'required|string',
            'name' => 'nullable|string',
            'email' => 'nullable|email',
            'phoneNumber' => 'nullable|string',
            'countryCode' => 'nullable|string',
        ]);

        try {
            $user = User::where('firebase_uid', $data['id_token'])
                        ->orderBy('id', 'desc')
                        ->first();


            if (!$user) {

                $user = User::create([
                    'name' => $data['name'] ?? '',
                    'email' => $data['email'],
                    'password' => Hash::make(Str::random(12)), // temp password
                    'firebase_uid' => $data['id_token'],
                    'phone_number' => $data['phoneNumber'] ?? null,
                    'login_provider' => $data['loginType'],
                ]);

                event(new Registered($user));
            }

            Auth::login($user);

            return response()->json([
                'success' => true,
                'redirect' => route('home.index'),
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Login failed.',
                'error' => $e->getMessage(),
            ], 401);
        }
    }
    public function socialsignup(Request $request)
    {

        $phoneNumber = $request->input('phoneNumber', '');
        $uuid = $request->input('uuid', '');
        $firstName = $request->input('firstName', '');
        $lastName = $request->input('lastName', '');
        $email = $request->input('email', '');
        $photoURL = $request->input('photoURL', '');
        $createdAt = $request->input('createdAt', '');

        if (\Auth::check()) {
            return redirect(route('home.index'));
        } else {
            return view('auth.socialsignup', compact('uuid','phoneNumber', 'firstName', 'lastName', 'email', 'photoURL', 'createdAt'));
        }
    }

}
