<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ThrottleBot
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  int  $maxAttempts
     * @param  int  $decayMinutes
     * @return mixed
     */
    public function handle(Request $request, Closure $next, $maxAttempts = 10, $decayMinutes = 1)
    {
        $ip = $request->ip();
        $key = 'throttle_bot:' . $ip;
        
        // Cek apakah IP sudah di-block
        if (Cache::has('blocked:' . $ip)) {
            Log::warning('Blocked bot attempt from IP: ' . $ip . ' | URL: ' . $request->fullUrl());
            return response()->json([
                'message' => 'Too many requests. Please try again later.'
            ], 429);
        }
        
        // Hitung jumlah request
        $attempts = Cache::get($key, 0);
        
        if ($attempts >= $maxAttempts) {
            // Block IP untuk 15 menit (lebih lama dari sebelumnya)
            Cache::put('blocked:' . $ip, true, now()->addMinutes(30));
            Log::warning('IP blocked due to excessive requests: ' . $ip . ' | Attempts: ' . $attempts . ' | URL: ' . $request->fullUrl());
            
            return response()->json([
                'message' => 'Too many requests. Your IP has been temporarily blocked for 15 minutes.'
            ], 429);
        }
        
        // Increment counter
        Cache::put($key, $attempts + 1, now()->addMinutes($decayMinutes));
        
        return $next($request);
    }
}
