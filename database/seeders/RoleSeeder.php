<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role1 = Role::create(['name'=>'ADMINISTRADOR']);
        $role2 = Role::create(['name'=>'PSIQUIATRA']);
        $role3 = Role::create(attributes: ['name'=>'PSICOLOGO']);
        
        Permission::create(['name' => 'PANEL ADMINISTRADOR'])->syncRoles([$role1]);
        Permission::create(['name' => 'PSIQUIATRA'])->syncRoles([$role2]);
        Permission::create(['name' => 'PSICOLOGO'])->syncRoles([$role3]);
    }
}
