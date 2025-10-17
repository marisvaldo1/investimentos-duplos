<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GrupoUsuario;

class GrupoUsuarioSeeder extends Seeder
{
    public function run()
    {
        GrupoUsuario::create([
            'nome' => 'Administrador',
            'descricao' => 'Acesso total ao sistema',
            'ativo' => true,
        ]);

        GrupoUsuario::create([
            'nome' => 'Usuário Comum',
            'descricao' => 'Acesso básico com permissões limitadas',
            'ativo' => true,
        ]);
        GrupoUsuario::create([
            'nome' => 'Gerente',
            'descricao' => 'Acesso gerencial e relatórios',
            'ativo' => true,
        ]);
    }
}
