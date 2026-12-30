<?php

namespace Database\Seeders;

use App\Models\Core\Company;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Création des rôles du SaaS IvoGestion
        $roles = [
            'super-admin', // Gestionnaire de la plateforme SaaS
            'gerant',      // Directeur / Gérant de l'entreprise cliente
            'comptable',   // Facturation FNE, TVA, encaissements
            'rh',          // Paie CNPS, ITS, contrats, présences
            'marches',     // Suivi des appels d'offres SIGOMAP
        ];

        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        // 2. Création d'une entreprise de démonstration en Côte d'Ivoire
        $demoCompany = Company::firstOrCreate(
            ['ncc' => '2408915K'],
            [
                'raison_sociale'       => 'IVOIRE TECH & SERVICES SARL',
                'sigle'                => 'ITS-CI',
                'forme_juridique'      => 'SARL',
                'rccm'                 => 'CI-ABJ-03-2024-B12-00458',
                'numero_cnps'          => '389451',
                'regime_imposition'    => 'RSI',
                'centre_impots'        => 'DGE / Cocody-Riviera',
                'code_sigomap'         => 'SIG-2024-8891',
                'telephone'            => '+225 27 22 44 55 66',
                'email'                => 'contact@ivoiretech.ci',
                'ville'                => 'Abidjan - Cocody',
                'adresse'              => 'Riviera Palmeraie, Rue Ministre',
                'banque'               => 'NSIA Banque CI',
                'rib'                  => 'CI042 01001 012345678901 45',
                'fne_mode'             => 'sandbox',
                'fne_actif'            => true,
                'plan_abonnement'      => 'entreprise',
                'abonnement_expire_le' => now()->addYear(),
                'is_active'            => true,
            ]
        );

        // 3. Création du compte SuperAdmin / Gérant par défaut
        $admin = User::firstOrCreate(
            ['email' => 'admin@ivogestion.ci'],
            [
                'company_id' => $demoCompany->id,
                'name'       => 'Administrateur IvoGestion',
                'fonction'   => 'Directeur Général',
                'password'   => Hash::make('password'),
                'is_active'  => true,
            ]
        );

        $admin->assignRole(['super-admin', 'gerant']);
    }
}
