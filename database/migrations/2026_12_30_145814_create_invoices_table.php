<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->index();
            $table->unsignedBigInteger('client_id')->index();
            $table->unsignedBigInteger('user_id')->nullable()->index(); // Créateur de la facture

            // Numérotation et type
            $table->string('numero_interne', 50); // Ex: FAC-2026-0001
            $table->string('type_facture', 20)->default('vente'); // vente, avoir, proforma
            $table->unsignedBigInteger('parent_invoice_id')->nullable(); // Si facture d'avoir
            $table->date('date_emission');
            $table->date('date_echeance')->nullable();

            // Montants en FCFA
            $table->decimal('total_ht', 15, 2)->default(0);
            $table->decimal('total_remise', 15, 2)->default(0);
            $table->decimal('total_tva', 15, 2)->default(0);
            $table->decimal('airsi_montant', 15, 2)->default(0); // Retenue AIRSI éventuelle
            $table->decimal('total_ttc', 15, 2)->default(0);
            $table->decimal('montant_paye', 15, 2)->default(0);

            // Règlement
            $table->string('statut_paiement', 20)->default('impayee'); // impayee, partielle, payee
            $table->string('mode_paiement', 30)->default('virement'); // especes, mobile_money, virement, cheque, carte

            // Certification FNE - DGI Côte d'Ivoire
            $table->string('fne_status', 20)->default('brouillon'); // brouillon, certifiee, erreur
            $table->string('fne_reference', 100)->nullable(); // Numéro officiel DGI
            $table->string('fne_sticker_id', 100)->nullable();
            $table->text('fne_token')->nullable(); // URL complète encodée dans le QR Code DGI
            $table->timestamp('fne_certified_at')->nullable();
            $table->text('fne_error_message')->nullable();

            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
