<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            GrupoUsuarioSeeder::class,
            PermissaoSeeder::class,
            AdminUserSeeder::class, // Criar usuário admin após grupos
            MoedaCotacaoSeeder::class, // Criar moedas
            UsuarioGrupoSeeder::class,
            HistoricoAcaoSeeder::class,
        ]);
    }
}