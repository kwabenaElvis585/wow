<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;

class RetrievePersonAccessToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->has('person_access_token')) {
            $token = $request->session()->get('person_access_token');
            Log::info('Person Access Token retrieved from session: ' . $token);
            $request->attributes->set('person_access_token', $token); // Make token available in request attributes
        }

        return $next($request);
    }
}