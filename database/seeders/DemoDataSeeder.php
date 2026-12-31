<?php

namespace Database\Seeders;

use App\Models\Billing\Client;
use App\Models\Billing\Expense;
use App\Models\Billing\Invoice;
use App\Models\Core\Company;
use App\Models\Payroll\Employee;
use App\Models\Payroll\Payslip;
use App\Models\Tenders\Tender;
use App\Models\Tenders\TenderDocument;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // 0. Rôles Spatie
        foreach (['super-admin', 'gerant', 'comptable', 'rh', 'marches'] as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        $company = Company::first();

        // 1. Collaborateurs internes de l'entreprise principale
        $uCompta = User::firstOrCreate(
            ['email' => 'compta@ivogestion.ci'],
            [
                'company_id' => $company->id,
                'name'       => 'KOUADIO Akissi Mireille',
                'fonction'   => 'Chef Comptable',
                'password'   => Hash::make('password'),
                'is_active'  => true,
            ]
        );
        $uCompta->assignRole('comptable');

        $uRh = User::firstOrCreate(
            ['email' => 'rh@ivogestion.ci'],
            [
                'company_id' => $company->id,
                'name'       => 'BAMBA Sekou',
                'fonction'   => 'Responsable RH & Paie',
                'password'   => Hash::make('password'),
                'is_active'  => true,
            ]
        );
        $uRh->assignRole('rh');

        // 2. Seconde entreprise cliente abonnée (Console Super-Admin WILENI & CO TECHNOLOGIE)
        $company2 = Company::firstOrCreate(
            ['ncc' => '2207845B'],
            [
                'raison_sociale'       => 'LAGUNE LOGISTIQUE & TRANSIT SA',
                'sigle'                => 'LLT SA',
                'regime_imposition'    => 'RNI',
                'ville'                => 'Abidjan - Treichville',
                'plan_abonnement'      => 'pro',
                'abonnement_expire_le' => now()->addMonths(8),
                'is_active'            => true,
            ]
        );

        $uC2 = User::firstOrCreate(
            ['email' => 'dg@lagunelogistique.ci'],
            [
                'company_id' => $company2->id,
                'name'       => "N'GUESSAN Patrick",
                'fonction'   => 'Directeur Général',
                'password'   => Hash::make('password'),
                'is_active'  => true,
            ]
        );
        $uC2->assignRole('gerant');

        // 3. Clients ivoiriens (B2B, B2G, B2C)
        $cli1 = Client::firstOrCreate(
            ['ncc' => '1904521M'],
            [
                'company_id'  => $company->id,
                'type_client' => 'B2B',
                'nom'         => 'SOCIÉTÉ IVOIRIENNE DE BTP (SIBTP)',
                'telephone'   => '+225 27 21 33 44 55',
                'email'       => 'compta@sibtp.ci',
                'adresse'     => 'Abidjan - Zone 4',
            ]
        );

        $cli2 = Client::firstOrCreate(
            ['nom' => "MINISTÈRE DE L'ÉQUIPEMENT ET DE L'ENTRETIEN ROUTIER"],
            [
                'company_id'  => $company->id,
                'type_client' => 'B2G',
                'telephone'   => '+225 27 20 21 00 00',
                'adresse'     => 'Abidjan - Plateau',
            ]
        );

        Client::firstOrCreate(
            ['nom' => 'KONAN Yao Serge'],
            [
                'company_id'  => $company->id,
                'type_client' => 'B2C',
                'telephone'   => '+225 07 08 11 22 33',
                'adresse'     => 'Abidjan - Cocody Angré',
            ]
        );

        // 4. Factures FNE (1 certifiée & payée, 1 en brouillon)
        $inv1 = Invoice::firstOrCreate(
            ['numero_interne' => 'FAC-2026-0001'],
            [
                'company_id'       => $company->id,
                'client_id'        => $cli1->id,
                'user_id'          => 1,
                'date_emission'    => now(),
                'date_echeance'    => now()->addDays(30),
                'total_ht'         => 2500000,
                'total_tva'        => 450000,
                'total_ttc'        => 2950000,
                'montant_paye'     => 2950000,
                'statut_paiement'  => 'payee',
                'mode_paiement'    => 'virement',
                'fne_status'       => 'certifiee',
                'fne_reference'    => 'FNE-CI-2026-884920A',
                'fne_sticker_id'   => 'STK-994821',
                'fne_token'        => 'https://dgi.gouv.ci',
                'fne_certified_at' => now(),
            ]
        );
        $inv1->items()->firstOrCreate(
            ['designation' => 'Déploiement infrastructure réseau & serveurs'],
            [
                'quantite'         => 1,
                'prix_unitaire_ht' => 2500000,
                'taux_tva'         => 18,
                'montant_ht'       => 2500000,
                'montant_tva'      => 450000,
                'montant_ttc'      => 2950000,
            ]
        );

        $inv2 = Invoice::firstOrCreate(
            ['numero_interne' => 'FAC-2026-0002'],
            [
                'company_id'      => $company->id,
                'client_id'       => $cli2->id,
                'user_id'         => 1,
                'date_emission'   => now(),
                'date_echeance'   => now()->addDays(45),
                'total_ht'        => 1200000,
                'total_tva'       => 216000,
                'total_ttc'       => 1416000,
                'montant_paye'    => 0,
                'statut_paiement' => 'impayee',
                'mode_paiement'   => 'virement',
                'fne_status'      => 'brouillon',
            ]
        );
        $inv2->items()->firstOrCreate(
            ['designation' => 'Maintenance annuelle parc informatique'],
            [
                'quantite'         => 1,
                'prix_unitaire_ht' => 1200000,
                'taux_tva'         => 18,
                'montant_ht'       => 1200000,
                'montant_tva'      => 216000,
                'montant_ttc'      => 1416000,
            ]
        );

        // 5. Dépenses Fournisseurs (TVA Déductible)
        Expense::firstOrCreate(
            ['numero_facture_fne' => 'FNE-CIE-2026-1024'],
            [
                'company_id'      => $company->id,
                'date_depense'    => now(),
                'fournisseur'     => "CIE (Compagnie Ivoirienne d'Électricité)",
                'ncc_fournisseur' => '0100045B',
                'categorie'       => 'Loyer & Charges (CIE/SODECI)',
                'montant_ht'      => 350000,
                'taux_tva'        => 18,
                'montant_tva'     => 63000,
                'montant_ttc'     => 413000,
            ]
        );

        Expense::firstOrCreate(
            ['numero_facture_fne' => 'FNE-OCI-2026-5591'],
            [
                'company_id'      => $company->id,
                'date_depense'    => now(),
                'fournisseur'     => "ORANGE CÔTE D'IVOIRE",
                'ncc_fournisseur' => '9504120K',
                'categorie'       => 'Télécoms & Internet',
                'montant_ht'      => 150000,
                'taux_tva'        => 18,
                'montant_tva'     => 27000,
                'montant_ttc'     => 177000,
            ]
        );

        // 6. Employés & Bulletins CNPS / ITS
        $e1 = Employee::firstOrCreate(
            ['matricule' => 'EMP-001'],
            [
                'company_id'      => $company->id,
                'nom_complet'     => 'KOUASSI Jean-Marc',
                'poste'           => 'Ingénieur Réseaux & Cloud',
                'numero_cnps'     => '1458963210',
                'type_contrat'    => 'CDI',
                'parts_fiscales'  => 2.0,
                'salaire_base'    => 450000,
                'sursalaire'      => 100000,
                'prime_transport' => 30000,
            ]
        );

        Employee::firstOrCreate(
            ['matricule' => 'EMP-002'],
            [
                'company_id'      => $company->id,
                'nom_complet'     => 'TRAORÉ Aminata',
                'poste'           => 'Responsable Administrative & Financière',
                'numero_cnps'     => '1458963211',
                'type_contrat'    => 'CDI',
                'parts_fiscales'  => 1.5,
                'salaire_base'    => 400000,
                'sursalaire'      => 50000,
                'prime_transport' => 30000,
            ]
        );

        Payslip::firstOrCreate(
            ['employee_id' => $e1->id, 'periode' => date('Y-m')],
            [
                'company_id'             => $company->id,
                'salaire_brut_imposable' => 550000,
                'prime_transport'        => 30000,
                'cnps_salarie'           => 34650,
                'its_retenu'             => 80500,
                'cnps_patronal'          => 47775,
                'fdfp_patronal'          => 6600,
                'net_a_payer'            => 464850,
            ]
        );

        // 7. Pièces Administratives & Marchés SIGOMAP
        TenderDocument::firstOrCreate(
            ['type_piece' => 'Attestation de Régularité Fiscale (DGI)'],
            [
                'company_id'      => $company->id,
                'numero_piece'    => 'DGI-ARF-2026-4412',
                'date_expiration' => now()->addDays(45),
            ]
        );

        TenderDocument::firstOrCreate(
            ['type_piece' => 'Attestation de Mise à Jour CNPS'],
            [
                'company_id'      => $company->id,
                'numero_piece'    => 'CNPS-2026-9901',
                'date_expiration' => now()->addDays(9),
            ]
        );

        Tender::firstOrCreate(
            ['reference_sigomap' => 'AO-2026-045-MEER'],
            [
                'company_id'            => $company->id,
                'autorite_contractante' => "Ministère de l'Équipement et de l'Entretien Routier",
                'objet'                 => 'Fourniture et installation de matériels informatiques',
                'montant_offre'         => 28500000,
                'caution_soumission'    => 500000,
                'date_limite_depot'     => now()->addDays(12),
                'statut'                => 'en_preparation',
            ]
        );

        Tender::firstOrCreate(
            ['reference_sigomap' => 'AO-2026-019-SODECI'],
            [
                'company_id'            => $company->id,
                'autorite_contractante' => 'SODECI',
                'objet'                 => 'Maintenance applicative et sécurité',
                'montant_offre'         => 14200000,
                'caution_soumission'    => 250000,
                'date_limite_depot'     => now()->subDays(10),
                'statut'                => 'attribue',
            ]
        );
    }
}
