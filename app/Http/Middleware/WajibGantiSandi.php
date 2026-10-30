<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Akun dengan sandi awal harus menggantinya dulu sebelum memakai aplikasi. */
class WajibGantiSandi
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if ($user && $user->must_change_password
            && ! $request->routeIs('sandi.*', 'logout')) {
            return redirect()->route('sandi.edit');
        }

        return $next($request);
    }
}
