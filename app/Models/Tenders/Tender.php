<?php

namespace App\Models\Tenders;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;

class Tender extends Model
{
    use BelongsToCompany;

    protected $fillable = [
        'company_id', 'reference_sigomap', 'autorite_contractante',
        'objet', 'montant_offre', 'caution_soumission',
        'date_limite_depot', 'statut',
    ];

    protected $casts = [
        'date_limite_depot' => 'date',
    ];
}
