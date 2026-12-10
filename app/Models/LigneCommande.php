<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LigneCommande extends Model
{
    protected $fillable = ['quantite', 'prix_unitaire', 'commande_id', 'produit_id'];

    // La ligne appartient à une commande
    public function commande(): BelongsTo
    {
        return $this->belongsTo(Commande::class);
    }

    // La ligne concerne un produit
    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }

    // Prix × quantité
    public function sousTotal(): float
    {
        return $this->prix_unitaire * $this->quantite;
    }
}
