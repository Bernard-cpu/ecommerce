<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Services\Panier;
use App\Services\GestionStock;
use App\Mail\ConfirmationCommande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use RuntimeException;

class CommandeController extends Controller
{
    // US10 : récapitulatif du panier + formulaire d'adresse et de paiement
    public function create(Panier $panier)
    {
        $articles = $panier->articles();

        // Impossible de commander un panier vide
        if ($articles->isEmpty()) {
            return redirect()->route('panier.index')->with('erreur', 'Votre panier est vide.');
        }

        return view('commande.create', [
            'articles' => $articles,
            'total'    => $panier->calculerTotal(),
        ]);
    }

    // US10 + US12 + US16 : enregistre la commande
    public function store(Request $request, Panier $panier, GestionStock $stock)
    {
        $donnees = $request->validate([
            'adresse_livraison' => 'required|string|max:255',
            'mode'              => 'required|in:flooz,tmoney,livraison',
        ]);

        $articles = $panier->articles();

        if ($articles->isEmpty()) {
            return redirect()->route('panier.index')->with('erreur', 'Votre panier est vide.');
        }

        // Vérification rapide du stock pour un message précis avant d'aller plus loin
        foreach ($articles as $article) {
            if ($article['quantite'] > $article['produit']->stock) {
                return redirect()->route('panier.index')
                    ->with('erreur', "Stock insuffisant pour {$article['produit']->nom}. Ajustez la quantité.");
            }
        }

        try {
            $commande = DB::transaction(function () use ($donnees, $articles, $panier, $stock) {
                $total = $panier->calculerTotal();

                $commande = Commande::create([
                    'reference'         => 'CMD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                    'montant_total'     => $total,
                    'adresse_livraison' => $donnees['adresse_livraison'],
                    'statut'            => 'en_attente',
                    'user_id'           => auth()->id(),
                ]);

                foreach ($articles as $article) {
                    $commande->ligneCommandes()->create([
                        'produit_id'    => $article['produit']->id,
                        'quantite'      => $article['quantite'],
                        'prix_unitaire' => $article['produit']->prix,
                    ]);
                }

                $commande->paiement()->create([
                    'mode'    => $donnees['mode'],
                    'montant' => $total,
                    'statut'  => 'en_attente',
                ]);

                // Paiement à la livraison : la commande est ferme, on réserve le stock maintenant.
                // Pour Flooz/T-Money, il sera retiré seulement quand le paiement réussit.
                if ($donnees['mode'] === 'livraison') {
                    $stock->deduire($commande);
                }

                return $commande;
            });
        } catch (RuntimeException $e) {
            // Stock épuisé entre-temps : toute la transaction est annulée, aucune commande créée
            return redirect()->route('panier.index')->with('erreur', $e->getMessage());
        }

        $panier->vider();

        // Paiement à la livraison : confirmation immédiate et e-mail
        if ($donnees['mode'] === 'livraison') {
            try {
                Mail::to($commande->user)->send(new ConfirmationCommande($commande));
            } catch (\Throwable $e) {
                report($e);
            }

            return redirect()->route('commande.confirmation', $commande);
        }

        // Flooz ou T-Money : direction la page de paiement
        return redirect()->route('paiement.show', $commande);
    }

    // Page de confirmation après la commande
    public function confirmation(Commande $commande)
    {
        // Un client ne peut voir que SES commandes
        abort_if($commande->user_id !== auth()->id(), 403);

        // Charge les lignes, leurs produits et le paiement en une fois
        $commande->load('ligneCommandes.produit', 'paiement');

        return view('commande.confirmation', compact('commande'));
    }

    // US14 : liste des commandes du client connecté
    public function index()
    {
        $commandes = auth()->user()->commandes()   // Relation définie dans le modèle User
            ->with('paiement')                     // Évite une requête par ligne du tableau
            ->latest('date_commande')              // Les plus récentes d'abord
            ->paginate(10);

        return view('commande.index', compact('commandes'));
    }

    // US14 : détail d'une commande
    public function show(Commande $commande)
    {
        // Un client ne voit que SES commandes
        abort_if($commande->user_id !== auth()->id(), 403);

        $commande->load('ligneCommandes.produit', 'paiement');

        return view('commande.show', compact('commande'));
    }
}