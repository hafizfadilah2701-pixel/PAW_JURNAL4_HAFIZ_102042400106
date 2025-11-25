<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class Authenticate
{
    public function handle($request, Closure $next)
    {
        $publicRoutes = [
            'login',
            'register',
            'home',
            '/',
        ];

        if (in_array($request->route()->getName(), $publicRoutes)) {
            return $next($request);
        }

        if (!Auth::check()) {
            return redirect()
                ->route('login')
                ->with('error', 'Anda harus login terlebih dahulu!');
        }

        return $next($request);
    }
}
