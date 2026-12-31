<?php

namespace App\Http\Controllers\Billing;

use App\Http\Controllers\Controller;
use App\Models\Billing\Expense;
use App\Models\Billing\Invoice;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $mois = $request->input('mois', date('Y-m'));
        [$annee, $numMois] = explode('-', $mois);

        $expenses = Expense::whereYear('date_depense', $annee)
            ->whereMonth('date_depense', $numMois)
            ->latest('date_depense')
            ->get();

        // Calcul déclaration TVA mensuelle DGI
        $tvaCollectee = Invoice::whereYear('date_emission', $annee)
            ->whereMonth('date_emission', $numMois)
            ->where('fne_status', 'certifiee')
            ->sum('total_tva');

        $tvaDeductible = $expenses->sum('montant_tva');
        $tvaNetteAPayer = max(0, $tvaCollectee - $tvaDeductible);
        $creditTva = max(0, $tvaDeductible - $tvaCollectee);

        return view('billing.expenses.index', compact(
            'expenses', 'mois', 'tvaCollectee', 'tvaDeductible', 'tvaNetteAPayer', 'creditTva'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date_depense'       => 'required|date',
            'fournisseur'        => 'required|string|max:191',
            'ncc_fournisseur'    => 'nullable|string|max:30',
            'numero_facture_fne' => 'nullable|string|max:80',
            'categorie'          => 'required|string|max:100',
            'montant_ht'         => 'required|numeric|min:0',
            'taux_tva'           => 'required|numeric|in:0,9,18',
        ]);

        $tva = round($validated['montant_ht'] * ($validated['taux_tva'] / 100), 2);
        $validated['montant_tva'] = $tva;
        $validated['montant_ttc'] = $validated['montant_ht'] + $tva;

        Expense::create($validated);

        return back()->with('success', 'Dépense enregistrée et intégrée au calcul de TVA déductible.');
    }
}
