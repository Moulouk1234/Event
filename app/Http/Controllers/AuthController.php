<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Log;
use App\Mail\FogotPasswodMail;
class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }
    public function login(Request $request)
    {
        // Validate login request
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);
    
        if (Auth::attempt($request->only('email', 'password'))) {
            $user = Auth::user();
    
            $user->connecte = 1;
            $user->save();
    
            \Mail::raw('You have successfully logged in!', function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('Success Login');
            });
    
            if ($user->role == 1) {
                return redirect()->intended('dashboard')->with('success', 'Connexion réussie !');
            } else {
                return redirect()->intended('/')->with('success', 'Connexion réussie !');
            }
        }
    
        return redirect()->back()->withErrors(['email' => 'Identifiants invalides'])->withInput();
    }
    
    public function logout(Request $request)
    {
        $user = Auth::user();
    
        if ($user) {
            $user->connecte = 0;
            $user->save(); // Enregistrer les modifications
        }
    
        Auth::logout();
    
        return redirect('/')->with('success', 'Déconnexion réussie !');
    }
    
   
/*
public function sendResetLinkEmail(Request $request)
{
    $user=User::where('email','=',$request->email)->first();
if(!empty($user))
{
    $user->remember_token=str::random(40);
    $user->save();
    Mail::to($user->email)->send(new FogotPasswodMail($user));
    return redirect()->back()->with('success',"Please check your email and reset your password");
}
else{
    return redirect()->back()->with('error',"Eamial not found in the system");
}
}*/
public function sendResetLinkEmail(Request $request)
{
    // Validate email
    $request->validate(['email' => 'required|email|exists:users,email']);

    // Log email being processed
    Log::info('Sending password reset link to: ' . $request->email);

    // Send reset link
    $status = Password::sendResetLink(
        $request->only('email')
    );

    // Log the status of the sending process
    Log::info('Password reset link status: ' . $status);

    return $status === Password::RESET_LINK_SENT
        ? back()->with('success', __($status))
        : back()->withErrors(['email' => __($status)]);
}
public function destroy(Request $request)
{

    $user = Auth::user();
    $user->delete();
    Auth::logout();
    return redirect('/')->with('success', 'Your account has been successfully deleted.');
}
}

