<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Paiement extends Model
{
    protected $fillable = ['mode', 'montant', 'reference_transaction',
                           'statut', 'date_paiement', 'commande_id'];

    protected $casts = ['date_paiement' => 'datetime'];

    // Le paiement règle une commande
    public function commande(): BelongsTo
    {
        return $this->belongsTo(Commande::class);
    }
}
