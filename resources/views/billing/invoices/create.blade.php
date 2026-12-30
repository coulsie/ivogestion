<x-app-layout>
    <x-slot name="header">
        <h5 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2 text-primary"></i>Émettre une Nouvelle Facture</h5>
    </x-slot>

    <div class="card border-0 shadow-sm"
         x-data="{
            items: [{ designation: '', quantite: 1, prix_unitaire_ht: 0, taux_tva: 18 }],
            addRow() { this.items.push({ designation: '', quantite: 1, prix_unitaire_ht: 0, taux_tva: 18 }); },
            removeRow(idx) { if(this.items.length > 1) this.items.splice(idx, 1); },
            totalHt() { return this.items.reduce((s, i) => s + (Number(i.quantite) * Number(i.prix_unitaire_ht)), 0); },
            totalTva() { return this.items.reduce((s, i) => s + ((Number(i.quantite) * Number(i.prix_unitaire_ht)) * (Number(i.taux_tva) / 100)), 0); },
            formatFcfa(v) { return Math.round(v).toLocaleString('fr-FR') + ' FCFA'; }
         }">
        <div class="card-body">
            <form action="{{ route('invoices.store') }}" method="POST">
                @csrf
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Client *</label>
                        <select name="client_id" required class="form-select">
                            <option value="">-- Sélectionner un client --</option>
                            @foreach($clients as $c)
                                <option value="{{ $c->id }}">{{ $c->nom }} ({{ $c->type_client }}{{ $c->ncc ? ' - NCC: '.$c->ncc : '' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">N° Facture *</label>
                        <input type="text" name="numero_interne" value="{{ $nextNumber }}" required class="form-control fw-bold">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Date d'émission *</label>
                        <input type="date" name="date_emission" value="{{ date('Y-m-d') }}" required class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Mode de règlement *</label>
                        <select name="mode_paiement" class="form-select">
                            <option value="virement">Virement Bancaire</option>
                            <option value="mobile_money">Mobile Money (Wave / OM / MTN)</option>
                            <option value="especes">Espèces</option>
                            <option value="cheque">Chèque</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Date d'échéance</label>
                        <input type="date" name="date_echeance" value="{{ date('Y-m-d', strtotime('+30 days')) }}" class="form-control">
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold mb-0">Lignes de facturation</h6>
                    <button type="button" @click="addRow()" class="btn btn-dark btn-sm"><i class="bi bi-plus-lg"></i> Ajouter une ligne</button>
                </div>

                <div class="table-responsive mb-4">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Désignation</th>
                                <th style="width: 100px;">Qté</th>
                                <th style="width: 170px;">Prix Unitaire HT</th>
                                <th style="width: 130px;">TVA</th>
                                <th style="width: 160px;" class="text-end">Total HT</th>
                                <th style="width: 50px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(item, index) in items" :key="index">
                                <tr>
                                    <td><input type="text" :name="`items[${index}][designation]`" x-model="item.designation" required placeholder="Libellé article ou service" class="form-control form-control-sm"></td>
                                    <td><input type="number" step="0.01" min="0.01" :name="`items[${index}][quantite]`" x-model="item.quantite" required class="form-control form-control-sm text-end"></td>
                                    <td><input type="number" step="1" min="0" :name="`items[${index}][prix_unitaire_ht]`" x-model="item.prix_unitaire_ht" required class="form-control form-control-sm text-end"></td>
                                    <td>
                                        <select :name="`items[${index}][taux_tva]`" x-model="item.taux_tva" class="form-select form-select-sm">
                                            <option value="18">18 %</option>
                                            <option value="9">9 %</option>
                                            <option value="0">0 % (Exo)</option>
                                        </select>
                                    </td>
                                    <td class="text-end fw-bold" x-text="formatFcfa(item.quantite * item.prix_unitaire_ht)"></td>
                                    <td class="text-center"><button type="button" @click="removeRow(index)" class="btn btn-sm btn-outline-danger"><i class="bi bi-x"></i></button></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <div class="row justify-content-end mb-4">
                    <div class="col-md-4">
                        <div class="bg-light p-3 rounded border">
                            <div class="d-flex justify-content-between mb-1"><span>Total HT :</span><strong x-text="formatFcfa(totalHt())"></strong></div>
                            <div class="d-flex justify-content-between mb-2"><span>Total TVA :</span><strong x-text="formatFcfa(totalTva())"></strong></div>
                            <div class="d-flex justify-content-between border-top pt-2 fs-5 text-primary fw-bold">
                                <span>Net à Payer TTC :</span><span x-text="formatFcfa(totalHt() + totalTva())"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Enregistrer la facture</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
