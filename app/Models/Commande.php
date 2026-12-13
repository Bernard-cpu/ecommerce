<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Commande extends Model
{
    protected $fillable = ['reference', 'date_commande', 'montant_total',
                           'adresse_livraison', 'statut', 'user_id',
                           'stock_deduit'];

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

    // Texte lisible du statut, affiché au client
    public function libelleStatut(): string
    {
        return match ($this->statut) {
            'en_attente' => 'En attente',
            'payee'      => 'Payée',
            'expediee'   => 'Expédiée',
            'livree'     => 'Livrée',
            'annulee'    => 'Annulée',
            default      => $this->statut,
        };
    }

    // Classes Tailwind du badge selon le statut
    public function couleurStatut(): string
    {
        return match ($this->statut) {
            'en_attente' => 'bg-yellow-100 text-yellow-800',
            'payee'      => 'bg-blue-100 text-blue-800',
            'expediee'   => 'bg-purple-100 text-purple-800',
            'livree'     => 'bg-green-100 text-green-800',
            'annulee'    => 'bg-red-100 text-red-800',
            default      => 'bg-gray-100 text-gray-800',
        };
    }

    // Renvoie le prochain statut logique, ou null s'il n'y a rien à faire
    public function prochainStatut(): ?string
    {
        // Paiement à la livraison : pas d'attente de paiement en ligne
        $livraison = $this->paiement->mode === 'livraison';

        return match (true) {
            $this->statut === 'en_attente' && $livraison => 'expediee',
            $this->statut === 'payee'                    => 'expediee',
            $this->statut === 'expediee'                 => 'livree',
            default                                      => null, // en attente de paiement, livrée ou annulée
        };
    }

    // Une commande ne peut être annulée que tant qu'elle n'est pas expédiée
    public function peutEtreAnnulee(): bool
    {
        return in_array($this->statut, ['en_attente', 'payee'], true);
    }
}
