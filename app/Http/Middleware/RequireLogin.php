<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Test site (staging): the public site is only visible to someone logged in
 * to the admin. Guests go to the admin login and come back afterwards.
 * Off unless SITE_REQUIRE_LOGIN=true (never on production).
 */
class RequireLogin
{
    /** Paths that must stay reachable without login (login itself, assets, webhooks). */
    public const EXCEPT = [
        'admin', 'admin/*', 'livewire*', 'filament/*', 'up',
        'webhooks/*', 'core/webhooks/*', 'oauth/*', '.well-known/*', 'mcp', 'storage/*',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if (! config('app.require_login') || Auth::guard('web')->check() || $request->is(...self::EXCEPT)) {
            return $next($request);
        }

        return redirect()->guest(url('/admin/login'));
    }
}
