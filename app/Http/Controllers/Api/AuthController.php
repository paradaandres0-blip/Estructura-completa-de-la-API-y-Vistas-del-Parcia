<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'usuario' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string', 'max:100'],
        ]);

        $usuario = $data['usuario'];
        $password = $data['password'];

        if ($usuario === 'admin' && $password === 'admin123') {
            return response()->json(['access_token' => (string) config('parcial.api_token')]);
        }

        if ($usuario === 'inactivo' && $password === 'noactivo1') {
            return response()->json(['message' => 'Usuario inactivo'], 403);
        }

        return response()->json(['message' => 'Credenciales incorrectas'], 401);
    }
}