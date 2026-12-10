<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Avis extends Model
{
    // Nom de table forcé (Laravel ne sait pas mettre "avis" au pluriel)
    protected $table = 'avis';

    protected $fillable = ['note', 'commentaire', 'date_avis', 'user_id', 'produit_id'];

    protected $casts = ['date_avis' => 'datetime'];

    // L'avis est rédigé par un client
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // L'avis porte sur un produit
    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }
}
