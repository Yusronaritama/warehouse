<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventGuestWrite
{
    /**
     * Block any state-changing (write/CRUD) request when logged in as Guest Viewer.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $isGuest = $request->session()->get('is_guest', false)
            || ($request->user() && $request->user()->email === 'guest@warefive.local');

        if ($isGuest && !in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'], true)) {
            // Allow guest to log out cleanly
            if ($request->routeIs('logout')) {
                return $next($request);
            }

            $message = 'Mode Tamu (View-Only): Anda tidak memiliki izin untuk menambah, mengubah, atau menghapus data.';

            if ($request->wantsJson() || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 403);
            }

            return redirect()->back()->with('error', $message);
        }

        return $next($request);
    }
}
