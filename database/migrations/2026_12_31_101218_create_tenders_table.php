<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->index();
            $table->string('reference_sigomap', 80);
            $table->string('autorite_contractante'); // Ministère, Mairie, Société d'État...
            $table->string('objet');
            $table->decimal('montant_offre', 15, 2)->default(0);
            $table->decimal('caution_soumission', 15, 2)->default(0);
            $table->date('date_limite_depot');
            $table->string('statut', 30)->default('en_preparation'); // en_preparation, depose, attribue, non_retenu
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenders');
    }
};
