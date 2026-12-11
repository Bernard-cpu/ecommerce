<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Services\TraitementPaiement;
use Illuminate\Http\Request;
use RuntimeException;

class PaiementController extends Controller
{
    // Affiche la fausse page de l'opérateur
    public function show(Commande $commande)
    {
        // Un client ne paie que SES commandes
        abort_if($commande->user_id !== auth()->id(), 403);

        $commande->load('paiement');

        // Rien à payer en ligne : déjà payé, ou paiement à la livraison
        if ($commande->paiement->statut === 'reussi' || $commande->paiement->mode === 'livraison') {
            return redirect()->route('commande.confirmation', $commande);
        }

        return view('paiement.simulation', compact('commande'));
    }

    // Reçoit le choix du "client" (réussir ou échouer) et applique le résultat
    public function traiter(Request $request, Commande $commande, TraitementPaiement $traitement)
    {
        abort_if($commande->user_id !== auth()->id(), 403);

        $request->validate([
            // Numéro togolais : 8 chiffres
            'telephone' => ['required', 'regex:/^[0-9]{8}$/'],
            'resultat'  => 'required|in:succes,echec',
        ]);

        $paiement = $commande->paiement;

        try {
            if ($request->resultat === 'succes') {
                $traitement->reussir($paiement);
            } else {
                $traitement->echouer($paiement);
            }
        } catch (RuntimeException $e) {
            // Stock épuisé entre-temps
            return redirect()->route('panier.index')->with('erreur', $e->getMessage());
        }

        // Dans les deux cas, la page de confirmation affiche le statut réel
        return redirect()->route('commande.confirmation', $commande);
    }
}
