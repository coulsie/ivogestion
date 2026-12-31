<?php

namespace App\Models\Billing;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use BelongsToCompany;

    protected $fillable = [
        'company_id', 'date_depense', 'fournisseur', 'ncc_fournisseur',
        'numero_facture_fne', 'categorie', 'montant_ht', 'taux_tva',
        'montant_tva', 'montant_ttc',
    ];

    protected $casts = [
        'date_depense' => 'date',
    ];
}
