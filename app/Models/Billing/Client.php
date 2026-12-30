<?php

namespace App\Models\Billing;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use BelongsToCompany;

    protected $fillable = [
        'company_id', 'type_client', 'nom', 'ncc', 'rccm',
        'telephone', 'email', 'ville', 'adresse', 'exonere_tva',
    ];

    protected $casts = [
        'exonere_tva' => 'boolean',
    ];

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }
}
