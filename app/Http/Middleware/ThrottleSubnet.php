<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ThrottleSubnet
{
    /**
     * Handle an incoming request.
     * Rate limiting berdasarkan subnet /24 (IP range)
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  int  $maxAttempts
     * @param  int  $decayMinutes
     * @return mixed
     */
    public function handle(Request $request, Closure $next, $maxAttempts = 5, $decayMinutes = 1)
    {
        $ip = $request->ip();
        $subnet = $this->getSubnet($ip);
        
        $keySubnet = 'throttle_subnet:' . $subnet;
        $keyIp = 'throttle_subnet_ip:' . $ip;
        
        // Cek apakah subnet sudah di-block
        if (Cache::has('blocked_subnet:' . $subnet)) {
            Log::warning('Blocked subnet attempt: ' . $subnet . ' | IP: ' . $ip . ' | URL: ' . $request->fullUrl());
            return response()->json([
                'message' => 'Too many requests from your network. Please try again later.'
            ], 429);
        }
        
        // Cek apakah IP spesifik sudah di-block
        if (Cache::has('blocked_subnet_ip:' . $ip)) {
            Log::warning('Blocked IP attempt (subnet rule): ' . $ip . ' | URL: ' . $request->fullUrl());
            return response()->json([
                'message' => 'Too many requests. Your IP has been blocked for 1 hour.'
            ], 429);
        }
        
        // Hitung jumlah request dari subnet
        $subnetAttempts = Cache::get($keySubnet, 0);
        $ipAttempts = Cache::get($keyIp, 0);
        
        // Jika IP spesifik melebihi limit
        if ($ipAttempts >= $maxAttempts) {
            // Block IP untuk 1 jam
            Cache::put('blocked_subnet_ip:' . $ip, true, now()->addHour());
            Log::warning('IP blocked (subnet rule) for 1 hour: ' . $ip . ' | Attempts: ' . $ipAttempts . ' | URL: ' . $request->fullUrl());
            
            return response()->json([
                'message' => 'Too many requests. Your IP has been blocked for 1 hour.'
            ], 429);
        }
        
        // Jika subnet melebihi limit (banyak IP dari subnet yang sama)
        if ($subnetAttempts >= ($maxAttempts * 3)) {
            // Block seluruh subnet untuk 1 jam
            Cache::put('blocked_subnet:' . $subnet, true, now()->addHour());
            Log::warning('Subnet blocked for 1 hour: ' . $subnet . ' | Total attempts: ' . $subnetAttempts . ' | Triggering IP: ' . $ip);
            
            return response()->json([
                'message' => 'Too many requests from your network. Please try again later.'
            ], 429);
        }
        
        // Increment counters
        Cache::put($keySubnet, $subnetAttempts + 1, now()->addMinutes($decayMinutes));
        Cache::put($keyIp, $ipAttempts + 1, now()->addMinutes($decayMinutes));
        
        return $next($request);
    }
    
    /**
     * Get subnet /24 from IP address
     * Example: 192.168.1.100 -> 192.168.1.0/24
     *
     * @param  string  $ip
     * @return string
     */
    private function getSubnet($ip)
    {
        // Handle IPv4
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            $parts = explode('.', $ip);
            return $parts[0] . '.' . $parts[1] . '.' . $parts[2] . '.0/24';
        }
        
        // Handle IPv6 - ambil /64 subnet
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
            $parts = explode(':', $ip);
            return implode(':', array_slice($parts, 0, 4)) . '::/64';
        }
        
        return $ip;
    }
}
