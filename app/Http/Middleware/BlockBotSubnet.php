<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class BlockBotSubnet
{
    /**
     * Daftar subnet yang di-block (bisa ditambah sesuai kebutuhan)
     */
    protected $blockedSubnets = [
        '57.141.14.',  // Subnet bot yang terdeteksi
        // Tambahkan subnet lain jika diperlukan
    ];

    /**
     * Daftar user agent bot yang di-block
     */
    protected $blockedUserAgents = [
        'bot', 'crawler', 'spider', 'scraper', 'curl', 'wget', 
        'python', 'java', 'go-http', 'axios', 'okhttp'
    ];

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $ip = $request->ip();
        $userAgent = strtolower($request->userAgent() ?? '');
        
        // Cek apakah IP dari subnet yang di-block (hardcoded)
        foreach ($this->blockedSubnets as $subnet) {
            if (str_starts_with($ip, $subnet)) {
                Log::warning('Blocked subnet bot: ' . $ip . ' | URL: ' . $request->fullUrl() . ' | User-Agent: ' . $userAgent);
                
                return response()->json([
                    'message' => 'Access denied. Your IP range has been blocked due to suspicious activity.'
                ], 403);
            }
        }
        
        // Cek subnet yang di-block via cache (dinamis)
        $ipParts = explode('.', $ip);
        for ($i = 1; $i <= 3; $i++) {
            $subnet = implode('.', array_slice($ipParts, 0, $i)) . '.';
            if (Cache::has('blocked_subnet:' . $subnet)) {
                Log::warning('Blocked cached subnet: ' . $ip . ' | Subnet: ' . $subnet . ' | URL: ' . $request->fullUrl());
                
                return response()->json([
                    'message' => 'Access denied. Your IP range has been blocked.'
                ], 403);
            }
        }
        
        // Cek user agent bot
        foreach ($this->blockedUserAgents as $botAgent) {
            if (str_contains($userAgent, $botAgent)) {
                Log::warning('Blocked bot user-agent: ' . $ip . ' | User-Agent: ' . $userAgent . ' | URL: ' . $request->fullUrl());
                
                return response()->json([
                    'message' => 'Access denied. Automated access is not allowed.'
                ], 403);
            }
        }
        
        // Cek jika user agent kosong atau terlalu pendek (suspicious)
        if (empty($userAgent) || strlen($userAgent) < 10) {
            Log::warning('Blocked suspicious request (no user-agent): ' . $ip . ' | URL: ' . $request->fullUrl());
            
            return response()->json([
                'message' => 'Access denied. Invalid request.'
            ], 403);
        }
        
        return $next($request);
    }
}
