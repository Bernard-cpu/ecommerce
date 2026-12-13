<?php

namespace App\Services;

use App\Models\Commande;
use App\Models\Produit;
use RuntimeException;

// Centralise tous les mouvements de stock liés aux commandes
class GestionStock
{
    // Retire du stock les articles de la commande (à appeler dans une transaction)
    public function deduire(Commande $commande): void
    {
        // Déjà retiré : on ne fait rien (protège contre un double appel)
        if ($commande->stock_deduit) {
            return;
        }

        $commande->loadMissing('ligneCommandes.produit');

        foreach ($commande->ligneCommandes as $ligne) {
            // Le "where stock >= quantité" rend la vérification et la baisse automatiques :
            // deux clients ne peuvent pas acheter le dernier article en même temps
            $modifies = Produit::where('id', $ligne->produit_id)
                ->where('stock', '>=', $ligne->quantite)
                ->decrement('stock', $ligne->quantite);

            if ($modifies === 0) {
                throw new RuntimeException("Stock insuffisant pour {$ligne->produit->nom}.");
            }
        }

        $commande->update(['stock_deduit' => true]);
    }

    // Remet en stock les articles d'une commande annulée
    public function restituer(Commande $commande): void
    {
        // Le stock n'avait jamais été retiré : rien à remettre
        if (! $commande->stock_deduit) {
            return;
        }

        $commande->loadMissing('ligneCommandes');

        foreach ($commande->ligneCommandes as $ligne) {
            Produit::where('id', $ligne->produit_id)->increment('stock', $ligne->quantite);
        }

        $commande->update(['stock_deduit' => false]);
    }
}