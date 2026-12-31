<?php

namespace App\Models\Payroll;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payslip extends Model
{
    use BelongsToCompany;

    protected $fillable = [
        'company_id', 'employee_id', 'periode',
        'salaire_brut_imposable', 'prime_transport',
        'cnps_salarie', 'its_retenu', 'cnps_patronal', 'fdfp_patronal',
        'net_a_payer', 'statut',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
