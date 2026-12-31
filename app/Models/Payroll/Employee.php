<?php

namespace App\Models\Payroll;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    use BelongsToCompany;

    protected $fillable = [
        'company_id', 'matricule', 'nom_complet', 'poste', 'numero_cnps',
        'type_contrat', 'date_embauche', 'parts_fiscales',
        'salaire_base', 'sursalaire', 'prime_transport', 'is_active',
    ];

    protected $casts = [
        'date_embauche' => 'date',
        'is_active' => 'boolean',
    ];

    public function payslips(): HasMany
    {
        return $this->hasMany(Payslip::class);
    }
}
