<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Support\Facades\Session;
use Exception;

class JwtMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $token = Session::get('jwt_token');

        if (!$token) {
            return redirect()->route('loginBasic')->with('error', 'Por favor inicia sesión.');
        }

        try {
            $decoded = JWT::decode($token, new Key(self::secretKey(), 'HS256'));
            // Adjuntar datos básicos del usuario al request
            $request->merge([
                'auth_user_id' => $decoded->sub ?? null,
                'auth_user_name' => $decoded->name ?? null,
            ]);
        } catch (Exception $e) {
            Session::forget('jwt_token');
            return redirect()->route('loginBasic')->with('error', 'Sesión inválida o expirada.');
        }

        return $next($request);
    }

    public static function secretKey(): string
    {
        // Podrías mover esto a env('JWT_SECRET') en el futuro
        return 'clave_super_secreta';
    }
}
