<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ConfigureSessionCookie
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $tab = $request->query('tab') ?? $request->header('X-Tab-Id');
        if ($tab && preg_match('/^[a-zA-Z0-9_\-]+$/', $tab)) {
            $cookieName = 'laravel_session_' . $tab;
            config(['session.cookie' => $cookieName]);

            if (app()->resolved('session')) {
                app('session')->setName($cookieName);
                try {
                    app('session')->driver()->setName($cookieName);
                } catch (\Exception $e) {
                    // Ignore if driver is not initialized yet
                }
            }
        }

        return $next($request);
    }
}
