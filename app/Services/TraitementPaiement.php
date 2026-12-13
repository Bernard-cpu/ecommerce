<?php

namespace App\Services;

use App\Models\Paiement;
use App\Models\Produit;
use App\Mail\ConfirmationCommande;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use RuntimeException;

// Applique le résultat d'un paiement (réussi ou échoué) à la commande et au stock
class TraitementPaiement
{
    // Paiement réussi : statuts, référence de transaction et baisse du stock
    public function reussir(Paiement $paiement): void
    {
        // La transaction renvoie true si le paiement vient d'être traité, false s'il l'était déjà
        $traite = DB::transaction(function () use ($paiement) {
            $paiement = Paiement::whereKey($paiement->id)->lockForUpdate()->first();

            // Déjà traité : rien à refaire
            if ($paiement->statut === 'reussi') {
                return false;
            }

            $commande = $paiement->commande()->with('ligneCommandes')->first();

            foreach ($commande->ligneCommandes as $ligne) {
                $modifies = Produit::where('id', $ligne->produit_id)
                    ->where('stock', '>=', $ligne->quantite)
                    ->decrement('stock', $ligne->quantite);

                if ($modifies === 0) {
                    throw new RuntimeException('Stock insuffisant pour finaliser le paiement.');
                }
            }

            $paiement->update([
                'statut'                => 'reussi',
                'date_paiement'         => now(),
                'reference_transaction' => 'SIM-' . strtoupper(Str::random(10)),
            ]);

            $commande->update(['statut' => 'payee']);

            return true;
        });

        // E-mail envoyé APRÈS la transaction, et seulement si le paiement vient d'être validé
        if ($traite) {
            try {
                $commande = $paiement->commande()->first();
                Mail::to($commande->user)->send(new ConfirmationCommande($commande));
            } catch (\Throwable $e) {
                report($e); // Journalise l'erreur sans bloquer le client
            }
        }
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