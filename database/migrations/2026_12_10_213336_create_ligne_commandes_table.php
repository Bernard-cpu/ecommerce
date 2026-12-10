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
        Schema::create('ligne_commandes', function (Blueprint $table) {
            $table->id();                                   // Clé primaire
            $table->unsignedInteger('quantite');            // Quantité commandée
            $table->decimal('prix_unitaire', 10, 2);        // Prix figé au moment de l'achat
            $table->foreignId('commande_id')                // Commande concernée
                ->constrained('commandes')
                ->cascadeOnDelete();                      // Supprimer la commande supprime ses lignes
            $table->foreignId('produit_id')                 // Produit acheté
                ->constrained('produits')
                ->restrictOnDelete();                     // Interdit de supprimer un produit déjà vendu
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ligne_commandes');
    }
};
