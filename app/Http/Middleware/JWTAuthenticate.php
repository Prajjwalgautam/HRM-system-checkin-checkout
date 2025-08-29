<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Facades\JWTAuth;

class JWTAuthenticate
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $token = $this->extractToken($request);

            if (! $token) {
                return $this->unauthenticated($request, 'Please login to continue.');
            }

            $user = JWTAuth::setToken($token)->authenticate();

            if (! $user) {
                return $this->unauthenticated($request, 'Invalid session. Please login again.');
            }

            // Set the authenticated user in the app
            Auth::setUser($user);
        } catch (TokenExpiredException $e) {
            return $this->unauthenticated($request, 'Session expired. Please login again.');
        } catch (TokenInvalidException $e) {
            return $this->unauthenticated($request, 'Invalid session. Please login again.');
        } catch (JWTException $e) {
            return $this->unauthenticated($request, 'Please login to continue.');
        }

        return $next($request);
    }

    /**
     * Extract JWT token from Authorization header or HttpOnly cookie.
     */
    protected function extractToken(Request $request): ?string
    {
        $header = $request->header('Authorization');

        if ($header && preg_match('/^Bearer\\s+(.+)$/i', $header, $matches)) {
            return trim($matches[1]);
        }

        // Fallback: check for JWT in cookie
        return $request->cookie('jwt_token') ?: null;
    }

    /**
     * Handle unauthenticated cases for API and Web routes.
     */
    protected function unauthenticated(Request $request, string $message)
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json(['message' => $message], 401);
        }

        return redirect()->route('login')->with('error', $message);
    }
}
