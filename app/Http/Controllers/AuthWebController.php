<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Firebase\JWT\JWT;
use App\Http\Middleware\JwtMiddleware;

class AuthWebController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Sin validación formal (según requerimiento), solo extracción directa
        $email = $request->input('email');
        $password = $request->input('password');

        $user = User::where('email', $email)->first();
        if (!$user || !Hash::check($password, $user->password)) {
            return redirect()->route('loginBasic')->with('error', 'Credenciales inválidas');
        }

        $payload = [
            'sub' => $user->id,
            'name' => $user->name,
            'iat' => time(),
            'exp' => time() + 3600,
        ];

        $token = JWT::encode($payload, JwtMiddleware::secretKey(), 'HS256');
        Session::put('jwt_token', $token);

        return redirect()->route('proyectos.index')->with('success', 'Inicio de sesión exitoso');
    }

    public function logout()
    {
        Session::forget('jwt_token');
        return redirect()->route('loginBasic')->with('success', 'Sesión cerrada');
    }
}
