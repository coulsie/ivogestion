<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('invoice_id')->index();
            $table->unsignedBigInteger('product_id')->nullable()->index();

            $table->string('designation');
            $table->decimal('quantite', 12, 2)->default(1);
            $table->decimal('prix_unitaire_ht', 15, 2)->default(0);
            $table->decimal('remise_pourcent', 5, 2)->default(0);
            $table->decimal('taux_tva', 5, 2)->default(18.00);
            $table->decimal('montant_ht', 15, 2)->default(0);
            $table->decimal('montant_tva', 15, 2)->default(0);
            $table->decimal('montant_ttc', 15, 2)->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_items');
    }
};
