<?php

namespace App\Models\Billing;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use BelongsToCompany;

    protected $fillable = [
        'company_id', 'reference', 'designation', 'description',
        'type', 'unite', 'prix_unitaire_ht', 'taux_tva', 'is_active',
    ];

    protected $casts = [
        'prix_unitaire_ht' => 'decimal:2',
        'taux_tva' => 'decimal:2',
        'is_active' => 'boolean',
    ];
}
