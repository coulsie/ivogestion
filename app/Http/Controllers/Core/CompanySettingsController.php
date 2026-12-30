<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Services\FneApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompanySettingsController extends Controller
{
    public function edit()
    {
        $company = Auth::user()->company;
        return view('settings.company', compact('company'));
    }

    public function update(Request $request)
    {
        $company = Auth::user()->company;

        $validated = $request->validate([
            'raison_sociale'    => 'required|string|max:191',
            'sigle'             => 'nullable|string|max:50',
            'forme_juridique'   => 'required|string|max:30',
            'ncc'               => 'required|string|max:30|unique:companies,ncc,' . $company->id,
            'rccm'              => 'nullable|string|max:50',
            'numero_cnps'       => 'nullable|string|max:30',
            'regime_imposition' => 'required|string|max:30',
            'centre_impots'     => 'nullable|string|max:100',
            'code_sigomap'      => 'nullable|string|max:50',
            'telephone'         => 'nullable|string|max:30',
            'email'             => 'nullable|email|max:191',
            'ville'             => 'nullable|string|max:100',
            'adresse'           => 'nullable|string|max:191',
            'banque'            => 'nullable|string|max:100',
            'rib'               => 'nullable|string|max:50',
            'fne_mode'          => 'required|in:sandbox,production',
            'fne_api_key'       => 'nullable|string',
        ]);

        $validated['fne_actif'] = $request->boolean('fne_actif');

        if ($request->hasFile('logo')) {
            $validated['logo_path'] = $request->file('logo')->store('logos', 'public');
        }

        $company->update($validated);

        return back()->with('success', 'Paramètres fiscaux et FNE mis à jour avec succès.');
    }

    public function testFne(FneApiService $fneService)
    {
        $company = Auth::user()->company;
        $result = $fneService->testConnection($company);

        return response()->json($result);
    }
}
