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
        Schema::create('commandes', function (Blueprint $table) {
            $table->id();                                        // Clé primaire
            $table->string('reference', 30)->unique();           // Ex : CMD-20261210-0001
            $table->timestamp('date_commande')->useCurrent();    // Date de la commande (maintenant par défaut)
            $table->decimal('montant_total', 12, 2);             // Total de la commande
            $table->string('adresse_livraison');                 // Adresse saisie à la commande
            $table->enum('statut', ['en_attente', 'payee', 'expediee', 'livree', 'annulee'])
                ->default('en_attente');                       // Statut de suivi
            $table->foreignId('user_id')                         // Client qui a commandé
                ->constrained('users')
                ->restrictOnDelete();                          // Garde l'historique des commandes
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};
