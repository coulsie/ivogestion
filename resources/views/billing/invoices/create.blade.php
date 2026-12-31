@extends('layouts.app')

@section('title', 'Nouvelle Facture - IvoGestion')

@section('header')
    <h5 class="mb-0 fw-bold text-dark">
        <i class="bi bi-plus-circle-fill text-teal me-2"></i>Émettre une Nouvelle Facture
    </h5>
    <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Retour aux factures
    </a>
@endsection

@section('content')
    <div x-data="{
            items: [{ designation: '', quantite: 1, prix_unitaire_ht: 0, taux_tva: 18 }],
            addRow() { this.items.push({ designation: '', quantite: 1, prix_unitaire_ht: 0, taux_tva: 18 }); },
            removeRow(idx) { if(this.items.length > 1) this.items.splice(idx, 1); },
            totalHt() { return this.items.reduce((s, i) => s + (Number(i.quantite) * Number(i.prix_unitaire_ht)), 0); },
            totalTva() { return this.items.reduce((s, i) => s + ((Number(i.quantite) * Number(i.prix_unitaire_ht)) * (Number(i.taux_tva) / 100)), 0); },
            formatFcfa(v) { return Math.round(v).toLocaleString('fr-FR') + ' FCFA'; }
         }">

        <form action="{{ route('invoices.store') }}" method="POST">
            @csrf

            <!-- En-tête de facture -->
            <div class="mb-4 border-0 shadow-sm card">
                <div class="border-0 card-header bg-light-indigo fw-bold text-indigo">
                    <i class="bi bi-info-circle-fill me-2"></i>1. Informations générales & Client
                </div>
                <div class="card-body row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Client *</label>
                        <select name="client_id" required class="form-select">
                            <option value="">-- Sélectionner un client --</option>
                            @foreach($clients as $c)
                                <option value="{{ $c->id }}">{{ $c->nom }} ({{ $c->type_client }}{{ $c->ncc ? ' - NCC: '.$c->ncc : '' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-secondary">N° Facture *</label>
                        <input type="text" name="numero_interne" value="{{ $nextNumber }}" required class="form-control fw-bold text-primary">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-secondary">Date d'émission *</label>
                        <input type="date" name="date_emission" value="{{ date('Y-m-d') }}" required class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-secondary">Mode de règlement *</label>
                        <select name="mode_paiement" class="form-select">
                            <option value="virement">Virement Bancaire</option>
                            <option value="mobile_money">Mobile Money (Wave / OM / MTN)</option>
                            <option value="especes">Espèces</option>
                            <option value="cheque">Chèque</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-secondary">Date d'échéance</label>
                        <input type="date" name="date_echeance" value="{{ date('Y-m-d', strtotime('+30 days')) }}" class="form-control">
                    </div>
                </div>
            </div>

            <!-- Lignes de facturation -->
            <div class="mb-4 border-0 shadow-sm card">
                <div class="border-0 card-header bg-light-emerald fw-bold text-emerald d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-list-check me-2"></i>2. Lignes de facturation</span>
                    <button type="button" @click="addRow()" class="btn btn-dark btn-sm fw-semibold">
                        <i class="bi bi-plus-lg me-1"></i> Ajouter une ligne
                    </button>
                </div>
                <div class="p-0 card-body">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>Désignation</th>
                                    <th style="width: 110px;">Qté</th>
                                    <th style="width: 180px;">Prix Unitaire HT</th>
                                    <th style="width: 140px;">TVA (%)</th>
                                    <th style="width: 170px;" class="text-end">Total HT</th>
                                    <th style="width: 55px;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="(item, index) in items" :key="index">
                                    <tr>
                                        <td>
                                            <input type="text" :name="`items[${index}][designation]`" x-model="item.designation" required placeholder="Libellé de la prestation ou du produit" class="form-control form-control-sm">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" min="0.01" :name="`items[${index}][quantite]`" x-model="item.quantite" required class="form-control form-control-sm text-end">
                                        </td>
                                        <td>
                                            <input type="number" step="1" min="0" :name="`items[${index}][prix_unitaire_ht]`" x-model="item.prix_unitaire_ht" required class="form-control form-control-sm text-end">
                                        </td>
                                        <td>
                                            <select :name="`items[${index}][taux_tva]`" x-model="item.taux_tva" class="form-select form-select-sm">
                                                <option value="18">18 % (Normal)</option>
                                                <option value="9">9 % (Réduit)</option>
                                                <option value="0">0 % (Exonéré)</option>
                                            </select>
                                        </td>
                                        <td class="text-end fw-bold text-dark" x-text="formatFcfa(item.quantite * item.prix_unitaire_ht)"></td>
                                        <td class="text-center">
                                            <button type="button" @click="removeRow(index)" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Récapitulatif Financier -->
            <div class="mb-4 row justify-content-end">
                <div class="col-md-5">
                    <div class="border-0 shadow-sm card bg-light">
                        <div class="card-body">
                            <div class="mb-2 d-flex justify-content-between">
                                <span class="text-secondary fw-semibold">Total Hors Taxes (HT) :</span>
                                <strong x-text="formatFcfa(totalHt())"></strong>
                            </div>
                            <div class="mb-2 d-flex justify-content-between">
                                <span class="text-secondary fw-semibold">Total TVA :</span>
                                <strong x-text="formatFcfa(totalTva())"></strong>
                            </div>
                            <div class="pt-2 d-flex justify-content-between border-top fs-5 fw-bold text-primary">
                                <span>Net à Payer (TTC) :</span>
                                <span x-text="formatFcfa(totalHt() + totalTva())"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="gap-2 d-flex justify-content-end">
                <a href="{{ route('invoices.index') }}" class="px-4 btn btn-outline-secondary">Annuler</a>
                <button type="submit" class="px-4 shadow-sm btn btn-primary fw-bold">
                    <i class="bi bi-save me-1"></i> Enregistrer la facture
                </button>
            </div>
        </form>
    </div>
@endsection
