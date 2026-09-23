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
     * Display the login view.
     */
    public function create(): View
{
    return view('pages.auth.login');   // ← ganti ke login custom kamu
}

    /**
     * Handle an incoming authentication request.
     */
   public function store(LoginRequest $request): RedirectResponse
{
    $request->authenticate();
    $request->session()->regenerate();

    $user = Auth::user();

    if (!$user->is_active) {
        Auth::logout();
        return redirect()->route('login')->withErrors(['email' => 'Akun Anda dinonaktifkan.']);
    }

    return match ($user->role) {
        'admin' => redirect()->intended(route('admin.dashboard')),
        'mitra' => redirect()->intended(route('mitra.profile.edit')),
        default => redirect()->intended(RouteServiceProvider::HOME),
    };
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
