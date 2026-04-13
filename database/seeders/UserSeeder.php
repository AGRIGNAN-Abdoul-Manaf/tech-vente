<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Admin par défaut
        User::create([
            'name' => 'Admin TechVente',
            'email' => 'admin@techvente.com',
            'password' => Hash::make('admin123'), // mot de passe sécurisé
            'role' => 'admin',
            'active' => true,
        ]);

        // Vendeur par défaut
        User::create([
            'name' => 'Vendeur TechVente',
            'email' => 'vendeur@techvente.com',
            'password' => Hash::make('vendeur123'),
            'role' => 'vendeur',
            'active' => true,
        ]);
    }
}
