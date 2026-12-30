<?php

namespace App\Models\Billing;

use App\Models\User;
use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    use BelongsToCompany;

    protected $fillable = [
        'company_id', 'client_id', 'user_id',
        'numero_interne', 'type_facture', 'parent_invoice_id',
        'date_emission', 'date_echeance',
        'total_ht', 'total_remise', 'total_tva', 'airsi_montant', 'total_ttc', 'montant_paye',
        'statut_paiement', 'mode_paiement',
        'fne_status', 'fne_reference', 'fne_sticker_id', 'fne_token', 'fne_certified_at', 'fne_error_message',
        'notes',
    ];

    protected $casts = [
        'date_emission' => 'date',
        'date_echeance' => 'date',
        'fne_certified_at' => 'datetime',
        'total_ht' => 'decimal:2',
        'total_tva' => 'decimal:2',
        'total_ttc' => 'decimal:2',
        'montant_paye' => 'decimal:2',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function getResteAPayerAttribute(): float
    {
        return max(0, (float) $this->total_ttc - (float) $this->montant_paye);
    }
}
