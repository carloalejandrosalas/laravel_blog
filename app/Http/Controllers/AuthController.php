<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterAccountRequest;
use App\Models\User;
use App\Models\VerifyEmailToken;
use App\Notifications\VerifyEmail;
use App\Notifications\VerifyYourNewEmail;
use App\Services\VerifyTokenService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

class AuthController extends Controller
{
    /**
     * Show the login form.
     * GET /login
     */
    public function showLoginForm()
    {
        // Redirect authenticated users away to home page.
        if (Auth::check()) {
            return redirect('/');
        }

        // Show the login form to guests only.
        return view('pages.auth.login');
    }

    /**
     * Handle the login request.
     * POST /login
     */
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

    /**
     * Show the registration form.
     * GET /register
     */
    public function showRegisterForm()
    {
        return view('pages.auth.register');
    }

    /**
     * Handle the registration request.
     * POST /register
     */
    public function register(RegisterAccountRequest $request)
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $token = VerifyTokenService::generateToken();

        // Store the verification token in the database or cache
        VerifyTokenService::enrollNewToken($user->email, $token);

        // Notify the user to verify their email address
        $user->notify(new VerifyEmail($token));

        // Redirect to login page after registration with message
        return redirect('/login')
            ->with('status', 'Account created successfully. Please verify your email before logging in.');
    }

    /**
     * Verify the user's email address.
     * GET /email/verify
     */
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

    /**
     * Show the user's profile page.
     * GET /profile
     */
    public function profile()
    {
        return view('auth.profile');
    }

    /**
     * Update the authenticated user's profile information.
     * PUT /profile
     * Requires authentication.
     */
    public function updateProfile(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
        ]);

        // Append the new name to the user model.
        $user->name = $data['name'];

        // Return to profile with email verification message if email changes.
        if ($user->email !== $data['email']) {
            $user->email = $data['email'];
            $user->email_verified_at = null;

            $token = VerifyTokenService::generateToken();

            VerifyTokenService::enrollNewToken($data['email'], $token);

            Notification::send($user, new VerifyYourNewEmail($token));

            // If all went well, save the user and return with status message.
            $user->save();

            return back()->with('status-profile', 'Profile updated successfully. Please verify your new email address.');
        }

        $user->save();

        return back()->with('status-profile', 'Profile updated successfully.');
    }

    /**
     * Change the authenticated user's password.
     * PUT /profile/password
     * Requires authentication.
     */
    public function changePassword(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $data = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (! Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors([
                'current_password' => 'Current password is incorrect.',
            ]);
        }

        $user->password = Hash::make($data['password']);
        $user->save();

        return back()->with('status-password-change', 'Password changed successfully.');
    }

    /**
     * Show the user's settings page.
     * GET /settings
     * Requires authentication.
     */
    public function settings()
    {
        return view('auth.settings');
    }

    /**
     * Update the user's notification settings.
     * POST /settings
     * Requires authentication.
     */
    public function updateSettings(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $data = $request->validate([
            'newsletter' => 'sometimes|required|in:yes',
            'marketing' => 'sometimes|required|in:yes',
        ]);

        $user->newsletter = isset($data['newsletter']) && $data['newsletter'] == 'yes';
        $user->marketing = isset($data['marketing']) && $data['marketing'] == 'yes';

        $user->save();

        return back()->with('status-notification-update', 'Notification settings updated successfully.');
    }

    /**
     * Log out the authenticated user.
     * POST /logout
     * Requires authentication.
     */
    public function logout()
    {
        Auth::logout();

        return redirect('/');
    }
}
