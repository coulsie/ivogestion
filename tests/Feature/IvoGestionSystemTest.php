<?php

namespace Tests\Feature;

use App\Models\Billing\Client;
use App\Models\Billing\Invoice;
use App\Models\Core\Company;
use App\Models\Payroll\Employee;
use App\Models\Payroll\Payslip;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class IvoGestionSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_parcours_complet_ivogestion_fne_paie_sigomap_et_superadmin(): void
    {
        // 1. Préparation des rôles et de l'entreprise test
        Role::firstOrCreate(['name' => 'super-admin']);
        Role::firstOrCreate(['name' => 'gerant']);

        $company = Company::create([
            'raison_sociale'    => 'ENTREPRISE TEST ABIDJAN SARL',
            'ncc'               => '9900112Z',
            'regime_imposition' => 'RSI',
            'fne_mode'          => 'sandbox',
            'fne_actif'         => true,
            'is_active'         => true,
        ]);

        $user = User::create([
            'company_id' => $company->id,
            'name'       => 'Testeur Wileni',
            'email'      => 'testeur@wilenicotech.ci',
            'password'   => bcrypt('password'),
            'is_active'  => true,
        ]);
        $user->assignRole(['super-admin', 'gerant']);

        $this->actingAs($user);

        // 2. Test Module Facturation & Certification FNE
        $client = Client::create([
            'company_id'  => $company->id,
            'type_client' => 'B2B',
            'nom'         => 'CLIENT B2B TEST',
            'ncc'         => '8877665A',
        ]);

        $responseInv = $this->post(route('invoices.store'), [
            'client_id'      => $client->id,
            'numero_interne' => 'FAC-TEST-001',
            'date_emission'  => now()->format('Y-m-d'),
            'mode_paiement'  => 'virement',
            'items'          => [
                ['designation' => 'Prestation Audit IT', 'quantite' => 1, 'prix_unitaire_ht' => 1000000, 'taux_tva' => 18],
            ],
        ]);
        $responseInv->assertRedirect();

        $invoice = Invoice::where('numero_interne', 'FAC-TEST-001')->first();
        $this->assertNotNull($invoice);
        $this->assertEquals(1180000, $invoice->total_ttc);

        // Certification DGI Sandbox
        $this->post(route('invoices.certify', $invoice))->assertSessionHas('success');
        $invoice->refresh();
        $this->assertEquals('certifiee', $invoice->fne_status);
        $this->assertNotNull($invoice->fne_reference);

        // 3. Test Module Paie CNPS / ITS & Génération Bulletin
        $employee = Employee::create([
            'company_id'      => $company->id,
            'matricule'       => 'TEST-EMP-01',
            'nom_complet'     => 'KOFFI Yao',
            'poste'           => 'Développeur Fullstack',
            'type_contrat'    => 'CDI',
            'parts_fiscales'  => 1.0,
            'salaire_base'    => 300000,
            'sursalaire'      => 0,
            'prime_transport' => 30000,
        ]);

        $this->post(route('payroll.generate', $employee), ['periode' => '2026-12'])
             ->assertSessionHas('success');

        $payslip = Payslip::where('employee_id', $employee->id)->first();
        $this->assertNotNull($payslip);
        $this->assertEquals(18900, $payslip->cnps_salarie);

        // 4. Test Console Super-Admin WILENI & CO TECHNOLOGIE
        $this->get(route('superadmin.companies.index'))
             ->assertStatus(200)
             ->assertSee('WILENI & CO TECHNOLOGIE');
    }
}
