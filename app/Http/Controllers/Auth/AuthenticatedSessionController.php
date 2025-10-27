<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Check if user is active
        if (!auth()->user()->isActive()) {
            auth()->logout();
            return back()->withErrors([
                'email' => 'Your account has been deactivated.',
            ]);
        }

        // Store login time in session
        session(['login_time' => now()]);
        session(['user_role' => auth()->user()->role]);
        session(['user_name' => auth()->user()->name]);

        // Log successful login
        Log::info('User logged in', [
            'user_id' => auth()->id(),
            'name' => auth()->user()->name,
            'role' => auth()->user()->role,
            'time' => now(),
            'ip' => $request->ip()
        ]);

        // Redirect based on role
        if (auth()->user()->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Welcome back, Admin!');
        }

        return redirect()->intended(route('user.dashboard'))
            ->with('success', 'Welcome back!');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Get user info before logout for logging
        $userName = auth()->user()->name ?? 'Unknown';
        $userRole = auth()->user()->role ?? 'unknown';

        // Log the logout activity
        Log::info("User logged out", [
            'user' => $userName,
            'role' => $userRole,
            'time' => now()
        ]);

        auth()->guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'You have been successfully logged out.');
    }
}
