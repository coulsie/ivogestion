<?php

namespace App\Http\Controllers\Payroll;

use App\Http\Controllers\Controller;
use App\Models\Payroll\Employee;
use App\Models\Payroll\Payslip;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;


class PayrollController extends Controller
{
    public function index()
    {
        $employees = Employee::orderBy('nom_complet')->get();
        $payslips  = Payslip::with('employee')->latest()->take(20)->get();
        return view('payroll.index', compact('employees', 'payslips'));
    }

    public function storeEmployee(Request $request)
    {
        $validated = $request->validate([
            'matricule'       => 'required|string|max:30',
            'nom_complet'     => 'required|string|max:191',
            'poste'           => 'required|string|max:191',
            'numero_cnps'     => 'nullable|string|max:30',
            'type_contrat'    => 'required|in:CDI,CDD,Stage',
            'parts_fiscales'  => 'required|numeric|min:1|max:5',
            'salaire_base'    => 'required|numeric|min:75000', // SMIG CI = 75 000 FCFA
            'sursalaire'      => 'nullable|numeric|min:0',
            'prime_transport' => 'nullable|numeric|min:0',
        ]);

        $validated['sursalaire']      = $validated['sursalaire'] ?? 0;
        $validated['prime_transport'] = $validated['prime_transport'] ?? 30000;

        Employee::create($validated);

        return back()->with('success', 'Employé ajouté avec succès.');
    }

    public function generatePayslip(Request $request, Employee $employee)
    {
        $periode = $request->input('periode', date('Y-m'));

        // Calcul Paie Côte d'Ivoire (Réforme ITS)
        $brutImposable = (float) $employee->salaire_base + (float) $employee->sursalaire;
        $assietteCnps  = min($brutImposable, 3375000); // Plafond CNPS Retraite CI

        $cnpsSalarie   = round($assietteCnps * 0.063); // 6,3 % Retraite salarié
        $itsBrut       = $this->calculerItsMensuel($brutImposable, (float) $employee->parts_fiscales);

        $cnpsPatronal  = round($assietteCnps * 0.077) + round(min($brutImposable, 70000) * 0.0775); // Retraite 7.7% + PF/AT
        $fdfpPatronal  = round($brutImposable * 0.012); // 1,2 % FDFP

        $netAPayer     = $brutImposable - $cnpsSalarie - $itsBrut + (float) $employee->prime_transport;

        Payslip::updateOrCreate(
            ['employee_id' => $employee->id, 'periode' => $periode],
            [
                'salaire_brut_imposable' => $brutImposable,
                'prime_transport'        => $employee->prime_transport,
                'cnps_salarie'           => $cnpsSalarie,
                'its_retenu'             => $itsBrut,
                'cnps_patronal'          => $cnpsPatronal,
                'fdfp_patronal'          => $fdfpPatronal,
                'net_a_payer'            => $netAPayer,
                'statut'                 => 'valide',
            ]
        );

        return back()->with('success', "Bulletin de paie ({$periode}) généré pour {$employee->nom_complet}.");
    }

    private function calculerItsMensuel(float $brut, float $parts): float
    {
        // Barème progressif simplifié ITS Côte d'Ivoire + réduction RICF selon parts fiscales
        $impot = 0;
        if ($brut > 75000) {
            $impot += (min($brut, 240000) - 75000) * 0.16;
        }
        if ($brut > 240000) {
            $impot += (min($brut, 800000) - 240000) * 0.21;
        }
        if ($brut > 800000) {
            $impot += (min($brut, 2400000) - 800000) * 0.24;
        }
        if ($brut > 2400000) {
            $impot += ($brut - 2400000) * 0.28;
        }

        // Réduction Impôt Charge de Famille (RICF)
        $ricf = match (true) {
            $parts >= 3.0 => 22000,
            $parts >= 2.5 => 16500,
            $parts >= 2.0 => 11000,
            $parts >= 1.5 => 5500,
            default       => 0,
        };

        return max(0, round($impot - $ricf));
    }

        public function pdf(Payslip $payslip)
    {
        $payslip->load(['employee', 'company']);

        $pdf = Pdf::loadView('payroll.pdf', compact('payslip'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('Bulletin_' . $payslip->employee->matricule . '_' . $payslip->periode . '.pdf');
    }

}
