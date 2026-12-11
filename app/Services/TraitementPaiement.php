<?php

namespace App\Services;

use App\Models\Paiement;
use App\Models\Produit;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

// Applique le résultat d'un paiement (réussi ou échoué) à la commande et au stock
class TraitementPaiement
{
    // Paiement réussi : statuts, référence de transaction et baisse du stock
    public function reussir(Paiement $paiement): void
    {
        // Transaction : tout est appliqué, ou rien en cas d'erreur
        DB::transaction(function () use ($paiement) {
            // Relit le paiement en le verrouillant : empêche un double traitement
            // si deux requêtes arrivent en même temps
            $paiement = Paiement::whereKey($paiement->id)->lockForUpdate()->first();

            // Déjà traité : on ne fait rien (le stock ne doit baisser qu'une fois)
            if ($paiement->statut === 'reussi') {
                return;
            }

            $commande = $paiement->commande()->with('ligneCommandes')->first();

            // Diminue le stock de chaque produit, seulement s'il en reste assez
            foreach ($commande->ligneCommandes as $ligne) {
                $modifies = Produit::where('id', $ligne->produit_id)
                    ->where('stock', '>=', $ligne->quantite)
                    ->decrement('stock', $ligne->quantite);

                // Aucune ligne modifiée = stock insuffisant : on annule toute la transaction
                if ($modifies === 0) {
                    throw new RuntimeException('Stock insuffisant pour finaliser le paiement.');
                }
            }

            $paiement->update([
                'statut'                => 'reussi',
                'date_paiement'         => now(),
                'reference_transaction' => 'SIM-' . strtoupper(Str::random(10)), // Fausse référence opérateur
            ]);

            $commande->update(['statut' => 'payee']);
        });
    }

    // Paiement échoué : la commande reste "en_attente", le client pourra réessayer
    public function echouer(Paiement $paiement): void
    {
        if ($paiement->statut === 'reussi') {
            return; // Un paiement déjà réussi ne peut plus échouer
        }

        $paiement->update(['statut' => 'echoue']);
    }
}