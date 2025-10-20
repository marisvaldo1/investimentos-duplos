<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permissao;
use App\Models\GrupoUsuario;

class PermissaoSeeder extends Seeder
{
    public function run()
    {
        $adminGroup = GrupoUsuario::where('nome', 'Administrador')->first();
        $userGroup = GrupoUsuario::where('nome', 'Usuário Comum')->first();
        $managerGroup = GrupoUsuario::where('nome', 'Gerente')->first();

        // Permissões para Administrador
        if ($adminGroup) {
            Permissao::create([
                'nome' => 'gerenciar_usuarios',
                'descricao' => 'Permite criar, editar e excluir usuários',
                'grupo_id' => $adminGroup->id,
                'ativo' => true,
            ]);
            Permissao::create([
                'nome' => 'gerenciar_permissoes',
                'descricao' => 'Permite atribuir e remover permissões',
                'grupo_id' => $adminGroup->id,
                'ativo' => true,
            ]);
        }

        // Permissões para Usuário Comum
        if ($userGroup) {
            Permissao::create([
                'nome' => 'visualizar_proprio_perfil',
                'descricao' => 'Permite visualizar e editar o próprio perfil',
                'grupo_id' => $userGroup->id,
                'ativo' => true,
            ]);
        }

        // Permissões para Gerente
        if ($managerGroup) {
            Permissao::create([
                'nome' => 'visualizar_relatorios',
                'descricao' => 'Permite acesso a relatórios gerenciais',
                'grupo_id' => $managerGroup->id,
                'ativo' => true,
            ]);
            Permissao::create([
                'nome' => 'aprovar_solicitacoes',
                'descricao' => 'Permite aprovar solicitações de usuários',
                'grupo_id' => $managerGroup->id,
                'ativo' => true,
            ]);
        }
    }
}
