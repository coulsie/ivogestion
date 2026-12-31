<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $invoice->numero_interne }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        .header { width: 100%; border-bottom: 2px solid #1e3a8a; padding-bottom: 10px; margin-bottom: 20px; }
        .title { font-size: 18px; font-weight: bold; color: #1e3a8a; }
        .box { background: #f8fafc; border: 1px solid #cbd5e1; padding: 10px; margin-bottom: 15px; }
        table.items { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table.items th { background: #1e3a8a; color: #fff; padding: 8px; text-align: left; }
        table.items td { border-bottom: 1px solid #e2e8f0; padding: 8px; }
        .text-right { text-align: right; }
        .totals { width: 45%; float: right; margin-top: 20px; }
        .totals td { padding: 5px; }
        .fne-box { clear: both; margin-top: 40px; border: 1px dashed #059669; padding: 10px; background: #ecfdf5; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #64748b; border-top: 1px solid #cbd5e1; padding-top: 5px; }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td>
                <div class="title">{{ $invoice->company->raison_sociale }}</div>
                <div>{{ $invoice->company->forme_juridique }} • Régime : {{ $invoice->company->regime_imposition }}</div>
                <div>NCC : <strong>{{ $invoice->company->ncc }}</strong> | RCCM : {{ $invoice->company->rccm }}</div>
                <div>{{ $invoice->company->adresse }} - {{ $invoice->company->ville }}</div>
                <div>Tél : {{ $invoice->company->telephone }} | Email : {{ $invoice->company->email }}</div>
            </td>
            <td class="text-right">
                <div style="font-size: 16px; font-weight: bold;">FACTURE N° {{ $invoice->numero_interne }}</div>
                <div>Date d'émission : {{ $invoice->date_emission->format('d/m/Y') }}</div>
                @if($invoice->date_echeance)
                    <div>Échéance : {{ $invoice->date_echeance->format('d/m/Y') }}</div>
                @endif
                <div>Règlement : {{ strtoupper(str_replace('_', ' ', $invoice->mode_paiement)) }}</div>
            </td>
        </tr>
    </table>

    <div class="box">
        <strong>CLIENT ({{ $invoice->client->type_client }}) :</strong> {{ $invoice->client->nom }}<br>
        @if($invoice->client->ncc) <strong>NCC :</strong> {{ $invoice->client->ncc }}<br> @endif
        Adresse : {{ $invoice->client->adresse }} {{ $invoice->client->ville }} • Tél : {{ $invoice->client->telephone }}
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>Désignation</th>
                <th class="text-right">Qté</th>
                <th class="text-right">PU HT</th>
                <th class="text-right">TVA</th>
                <th class="text-right">Montant HT</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $item)
                <tr>
                    <td>{{ $item->designation }}</td>
                    <td class="text-right">{{ number_format($item->quantite, 2, ',', ' ') }}</td>
                    <td class="text-right">{{ number_format($item->prix_unitaire_ht, 0, ',', ' ') }}</td>
                    <td class="text-right">{{ $item->taux_tva }}%</td>
                    <td class="text-right">{{ number_format($item->montant_ht, 0, ',', ' ') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr><td>Total Hors Taxes (HT) :</td><td class="text-right"><strong>{{ number_format($invoice->total_ht, 0, ',', ' ') }} FCFA</strong></td></tr>
        <tr><td>Total TVA :</td><td class="text-right">{{ number_format($invoice->total_tva, 0, ',', ' ') }} FCFA</td></tr>
        <tr style="background: #1e3a8a; color: #fff; font-size: 14px;">
            <td><strong>NET À PAYER (TTC) :</strong></td>
            <td class="text-right"><strong>{{ number_format($invoice->total_ttc, 0, ',', ' ') }} FCFA</strong></td>
        </tr>
    </table>

    @if($invoice->fne_status === 'certifiee')
        <div class="fne-box">
            <table style="width: 100%;">
                <tr>
                    <td>
                        <strong style="color: #065f46;">FACTURE NORMALISÉE ÉLECTRONIQUE (DGI CÔTE D'IVOIRE)</strong><br>
                        Référence FNE : <strong>{{ $invoice->fne_reference }}</strong><br>
                        Sticker ID : {{ $invoice->fne_sticker_id }}<br>
                        Certifiée le : {{ $invoice->fne_certified_at?->format('d/m/Y H:i') }}
                    </td>
                    <td class="text-right">
                        @if($qrCodeBase64)
                            <img src="data:image/svg+xml;base64,{{ $qrCodeBase64 }}" width="95" height="95" alt="QR Code FNE">
                        @endif
                    </td>
                </tr>
            </table>
        </div>
    @endif

    <div class="footer">
        @if($invoice->company->rib)
            Règlement par virement : {{ $invoice->company->banque }} — RIB : {{ $invoice->company->rib }}<br>
        @endif
        {{ $invoice->company->raison_sociale }} • NCC : {{ $invoice->company->ncc }} • Généré via <strong>IvoGestion</strong> (Éditeur : <strong>WILENI & CO TECHNOLOGIE</strong>)
    </div>
</body>
</html>
