<?php

// database/seeders/RolesTableSeeder.php
namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class RolesTableSeeder extends Seeder
{
    public function run()
    {
        // Create Admin (Nível 4) role - System Manager
        $adminRole = Role::create(['name' => 'nivel4', 'description' => 'Gestor do sistema com acesso total']);
        $adminRole->permissions()->attach(Permission::all());

        // Create Nivél 3 role - Partner Manager
        $nivel3Role = Role::create(['name' => 'nivel3', 'description' => 'Gerenciador de parceiros']);
        $nivel3Permissions = Permission::whereIn('name', [
            'view partners',
            'create partners',
            'edit partners',
            'delete partners',
            'assign partnership',
            'revoke partnership',
            'view partner stats',
            'notify partners',
            'notify clients',
            'view users',
        ])->get();
        $nivel3Role->permissions()->attach($nivel3Permissions);

        // Create Nível 1 role - Partner (with technician management)
        $nivel1Role = Role::create(['name' => 'nivel1', 'description' => 'Parceiro com gestão de técnicos']);
        $nivel1Permissions = Permission::whereIn('name', [
            'view technicians',
            'create technicians',
            'edit technicians',
            'delete technicians',
            'issue licenses',
            'block licenses',
            'view license reports',
            'renew licenses',
        ])->get();
        $nivel1Role->permissions()->attach($nivel1Permissions);

        // Create Nível 1 role - Technician
        $nivel2Role = Role::create(['name' => 'nivel2', 'description' => 'Técnico com permissões limitadas']);
        $nivel2Permissions = Permission::whereIn('name', [
            'view licenses',
            'issue licenses',
            'view license status',
        ])->get();
        $nivel2Role->permissions()->attach($nivel2Permissions);
    }
}