<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Login', [
            'canResetPassword' => Route::has('password.request'),
            'status' => session('status'),
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();
        $request->session()->forget('is_guest');

        // Record User Login Activity Log
        \App\Models\ActivityLog::record(
            'LOGIN',
            'User Berhasil Login',
            'Petugas masuk ke terminal sistem warehouse.',
            auth()->user()->name,
            'blue'
        );

        return redirect()->intended(route('dashboard', absolute: false))
            ->with('login_opening', true);
    }

    /**
     * Sign in as a Read-Only Guest Viewer (no CRUD/write permissions).
     */
    public function guestLogin(Request $request): RedirectResponse
    {
        $guestUser = \App\Models\User::firstOrCreate(
            ['email' => 'guest@warefive.local'],
            [
                'name'              => 'Guest Viewer',
                'password'          => bcrypt(\Illuminate\Support\Str::random(32)),
                'email_verified_at' => now(),
            ]
        );

        if (!$guestUser->email_verified_at) {
            $guestUser->forceFill(['email_verified_at' => now()])->save();
        }

        Auth::login($guestUser);
        $request->session()->regenerate();
        $request->session()->put('is_guest', true);

        return redirect()->route('dashboard')
            ->with('login_opening', true);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $isGuest = $request->session()->get('is_guest', false)
            || (auth()->user() && auth()->user()->email === 'guest@warefive.local');
        $userName = auth()->user() ? auth()->user()->name : 'Petugas';

        if (!$isGuest) {
            // Record User Logout Activity Log
            \App\Models\ActivityLog::record(
                'LOGOUT',
                'User Logout dari Sistem',
                'Sesi pengguna diakhiri dengan aman.',
                $userName,
                'slate'
            );
        }

        Auth::guard('web')->logout();

        $request->session()->forget('is_guest');
        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
