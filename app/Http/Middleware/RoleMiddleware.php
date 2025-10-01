<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role)
    {
        $user = Auth::user();
        if (!$user) {
            abort(403, 'Unauthorized');
        }

        // Allow multiple roles: e.g. role:admin|owner (case-insensitive)
        $allowed = array_filter(preg_split('/[|,]/', $role));
        $userRole = strtolower((string) ($user->role ?? ''));
        $isAllowed = !empty($allowed) && in_array($userRole, array_map('strtolower', $allowed), true);

        if (!$isAllowed) {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}

