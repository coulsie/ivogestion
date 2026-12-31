<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\Core\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SuperAdminController extends Controller
{
    public function index()
    {
        abort_unless(Auth::user()->hasRole('super-admin'), 403, 'Accès réservé à l\'éditeur WILENI & CO TECHNOLOGIE.');

        $companies = Company::withCount('users')->latest()->get();
        return view('superadmin.companies', compact('companies'));
    }

    public function store(Request $request)
    {
        abort_unless(Auth::user()->hasRole('super-admin'), 403);

        $validated = $request->validate([
            'raison_sociale'    => 'required|string|max:191',
            'ncc'               => 'required|string|max:30|unique:companies,ncc',
            'regime_imposition' => 'required|string|max:30',
            'telephone'         => 'nullable|string|max:30',
            'ville'             => 'nullable|string|max:100',
            'plan_abonnement'   => 'required|in:essentiel,pro,entreprise',
            'duree_mois'        => 'required|integer|min:1|max:36',
            'gerant_name'       => 'required|string|max:191',
            'gerant_email'      => 'required|email|unique:users,email',
            'gerant_password'   => 'required|string|min:6',
        ]);

        DB::transaction(function () use ($validated) {
            $company = Company::create([
                'raison_sociale'       => $validated['raison_sociale'],
                'sigle'                => strtoupper(substr($validated['raison_sociale'], 0, 15)),
                'ncc'                  => strtoupper($validated['ncc']),
                'regime_imposition'    => $validated['regime_imposition'],
                'telephone'            => $validated['telephone'],
                'ville'                => $validated['ville'] ?? 'Abidjan',
                'plan_abonnement'      => $validated['plan_abonnement'],
                'abonnement_expire_le' => now()->addMonths((int) $validated['duree_mois']),
                'is_active'            => true,
            ]);

            $user = User::create([
                'company_id' => $company->id,
                'name'       => $validated['gerant_name'],
                'email'      => $validated['gerant_email'],
                'fonction'   => 'Gérant / Administrateur',
                'password'   => Hash::make($validated['gerant_password']),
                'is_active'  => true,
            ]);

            $user->assignRole('gerant');
        });

        return back()->with('success', 'Entreprise cliente et compte Gérant créés avec succès.');
    }

    public function toggleStatus(Company $company)
    {
        abort_unless(Auth::user()->hasRole('super-admin'), 403);

        $company->update(['is_active' => !$company->is_active]);

        return back()->with('success', "Statut de l'entreprise {$company->raison_sociale} mis à jour.");
    }
}
