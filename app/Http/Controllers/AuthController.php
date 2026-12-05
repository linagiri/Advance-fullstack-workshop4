<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Handle the login form submission.
     */
    public function login(Request $request): RedirectResponse
    {
        // 1. Validate the submitted credentials
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Attempt authentication (checks the email and the password hash)
        if (Auth::attempt($credentials)) {
            // 3. Regenerate the session to prevent session fixation
            $request->session()->regenerate();

            // 4. Send the user to the page they wanted, or to the courses list
            return redirect()->intended(route('courses.index'));
        }

        // 5. Generic error: never reveal whether the email exists
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Show the registration form.
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Handle the registration form submission.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Only name, email and password are used. Even if someone adds
        // role=admin to the form, it is ignored: the new user gets the
        // database default role "user". The password is hashed by the
        // 'hashed' cast in the User model.
        $user = User::create($validated);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Welcome, ' . $user->name . '! Your account has been created.');
    }

    /**
     * Log the user out (POST only).
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        // Destroy the session data so the old cookie is useless
        $request->session()->invalidate();

        // Issue a new CSRF token
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'You have been logged out.');
    }
}
