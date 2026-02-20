<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!$request->user()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Normalize role parameters (comma or pipe separated)
        $parsed = [];
        foreach ($roles as $r) {
            $parts = preg_split('/[\|,]/', $r);
            foreach ($parts as $part) {
                $part = trim($part);
                if ($part !== '') $parsed[] = $part;
            }
        }

        if ($request->user()->hasAnyRole($parsed)) {
            return $next($request);
        }

        return response()->json(['error' => 'Forbidden - Role not allowed'], 403);
    }
}
