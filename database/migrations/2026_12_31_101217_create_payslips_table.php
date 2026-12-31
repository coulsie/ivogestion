<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payslips', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->index();
            $table->unsignedBigInteger('employee_id')->index();
            $table->string('periode', 20); // Ex: 2026-12
            $table->decimal('salaire_brut_imposable', 15, 2)->default(0);
            $table->decimal('prime_transport', 15, 2)->default(0);
            $table->decimal('cnps_salarie', 15, 2)->default(0); // 6.3% plafonné
            $table->decimal('its_retenu', 15, 2)->default(0);   // Impôt sur Traitements et Salaires
            $table->decimal('cnps_patronal', 15, 2)->default(0); // PF 5.75% + AT 2% + Retraite 7.7%
            $table->decimal('fdfp_patronal', 15, 2)->default(0); // 1.2% (0.4% TA + 0.8% FPC)
            $table->decimal('net_a_payer', 15, 2)->default(0);
            $table->string('statut', 20)->default('valide');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payslips');
    }
};
