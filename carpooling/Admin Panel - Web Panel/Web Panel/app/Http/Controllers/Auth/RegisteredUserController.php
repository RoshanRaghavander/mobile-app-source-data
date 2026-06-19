<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Services\FirebaseAuthService;
use App\Services\FirebaseService;
use Google\Cloud\Core\Exception\NotFoundException;
use Throwable;
use Illuminate\Support\Str;

class RegisteredUserController extends Controller
{
    protected $firestore;
    protected $firebaseAuth;


    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'firebase_uid' => 'required|string',
            'phone_number' => 'nullable|string',
            'email' => 'nullable|email',
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|string',
            'login_provider' => 'required|string|in:google,phone',
            'country_code' => 'nullable|string'
        ]);

        $user = User::where('firebase_uid',$validated['firebase_uid'])->first();
        if (!$user) {
            $user = User::create([
                'name' => "{$validated['first_name']} {$validated['last_name']}",
                'email' => $validated['email'],
                'password' => Hash::make(Str::random(16)),
                'firebase_uid' => $validated['firebase_uid'],
                'phone_number' => $validated['phone_number'],
                'login_provider' => $validated['login_provider']
            ]);
        }

        event(new Registered($user));
        Auth::login($user);

        return response()->json([
            'success' => true,
            'redirect' => route('home.index')
        ]);
    }
}
