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
        Schema::create('avis', function (Blueprint $table) {
            $table->id();                                   // Clé primaire
            $table->unsignedTinyInteger('note');            // Note de 1 à 5 (contrôlée dans le contrôleur)
            $table->text('commentaire')->nullable();        // Commentaire facultatif
            $table->timestamp('date_avis')->useCurrent();   // Date de l'avis
            $table->foreignId('user_id')                    // Auteur de l'avis
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('produit_id')                 // Produit noté
                ->constrained('produits')
                ->cascadeOnDelete();
            $table->unique(['user_id', 'produit_id']);      // Un seul avis par client et par produit
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('avis');
    }
};
