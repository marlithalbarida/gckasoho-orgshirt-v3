<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $role = strtolower(trim((string) ($user?->role ?? '')));
        $isAdmin = in_array($role, ['admin', 'administrator', 'treasurer'], true)
            || (bool) ($user?->is_admin ?? false);

        if (!$user || !$isAdmin) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}