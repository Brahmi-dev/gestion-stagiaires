<?php
// ============================================================
// SEEDER : données de test
// Commande : php artisan db:seed
// ============================================================

namespace Database\Seeders;

use App\Models\User;
use App\Models\Stagiaire;
use App\Models\Stage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Compte admin
        User::create([
            'name'     => 'Admin FSO',
            'email'    => 'admin@fso.ma',
            'password' => Hash::make('Admin@2024'),
            'role'     => 'admin',
        ]);

        // Stagiaire de test (celui de l'image)
        $s1 = Stagiaire::create([
            'nom'           => 'SALHI',
            'prenom'        => 'Amine',
            'cin'           => 'F747474',
            'email'         => 'amine.salhi@email.com',
            'telephone'     => '0661234567',
            'specialite'    => 'Développement Digital',
            'etablissement' => 'ISTA Offshoring Oujda',
            'annee_etude'   => '2ème année',
            'niveau'        => 'technicien_specialise',
        ]);

        Stage::create([
            'stagiaire_id'     => $s1->id,
            'date_debut'       => '2024-04-01',
            'date_fin'         => '2024-05-05',
            'duree_semaines'   => 5,
            'service'          => 'Service Informatique',
            'departement'      => 'DSI',
            'encadrant'        => 'M. Hassan Benali',
            'statut'           => 'termine',
            'date_attestation' => '2024-11-25 10:00:00',
        ]);
    }
}
