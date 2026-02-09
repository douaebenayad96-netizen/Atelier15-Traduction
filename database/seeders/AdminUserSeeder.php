<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Créer un utilisateur admin par défaut s'il n'existe pas
        if (!User::where('email', 'admin@elegance.com')->exists()) {
            User::create([
                'name' => 'Administrateur',
                'email' => 'admin@elegance.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]);
        }
    }
}