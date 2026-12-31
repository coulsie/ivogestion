<?php

namespace App\Http\Controllers\Tenders;

use App\Http\Controllers\Controller;
use App\Models\Tenders\Tender;
use App\Models\Tenders\TenderDocument;
use Illuminate\Http\Request;

class TenderController extends Controller
{
    public function index()
    {
        $tenders   = Tender::orderBy('date_limite_depot')->get();
        $documents = TenderDocument::orderBy('date_expiration')->get();
        return view('tenders.index', compact('tenders', 'documents'));
    }

    public function storeTender(Request $request)
    {
        $validated = $request->validate([
            'reference_sigomap'     => 'required|string|max:80',
            'autorite_contractante' => 'required|string|max:191',
            'objet'                 => 'required|string|max:191',
            'montant_offre'         => 'required|numeric|min:0',
            'caution_soumission'    => 'nullable|numeric|min:0',
            'date_limite_depot'     => 'required|date',
            'statut'                => 'required|in:en_preparation,depose,attribue,non_retenu',
        ]);

        $validated['caution_soumission'] = $validated['caution_soumission'] ?? 0;

        Tender::create($validated);

        return back()->with('success', 'Dossier d\'appel d\'offres SIGOMAP enregistré.');
    }

    public function storeDocument(Request $request)
    {
        $validated = $request->validate([
            'type_piece'      => 'required|string|max:191',
            'numero_piece'    => 'nullable|string|max:80',
            'date_delivrance' => 'nullable|date',
            'date_expiration' => 'required|date',
        ]);

        TenderDocument::create($validated);

        return back()->with('success', 'Pièce administrative ajoutée au coffre-fort.');
    }
}
