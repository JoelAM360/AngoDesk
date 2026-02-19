<?php

// database/seeders/PermissionsTableSeeder.php
namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionsTableSeeder extends Seeder
{
    public function run()
    {
        // Partners management permissions
        Permission::create(['name' => 'view partners', 'description' => 'Ver parceiros']);
        Permission::create(['name' => 'create partners', 'description' => 'Criar parceiros']);
        Permission::create(['name' => 'edit partners', 'description' => 'Editar parceiros']);
        Permission::create(['name' => 'delete partners', 'description' => 'Excluir parceiros']);
        Permission::create(['name' => 'assign partnership', 'description' => 'Atribuir parceria']);
        Permission::create(['name' => 'revoke partnership', 'description' => 'Revogar parceria']);
        Permission::create(['name' => 'view partner stats', 'description' => 'Ver estatísticas de parceiros']);
        Permission::create(['name' => 'notify partners', 'description' => 'Enviar notificações aos parceiros']);
        Permission::create(['name' => 'change partner level', 'description' => 'Alterar nível de parceiros']);

        // Users management permissions
        Permission::create(['name' => 'view users', 'description' => 'Ver usuários']);
        Permission::create(['name' => 'create users', 'description' => 'Criar usuários']);
        Permission::create(['name' => 'edit users', 'description' => 'Editar usuários']);
        Permission::create(['name' => 'delete users', 'description' => 'Excluir usuários']);
        Permission::create(['name' => 'assign roles', 'description' => 'Atribuir papéis']);
        Permission::create(['name' => 'change user status', 'description' => 'Alterar status de usuários']);

        // Technicians management permissions
        Permission::create(['name' => 'view technicians', 'description' => 'Ver técnicos']);
        Permission::create(['name' => 'create technicians', 'description' => 'Criar técnicos']);
        Permission::create(['name' => 'edit technicians', 'description' => 'Editar técnicos']);
        Permission::create(['name' => 'delete technicians', 'description' => 'Excluir técnicos']);
        Permission::create(['name' => 'block technicians', 'description' => 'Bloquear técnicos']);

        // License management permissions
        Permission::create(['name' => 'view licenses', 'description' => 'Ver licenças']);
        Permission::create(['name' => 'issue licenses', 'description' => 'Emitir licenças']);
        Permission::create(['name' => 'renew licenses', 'description' => 'Renovar licenças']);
        Permission::create(['name' => 'block licenses', 'description' => 'Bloquear licenças']);
        Permission::create(['name' => 'view license status', 'description' => 'Ver status das licenças']);
        Permission::create(['name' => 'view license reports', 'description' => 'Ver relatórios de licenças']);
        Permission::create(['name' => 'notify clients', 'description' => 'Notificar clientes']);

        // System management permissions
        Permission::create(['name' => 'view reports', 'description' => 'Ver relatórios gerais']);
        Permission::create(['name' => 'view system stats', 'description' => 'Ver estatísticas do sistema']);
        Permission::create(['name' => 'manage system', 'description' => 'Gerenciar sistema']);
    }
}