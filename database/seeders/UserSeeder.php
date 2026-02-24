<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
public function run()
{
    $admin = User::create([
        'name' => 'Admin',
        'email' => 'admin@example.com',
        'password' => bcrypt('password'),
    ]);
    
    $admin->assignRole('ADMINISTRADOR');
    
    $user = User::create([
        'name' => 'Usuario',
        'email' => 'user@example.com',
        'password' => bcrypt('password'),
    ]);
    
    $user->assignRole('PSIQUIATRA');

    $user = User::create([
        'name' => 'Usuario2',
        'email' => 'user2@example.com',
        'password' => bcrypt('password'),
    ]);
    
    $user->assignRole('PSICOLOGO');
}
}
