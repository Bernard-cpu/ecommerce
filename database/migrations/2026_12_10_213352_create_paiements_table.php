<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('paiements', function (Blueprint $table) {
            $table->id();                                              // Clé primaire
            $table->enum('mode', ['flooz', 'tmoney', 'livraison']);    // Mode de paiement
            $table->decimal('montant', 12, 2);                         // Montant payé
            $table->string('reference_transaction')
                ->nullable()->unique();                              // Référence renvoyée par l'agrégateur
            $table->enum('statut', ['en_attente', 'reussi', 'echoue'])
                ->default('en_attente');                             // Résultat du paiement
            $table->timestamp('date_paiement')->nullable();            // Rempli quand le paiement réussit
            $table->foreignId('commande_id')                           // Commande réglée
                ->unique()                                           // Une commande = un seul paiement (0..1)
                ->constrained('commandes')
                ->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};
