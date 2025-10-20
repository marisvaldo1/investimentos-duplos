<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\GrupoUsuario;

class RegisterController extends Controller
{
    /**
     * Mostrar formulário de registro
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Processar registro
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Adicionar ao grupo padrão de usuários
        $grupoUsuario = GrupoUsuario::where('nome', 'Usuários')->first();
        if ($grupoUsuario) {
            $user->gruposUsuarios()->attach($grupoUsuario->id);
        }

        auth()->login($user);

        return redirect()->route('dashboard');
    }
}