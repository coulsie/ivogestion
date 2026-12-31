<?php

namespace App\Models\Tenders;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;

class TenderDocument extends Model
{
    use BelongsToCompany;

    protected $fillable = [
        'company_id', 'type_piece', 'numero_piece',
        'date_delivrance', 'date_expiration',
    ];

    protected $casts = [
        'date_delivrance' => 'date',
        'date_expiration' => 'date',
    ];

    public function getJoursRestantsAttribute(): int
    {
        return (int) now()->startOfDay()->diffInDays($this->date_expiration->startOfDay(), false);
    }
}
