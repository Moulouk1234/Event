<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PasswordResetController extends Controller
{
    // Show the password reset form
   

    // Handle the password reset logic
    public function resetPassword(Request $request)
    {
        // Validate the request data
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'password' => 'required|confirmed|min:8',
        ]);
        

        if ($validator->fails()) {
            return redirect()->route('forgotPassword')
                 ->withErrors($validator)
                 ->withInput();
        }

        // Get the user by email
        $user = User::where('email', $request->email)->first();

        // Check if the user exists and update the password
        if ($user) {
            $user->password = Hash::make($request->password); // Hash the new password
            $user->save(); // Save the user with the updated password

            // Log the user in (optional)
            Auth::login($user);

            // Redirect or send a success message
            return redirect()->route('connexion')->with('success', 'Password reset successfully!');
        }

        return redirect()->route('forgotPassword')->with('error', 'Something went wrong!');
    }

    public function showForgotPasswordForm()
    {
        return view('forgotPassword');
    }
}

