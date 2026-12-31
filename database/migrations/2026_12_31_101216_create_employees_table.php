<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->index();
            $table->string('matricule', 30);
            $table->string('nom_complet');
            $table->string('poste');
            $table->string('numero_cnps', 30)->nullable();
            $table->string('type_contrat', 20)->default('CDI'); // CDI, CDD, Stage
            $table->date('date_embauche')->nullable();
            $table->decimal('parts_fiscales', 3, 1)->default(1.0); // RICF : 1.0, 1.5, 2.0...
            $table->decimal('salaire_base', 15, 2)->default(0);
            $table->decimal('sursalaire', 15, 2)->default(0);
            $table->decimal('prime_transport', 15, 2)->default(30000); // Exonérée jusqu'à 30 000 FCFA
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
