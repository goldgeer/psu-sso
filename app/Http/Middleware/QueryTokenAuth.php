<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class QueryTokenAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (!$request->bearerToken() && $request->query('access_token')) {
            $request->headers->set('Authorization', 'Bearer ' . $request->query('access_token'));
        }

        return app(\Illuminate\Auth\Middleware\Authenticate::class)
            ->handle($request, $next, 'api');
    }
}