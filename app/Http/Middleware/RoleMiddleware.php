<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Pemakaian: role:admin   atau   role:admin,guru
     */
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        if (Auth::check() && Auth::user()->hasRole(...$roles)) {
            return $next($request);
        }

        abort(403, 'Akses ditolak.');
    }
}
