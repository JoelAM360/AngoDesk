<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AddOfPermissionsManagerBalance extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Balance management permissions
        Permission::create(['name' => 'view balance', 'description' => 'Visualizar saldo']);
        Permission::create(['name' => 'create balance', 'description' => 'Depositar saldo']);
        Permission::create(['name' => 'approve balance', 'description' => 'Aprovar saldo']);
    }
}
