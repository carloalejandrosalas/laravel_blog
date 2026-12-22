<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterAccountRequest;
use App\Models\User;
use App\Models\VerifyEmailToken;
use App\Notifications\VerifyEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //
    public function showLoginForm()
    {
        return view('pages.auth.login');
    }

    public function login()
    {
        Auth::attempt(request()->only('email', 'password'));

        if (Auth::check()) {
            $user = Auth::user();

            if ($user->email_verified_at === null) {
                Auth::logout();

                return back()->withErrors([
                    'email' => 'Verify your email before logging in.',
                ]);
            }

            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'The email or password is incorrect.',
        ]);
    }

    public function showRegisterForm()
    {
        return view('pages.auth.register');
    }

    public function register(RegisterAccountRequest $request)
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $token = bin2hex(random_bytes(32));

        // Store the verification token in the database or cache
        VerifyEmailToken::create([
            'email' => $user->email,
            'token' => $token,
            'expires_at' => now()->addHours(24),
        ]);

        // Notify the user to verify their email address
        $user->notify(new VerifyEmail($token));

        // Redirect to login page after registration with message
        return redirect('/login')
            ->with('status', 'Account created successfully. Please verify your email before logging in.');
    }

    public function verifyEmail(Request $request)
    {
        $token = $request->query('token');

        $verifyEmailToken = VerifyEmailToken::where('token', $token)
            ->where('expires_at', '>', now())
            ->first();

        if (! $verifyEmailToken) {
            return redirect('/login')->withErrors([
                'email' => 'Invalid or expired verification token.',
            ]);
        }

        $user = User::where('email', $verifyEmailToken->email)->first();
        if ($user) {
            $user->email_verified_at = now();
            $user->save();
        }

        $verifyEmailToken->delete();

        return redirect('/login')->with('status', 'Email verified successfully. You can now log in.');
    }

    public function logout()
    {
        Auth::logout();

        return redirect('/');
    }
}
