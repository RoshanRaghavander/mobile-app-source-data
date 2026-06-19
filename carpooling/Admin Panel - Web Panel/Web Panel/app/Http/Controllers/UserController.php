<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Services\FirebaseService;

class UserController extends Controller
{
    protected $firebase;

    public function __construct(FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }
    public function index(): View
    {
        $user = auth()->user();
        $firebaseUserData = $this->firebase->getDocument('users', $user->firebase_uid);

         return view('profile.profile', [
            'userData' => $firebaseUserData
        ]);
    }
       public function update(Request $request)
    {
        $user = auth()->user();
        
        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone_number' => 'required|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:Mr.,Ms./Mrs.,I’d rather not say',
            'bio' => 'nullable|string|max:1000',
        ]);

        // Update local database
        $user->update([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'phone_number' => $data['phone_number'],
        ]);

        return response()->json(['message' => trans('lang.profile_updated_successfully')]);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = auth()->user();

        // Verify current password
        if (!\Hash::check($request->current_password, $user->password)) {
            return response()->json(['message' => trans('lang.current_password_is_incorrect')], 422);
        }

        // Update password
        $user->password = \Hash::make($request->new_password);
        $user->save();

        return response()->json(['message' => trans('lang.password_updated_successfully')]);
    }
}
