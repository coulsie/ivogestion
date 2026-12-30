<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->index();

            // Catégorie FNE DGI : B2B, B2C, B2G, B2F
            $table->string('type_client', 10)->default('B2B');
            $table->string('nom');
            $table->string('ncc', 30)->nullable(); // Obligatoire en B2B
            $table->string('rccm', 50)->nullable();
            $table->string('telephone', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('ville')->default('Abidjan');
            $table->string('adresse')->nullable();
            $table->boolean('exonere_tva')->default(false); // Ex: Ambassades, ONG, zones franches

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
