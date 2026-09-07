<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {

                // ADMIN / AFFILIATE
                if (auth()->user()->user_level == 1) {
                    return redirect('/dashboard');
                }

                // USER BIASA
                return redirect('/home');
            }
        }

        return $next($request);
    }
}
