<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): mixed
    {
        // Not logged in at all
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Wrong role for this route
        if (!in_array($user->role, $roles)) {
            abort(403, 'You do not have permission to access this area.');
        }

        // Suspended account
        if ($user->status === 'suspended') {
            auth()->logout();
            return redirect()->route('login')
                ->withErrors(['email' => 'Your account has been suspended.']);
        }

        // Unverified phone
        if (!$user->isVerified() && !in_array($request->route()->getName(), [
            'auth.otp', 'logout'
        ])) {
            auth()->logout();
            return redirect()->route('login')
                ->withErrors(['email' => 'Please verify your phone number.']);
        }

        return $next($request);
    }
}