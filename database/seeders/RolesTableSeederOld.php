<?php

// database/seeders/RolesTableSeeder.php
namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class RolesTableSeederOld extends Seeder
{
    public function run()
    {
        // Create Admin(Nível 4) role
        $adminRole = Role::create(['name' => 'nivel4', 'description' => 'Administrador com acesso total']);
        $adminRole->permissions()->attach(Permission::all());

        // Create Nivél 3 role
        $nivel3Role = Role::create(['name' => 'nivel3', 'description' => 'Editor com permissões de gerenciar parceiros']);
        $nivel3Permissions = Permission::whereIn('name', [
            'view partners',
            'create partners',
            'edit partners',
            'delete partners',
        ])->get();
        $nivel3Role->permissions()->attach($nivel3Permissions);

        /*// Create Nível 1 role
        $authorRole = Role::create(['name' => 'nivel1', 'description' => 'Nível 1 com permissões de gerenciar técnico e vender licenças']);
        $authorPermissions = Permission::whereIn('name', [
            'view tecnicians',
            'create tecnicians',
            'edit tecnicians',
            'delete tecnicians',
        ])->get();
        $authorRole->permissions()->attach($authorPermissions);

        // Create Nível 2 role
        $nivel2Role = Role::create(['name' => 'nivel2', 'description' => 'Nível 2 com permissões vender licenças']);
        $nivel2Permissions = Permission::whereIn('name', [
            'view lincenses',
            'create lincenses',
            'edit lincenses',
            'delete lincenses',
        ])->get();
        $nivel2Role->permissions()->attach($nivel2Permissions);*/
    }
}