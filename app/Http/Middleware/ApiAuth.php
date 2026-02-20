<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiAuth
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Decode token (format: base64(user_id:random_string))
        try {
            $decoded = base64_decode($token, true);
            if (!$decoded) {
                return response()->json(['error' => 'Invalid token'], 401);
            }

            [$userId, $secret] = explode(':', $decoded, 2);
            $user = \App\Models\User::find($userId);

            if (!$user) {
                return response()->json(['error' => 'User not found'], 401);
            }

            // Set user in request for request()->user() to work
            $request->setUserResolver(function () use ($user) {
                return $user;
            });

            return $next($request);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid token'], 401);
        }
    }
}
