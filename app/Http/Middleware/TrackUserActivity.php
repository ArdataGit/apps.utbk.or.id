<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Carbon\Carbon;

class TrackUserActivity
{
    const CACHE_KEY   = 'online_users';
    const TTL_MINUTES = 5;

    public function handle(Request $request, Closure $next)
    {
        self::addActiveUser($request);
        return $next($request);
    }

    // =========================================================================
    // ONLINE USERS ONLY
    // =========================================================================

    public static function addActiveUser(Request $request)
    {
        $user = Auth::user();

        $key = $user
            ? 'user:' . $user->id
            : 'guest:' . ($request->session()->getId() ?? Str::uuid());

        $touchKey = 'online_user_touch:' . $key;
        if (Cache::has($touchKey)) {
            return;
        }
        Cache::put($touchKey, true, now()->addSeconds(30));

        $data = [
            'key'           => $key,
            'type'          => $user ? 'user' : 'guest',
            'user_id'       => $user->id ?? null,
            'name'          => $user->name ?? 'Guest',
            'last_activity' => now(),
            'url'           => $request->fullUrl(),
            'ip_address'    => $request->ip(),
            'user_agent'    => substr($request->userAgent() ?? '', 0, 255),
        ];

        $users = Cache::get(self::CACHE_KEY, []);
        $users[$key] = $data;

        Cache::put(self::CACHE_KEY, $users, now()->addMinutes(self::TTL_MINUTES));
    }

    public static function getOnlineUsers(): array
    {
        return collect(Cache::get(self::CACHE_KEY, []))
            ->filter(fn($u) =>
                Carbon::parse($u['last_activity'])->diffInMinutes(now()) < self::TTL_MINUTES
            )
            ->values()
            ->toArray();
    }

    public static function getActivityStats(): array
    {
        $users = collect(self::getOnlineUsers());

        return [
            'total_online' => $users->count(),
            'logged_in'    => $users->where('type', 'user')->count(),
            'guests'       => $users->where('type', 'guest')->count(),
        ];
    }
}