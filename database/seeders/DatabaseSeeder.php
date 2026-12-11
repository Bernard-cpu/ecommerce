<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Remplit la base avec les données de départ.
     */
    public function run(): void
    {
        // Crée l'administrateur s'il n'existe pas encore
        // (relancer db:seed ne crée pas de doublon)
        User::firstOrCreate(
            ['email' => 'sabino@store.tg'],   // Critère de recherche
            [
                'nom'      => 'Claude',
                'prenom'   => 'Bernard',
                'password' => 'Admin1234',      // Haché automatiquement par le modèle User
                'role'     => 'admin',
            ]
        );
    }
}