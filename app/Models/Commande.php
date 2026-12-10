<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Commande extends Model
{
    protected $fillable = ['reference', 'date_commande', 'montant_total',
                           'adresse_livraison', 'statut', 'user_id'];

    // Convertit date_commande en objet date
    protected $casts = ['date_commande' => 'datetime'];

    // La commande appartient à un client
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // La commande comporte 1..n lignes
    public function ligneCommandes(): HasMany
    {
        return $this->hasMany(LigneCommande::class);
    }

    // La commande est réglée par 0..1 paiement
    public function paiement(): HasOne
    {
        return $this->hasOne(Paiement::class);
    }
}
