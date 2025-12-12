<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'AdminTest',
            'email' => 'admin@test.com',
            'password' => Hash::make('admin1234'),
            'role' => 'admin'
        ]);

        // Gestionnaire
        User::create([
            'name' => 'GestionnaireTest',
            'email' => 'gestionnaire@test.com',
            'password' => Hash::make('gestion1234'),
            'role' => 'gestionnaire'
        ]);

        // User
        User::create([
            'name' => 'UserTest',
            'email' => 'user@test.com',
            'password' => Hash::make('user1234'),
            'role' => 'user'
        ]);
    }
}
