<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display login page
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle login request
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Authenticate user
        $request->authenticate();

        // Regenerate session security
        $request->session()->regenerate();

        // Get logged user
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | Role Based Redirect System
        |--------------------------------------------------------------------------
        */

        // Convert role to lowercase just to be safe from typos
        $role = strtolower($user->role);

        if ($role === 'admin') {
            return redirect()->intended('/admin/dashboard');
        }

        if ($role === 'doctor') {
            return redirect()->intended('/doctor/dashboard');
        }

        // Default redirect for regular users (like 'carl roy')
        // This sends them to the standard dashboard
        return redirect()->intended('/dashboard');
    }

    /**
     * Logout function
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}