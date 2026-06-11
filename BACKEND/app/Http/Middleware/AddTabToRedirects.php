<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AddTabToRedirects
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Redirect initial page loads to include a tab ID if missing (skip during unit tests)
        if (!app()->runningUnitTests()
            && $request->isMethod('GET') 
            && !$request->header('X-Inertia') 
            && !$request->ajax() 
            && !$request->has('tab')
            && !$request->expectsJson()
            && !str_starts_with($request->path(), 'api/')
            && !str_starts_with($request->path(), '_')
        ) {
            $tab = 't_' . bin2hex(random_bytes(3));
            $url = $request->fullUrl();
            $separator = str_contains($url, '?') ? '&' : '?';
            return redirect()->to($url . $separator . 'tab=' . $tab);
        }

        $response = $next($request);

        if ($response instanceof \Symfony\Component\HttpFoundation\RedirectResponse) {
            $tab = $request->query('tab') ?? $request->header('X-Tab-Id');
            if ($tab && preg_match('/^[a-zA-Z0-9_\-]+$/', $tab)) {
                $url = $response->getTargetUrl();
                // Append tab to the redirect URL
                $separator = str_contains($url, '?') ? '&' : '?';
                if (!str_contains($url, 'tab=')) {
                    $response->setTargetUrl($url . $separator . 'tab=' . $tab);
                }
            }
        }

        return $response;
    }
}
