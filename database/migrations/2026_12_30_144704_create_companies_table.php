<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('raison_sociale');
            $table->string('sigle')->nullable();
            $table->string('forme_juridique')->default('SARL'); // SARL, SA, SAS, EI...

            // Identifiants légaux Côte d'Ivoire
            $table->string('ncc', 30)->unique(); // Numéro Compte Contribuable (DGI)
            $table->string('rccm', 50)->nullable();
            $table->string('numero_cnps', 30)->nullable();
            $table->string('regime_imposition')->default('RSI'); // Entreprenant, Microentreprise, RSI, RNI
            $table->string('centre_impots')->nullable();
            $table->string('code_sigomap', 50)->nullable(); // Identifiant fournisseur marchés publics

            // Coordonnées & Banque
            $table->string('telephone')->nullable();
            $table->string('email')->nullable();
            $table->string('ville')->default('Abidjan');
            $table->string('adresse')->nullable();
            $table->string('banque')->nullable();
            $table->string('rib', 50)->nullable();
            $table->string('logo_path')->nullable();

            // Paramètres API FNE (DGI)
            $table->string('fne_mode')->default('sandbox'); // sandbox ou production
            $table->text('fne_api_key')->nullable();
            $table->boolean('fne_actif')->default(false);

            // Abonnement SaaS IvoGestion
            $table->string('plan_abonnement')->default('essentiel'); // essentiel, pro, entreprise
            $table->date('abonnement_expire_le')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
