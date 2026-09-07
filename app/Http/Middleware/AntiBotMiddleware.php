<?php
// app/Http/Middleware/AntiBotMiddleware.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AntiBotMiddleware
{
    private $maxRequests = 30; // maks request
    private $decayMinutes = 1; // per menit

    public function handle(Request $request, Closure $next)
    {
        $ip  = $request->ip();
        $key = 'antibot_' . md5($ip);

        $requests = Cache::get($key, 0);

        if ($requests >= $this->maxRequests) {
            abort(429, 'Terlalu banyak request. Silakan coba beberapa saat lagi.');
        }

        Cache::put($key, $requests + 1, now()->addMinutes($this->decayMinutes));

        return $next($request);
    }
}