<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\GrupoUsuario;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        // Buscar o grupo Administrador
        $grupoAdmin = GrupoUsuario::where('nome', 'Administrador')->first();

        if (!$grupoAdmin) {
            $this->command->error('Grupo Administrador não encontrado! Execute GrupoUsuarioSeeder primeiro.');
            return;
        }

        // Criar usuário administrador
        $admin = User::create([
            'name' => 'Administrador',
            'email' => 'admin@investimentos.com',
            'password' => Hash::make('admin123'), // ALTERAR EM PRODUÇÃO!
            'email_verified_at' => Carbon::now(),
            'logado_atualmente' => false,
        ]);

        // Associar ao grupo Administrador
        $admin->grupos()->attach($grupoAdmin->id);

        $this->command->info('✅ Usuário administrador criado:');
        $this->command->info('   Email: admin@investimentos.com');
        $this->command->warn('   Senha: admin123 (ALTERAR EM PRODUÇÃO!)');
        $this->command->info('   Grupo: Administrador');
    }
}
