<?php

namespace App\Http\Middleware;

use Closure;
use Tymon\JWTAuth\Facades\JWTAuth;
use Exception;
class JwtMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        $token = $request->cookie('jwt_token'); // Lấy token từ cookie

        if (!$token) {
            return redirect('/auth/login'); // Chưa login
        }

        try {
            $user = JWTAuth::setToken($token)->authenticate();
        } catch (Exception $e) {
            return redirect('/auth/login'); // Token invalid hoặc expired
        }

        return $next($request);
    }
}
