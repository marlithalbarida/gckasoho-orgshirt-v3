<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();
            $isActive = true;

            // Check the current schema on each request so a cached "no status column"
            // result cannot keep a newly deactivated user logged in after migrations.
            if (Schema::hasColumn('users', 'is_active')) {
                $isActive = ((int) ($user->fresh()?->is_active ?? 1)) === 1;
            } elseif (Schema::hasColumn('users', 'status')) {
                $status = strtolower(trim((string) ($user->fresh()?->status ?? 'active')));
                $isActive = !in_array($status, ['inactive', 'deactivated', 'disabled', '0'], true);
            }

            if (!$isActive) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()
                    ->route('login')
                    ->withErrors(['login' => 'Your account has been deactivated. Please contact the administrator.']);
            }
        }

        return $next($request);
    }
}