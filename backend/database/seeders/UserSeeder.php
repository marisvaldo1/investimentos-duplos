<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Criar usuário administrador
        User::updateOrCreate(
            ['email' => 'marisvaldo@gmail.com'],
            [
                'name' => 'Marisvaldo',
                'email' => 'marisvaldo@gmail.com',
                'password' => Hash::make('123456'),
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        
        $this->command->info('Usuário administrador criado: marisvaldo@gmail.com / 123456');
    }
}