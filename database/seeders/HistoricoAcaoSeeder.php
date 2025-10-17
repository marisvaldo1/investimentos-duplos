<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HistoricoAcao;
use App\Models\User;

class HistoricoAcaoSeeder extends Seeder
{
    public function run()
    {
        $user = User::first(); // Pega o primeiro usuário disponível

        if ($user) {
            HistoricoAcao::create([
                'usuario_id' => $user->id,
                'acao' => 'LOGIN',
                'modulo' => 'AUTH',
                'detalhes' => 'Login bem-sucedido',
                'ip' => '192.168.1.1',
            ]);

            HistoricoAcao::create([
                'usuario_id' => $user->id,
                'acao' => 'CRIAR_ALGO',
                'modulo' => 'INVESTIMENTOS',
                'detalhes' => 'Criação de um novo investimento',
                'ip' => '192.168.1.1',
            ]);
        }
    }
}
