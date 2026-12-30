<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->index();

            $table->string('reference', 50)->nullable();
            $table->string('designation');
            $table->text('description')->nullable();
            $table->string('type')->default('service'); // produit ou service
            $table->string('unite')->default('Unité'); // Unité, Forfait, Jour, Kg, Carton...
            $table->decimal('prix_unitaire_ht', 15, 2)->default(0);
            $table->decimal('taux_tva', 5, 2)->default(18.00); // 18.00, 9.00 ou 0.00
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
