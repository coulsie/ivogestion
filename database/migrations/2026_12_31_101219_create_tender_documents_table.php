<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tender_documents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->index();
            $table->string('type_piece'); // Attestation Régularité Fiscale DGI, Attestation CNPS, Non-faillite, RCCM...
            $table->string('numero_piece', 80)->nullable();
            $table->date('date_delivrance')->nullable();
            $table->date('date_expiration');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tender_documents');
    }
};
