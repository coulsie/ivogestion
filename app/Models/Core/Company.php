<?php

namespace App\Models\Core;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $fillable = [
        'raison_sociale', 'sigle', 'forme_juridique',
        'ncc', 'rccm', 'numero_cnps', 'regime_imposition', 'centre_impots', 'code_sigomap',
        'telephone', 'email', 'ville', 'adresse', 'banque', 'rib', 'logo_path',
        'fne_mode', 'fne_api_key', 'fne_actif',
        'plan_abonnement', 'abonnement_expire_le', 'is_active',
    ];

    protected $casts = [
        'fne_actif' => 'boolean',
        'is_active' => 'boolean',
        'abonnement_expire_le' => 'date',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
