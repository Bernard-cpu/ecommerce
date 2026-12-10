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
        Schema::create('produits', function (Blueprint $table) {
            $table->id();                                   // Clé primaire
            $table->string('nom', 150);                     // Nom du produit
            $table->text('description')->nullable();        // Description détaillée
            $table->decimal('prix', 10, 2);                 // Prix en FCFA
            $table->unsignedInteger('stock')->default(0);   // Quantité disponible
            $table->string('image')->nullable();            // Chemin de l'image
            $table->foreignId('categorie_id')               // Clé étrangère vers categories
                ->constrained('categories')
                ->restrictOnDelete();                     // Interdit de supprimer une catégorie non vide
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};
