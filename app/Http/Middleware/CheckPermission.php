<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$permissions): Response
    {
        if (!$request->user()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Normalize permission parameters: they may come as comma or pipe separated
        $parsed = [];
        foreach ($permissions as $p) {
            $parts = preg_split('/[\|,]/', $p);
            foreach ($parts as $part) {
                $part = trim($part);
                if ($part !== '') $parsed[] = $part;
            }
        }

        if ($request->user()->hasAnyPermission($parsed)) {
            return $next($request);
        }

        return response()->json(['error' => 'Forbidden - Permission not allowed'], 403);
    }
}
