<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    public function show()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Throttle by IP so the fixed credentials can't be brute forced.
        $key = 'admin-login:' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            return back()->withErrors([
                'email' => "Too many attempts. Try again in {$seconds} seconds.",
            ])->onlyInput('email');
        }

        // The operator account is defined in .env, not in the database. On the
        // first successful login we create (or refresh) the matching users row
        // so the rest of the app can rely on a normal authenticated user.
        //
        // Read via config() rather than env() so this still works once
        // `php artisan config:cache` has run — env() returns null there.
        $adminEmail    = trim((string) config('admin.email', ''));
        $adminPassword = (string) config('admin.password', '');

        $emailMatches = $adminEmail !== ''
            && strtolower($adminEmail) === strtolower($credentials['email']);

        if ($emailMatches && $adminPassword !== ''
            && hash_equals($adminPassword, $credentials['password'])) {

            $user = User::firstOrNew(['email' => $adminEmail]);
            $user->name     = (string) config('admin.name', 'Administrator');
            $user->password = Hash::make($adminPassword);
            $user->save();

            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();
            RateLimiter::clear($key);

            return redirect()->intended(route('admin.dashboard'));
        }

        RateLimiter::hit($key, 60);

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login.show')
            ->with('success', 'You have been logged out.');
    }
}
