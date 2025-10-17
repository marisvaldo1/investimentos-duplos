<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Usuário registrado com sucesso!',
            'user' => $user,
            'token' => $token,
        ], 201);
    }

    public function login(Request $request)
    {
        // 1. Validação dos dados de entrada
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['As credenciais fornecidas estão incorretas.'],
            ]);
            // Ou, se preferir uma resposta JSON mais simples:
            // return response()->json(['message' => 'Credenciais inválidas'], 401);
        }

        // Se a senha estiver correta, geramos o token
        $token = $user->createToken('auth_token')->plainTextToken;

        // Atualizar status de login
        $user->logado_atualmente = true;
        $user->data_ultimo_login = now();
        $user->ip_ultimo_acesso = $request->ip();
        $user->save();

        // 3. Retorno da resposta
        return response()->json([
            'message' => 'Login bem-sucedido',
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    public function logout(Request $request)
    {
        $user = $request->user();
        if ($user) { // Garantir que há um user logado
            $user->currentAccessToken()->delete(); // Exclui o token atual
            $user->logado_atualmente = false;
            $user->save(); // Salva as atualizações no usuário
        }

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Logout realizado com sucesso!'
        ]);
    }

    public function perfil(Request $request)
    {
        return response()->json([
            'sucesso' => true,
            'user' => $request->user(),
        ]);
    }
}
