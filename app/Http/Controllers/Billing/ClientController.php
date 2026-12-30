<?php

namespace App\Http\Controllers\Billing;

use App\Http\Controllers\Controller;
use App\Models\Billing\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::latest()->paginate(15);
        return view('billing.clients.index', compact('clients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type_client' => 'required|in:B2B,B2C,B2G,B2F',
            'nom'         => 'required|string|max:191',
            'ncc'         => 'required_if:type_client,B2B|nullable|string|max:30',
            'rccm'        => 'nullable|string|max:50',
            'telephone'   => 'nullable|string|max:30',
            'email'       => 'nullable|email|max:191',
            'ville'       => 'nullable|string|max:100',
            'adresse'     => 'nullable|string|max:191',
        ], [
            'ncc.required_if' => 'Le Numéro de Compte Contribuable (NCC) est obligatoire pour un client B2B.',
        ]);

        $validated['exonere_tva'] = $request->boolean('exonere_tva');

        Client::create($validated);

        return back()->with('success', 'Client enregistré avec succès.');
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return back()->with('success', 'Client supprimé.');
    }
}
