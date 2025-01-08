<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
        // Authenticate the user
        $request->authenticate();

        // Regenerate the session to protect against session fixation
        $request->session()->regenerate();

        // Redirect based on permission type
        $user = $request->user(); // Get the authenticated user

        if ($user->role === 'admin' || $user->role === 'super admin') {
            return redirect(url('/grocery'));
        } elseif ($user->role === 'laundry') {
            return redirect(url('/laundry'));
        } elseif ($user->role === 'delivery') {
            return redirect(url('/delivery'));
        } else {
            return 'you lost?';
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
