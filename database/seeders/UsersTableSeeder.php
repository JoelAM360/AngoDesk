<?php

// database/seeders/UsersTableSeeder.php
namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@exemplo.com',
            'password' => Hash::make('password')
        ]);
        $admin->roles()->attach(Role::where('name', 'admin')->first());

        // Create editor user
        $editor = User::create([
            'name' => 'Editor',
            'email' => 'editor@exemplo.com',
            'password' => Hash::make('password')
        ]);
        $editor->roles()->attach(Role::where('name', 'editor')->first());

        // Create author user
        $author = User::create([
            'name' => 'Autor',
            'email' => 'autor@exemplo.com',
            'password' => Hash::make('password')
        ]);
        $author->roles()->attach(Role::where('name', 'author')->first());

        // Create reader user
        $reader = User::create([
            'name' => 'Leitor',
            'email' => 'leitor@exemplo.com',
            'password' => Hash::make('password')
        ]);
        $reader->roles()->attach(Role::where('name', 'reader')->first());
    }
}