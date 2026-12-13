<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\LigneCommande;
use App\Models\Paiement;
use App\Models\Produit;
use App\Models\User;

// Contrôleur à une seule action : __invoke est appelée directement par la route
class TableauBordController extends Controller
{
    public function __invoke()
    {
        // Chiffre d'affaires = somme des paiements réussis
        $ventesAujourdhui = Paiement::where('statut', 'reussi')
            ->whereDate('date_paiement', today())
            ->sum('montant');

        $ventesMois = Paiement::where('statut', 'reussi')
            ->whereBetween('date_paiement', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('montant');

        // Commandes du jour (hors annulées)
        $commandesAujourdhui = Commande::whereDate('date_commande', today())
            ->where('statut', '!=', 'annulee')
            ->count();

        // Commandes à expédier : payées en ligne, ou à la livraison encore en attente
        $aTraiter = Commande::where(function ($q) {
            $q->where('statut', 'payee')
              ->orWhere(function ($q2) {
                  $q2->where('statut', 'en_attente')
                     ->whereHas('paiement', fn ($p) => $p->where('mode', 'livraison'));
              });
        })->count();

        $nbClients = User::where('role', 'client')->count();

        // Alertes de stock
        $ruptures = Produit::where('stock', 0)->count();
        $stockBas = Produit::whereBetween('stock', [1, 5])->orderBy('stock')->take(5)->get();

        // Ventes des 7 derniers jours : [ '2026-12-13' => 25000, ... ]
        $ventesParJour = Paiement::where('statut', 'reussi')
            ->where('date_paiement', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw('DATE(date_paiement) as jour, SUM(montant) as total')
            ->groupBy('jour')
            ->pluck('total', 'jour');

        // On complète avec 0 pour les jours sans vente, afin d'avoir toujours 7 barres
        $graphique = collect(range(6, 0))->map(function ($i) use ($ventesParJour) {
            $date = now()->subDays($i);
            return [
                'label' => $date->format('d/m'),
                'total' => (float) ($ventesParJour[$date->toDateString()] ?? 0),
            ];
        });
        $maximum = max($graphique->max('total'), 1); // Évite une division par zéro

        // 5 produits les plus vendus (commandes annulées exclues)
        $topProduits = LigneCommande::selectRaw('produit_id, SUM(quantite) as vendus')
            ->whereHas('commande', fn ($q) => $q->where('statut', '!=', 'annulee'))
            ->groupBy('produit_id')
            ->orderByDesc('vendus')
            ->with('produit')
            ->take(5)
            ->get();

        // 5 dernières commandes
        $dernieresCommandes = Commande::with('user')->latest('date_commande')->take(5)->get();

        return view('admin.tableau', compact(
            'ventesAujourdhui', 'ventesMois', 'commandesAujourdhui', 'aTraiter', 'nbClients',
            'ruptures', 'stockBas', 'graphique', 'maximum', 'topProduits', 'dernieresCommandes'
        ));
    }
}