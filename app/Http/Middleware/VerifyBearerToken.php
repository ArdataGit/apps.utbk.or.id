<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyBearerToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $configuredToken = config('services.monitoring.token', env('MONITORING_API_TOKEN', 'utbk_mon_sec_99a8b7c6d5e4f321'));

        // Extract token from Bearer Header or query string fallback
        $bearerToken = $request->bearerToken();

        if (!$bearerToken) {
            // Also check query param fallback if bearer token is not present
            $bearerToken = $request->query('token') ?? $request->query('api_token');
        }

        if (empty($bearerToken) || empty($configuredToken) || !hash_equals((string) $configuredToken, (string) $bearerToken)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Unauthorized. Invalid or missing Bearer token.',
            ], Response::HTTP_UNAUTHORIZED);
        }

        return $next($request);
    }
}
