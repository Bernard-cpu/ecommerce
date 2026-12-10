<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Produit extends Model
{
    protected $fillable = ['nom', 'description', 'prix', 'stock', 'image', 'categorie_id'];

    // Un produit appartient à une catégorie
    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }

    // Un produit apparaît dans 0..n lignes de commande
    public function ligneCommandes(): HasMany
    {
        return $this->hasMany(LigneCommande::class);
    }

    // Un produit reçoit 0..n avis
    public function avis(): HasMany
    {
        return $this->hasMany(Avis::class);
    }

    // Vrai si le produit peut être commandé
    public function estDisponible(): bool
    {
        return $this->stock > 0;
    }
}
