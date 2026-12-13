<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Services\GestionStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommandeController extends Controller
{
    // Statuts valides pour le filtre (évite les valeurs fantaisistes dans l'URL)
    private const STATUTS = ['en_attente', 'payee', 'expediee', 'livree', 'annulee'];

    // Liste des commandes, filtrable par statut et par recherche (référence ou nom du client)
    public function index(Request $request)
    {
        $statut = in_array($request->query('statut'), self::STATUTS, true) ? $request->query('statut') : null;
        $recherche = $request->query('q');

        $commandes = Commande::with(['user', 'paiement'])
            ->when($statut, fn ($r) => $r->where('statut', $statut))
            ->when($recherche, function ($r, $mot) {
                // Parenthèses : le OR ne doit pas annuler le filtre de statut
                $r->where(function ($sous) use ($mot) {
                    $sous->where('reference', 'like', "%{$mot}%")
                         ->orWhereHas('user', fn ($u) => $u->where('nom', 'like', "%{$mot}%")
                                                           ->orWhere('prenom', 'like', "%{$mot}%"));
                });
            })
            ->latest('date_commande')
            ->paginate(15)
            ->withQueryString();

        // Nombre de commandes par statut, pour les onglets : ['payee' => 3, 'livree' => 5, ...]
        $compteurs = Commande::selectRaw('statut, count(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        return view('admin.commandes.index', compact('commandes', 'compteurs', 'statut'));
    }

    // Détail d'une commande
    public function show(Commande $commande)
    {
        $commande->load('ligneCommandes.produit', 'paiement', 'user');

        return view('admin.commandes.show', compact('commande'));
    }

    // Fait avancer la commande à l'étape suivante
    public function avancer(Commande $commande)
    {
        $commande->load('paiement');
        $suivant = $commande->prochainStatut();

        if ($suivant === null) {
            return back()->with('erreur', 'Aucune action possible sur cette commande.');
        }

        DB::transaction(function () use ($commande, $suivant) {
            $commande->update(['statut' => $suivant]);

            // Livraison avec paiement en espèces : l'argent est encaissé à la remise du colis
            if ($suivant === 'livree' && $commande->paiement->mode === 'livraison') {
                $commande->paiement->update([
                    'statut'        => 'reussi',
                    'date_paiement' => now(),
                ]);
            }
        });

        return back()->with('succes', 'Commande passée au statut : ' . $commande->libelleStatut() . '.');
    }

    // Annule une commande et remet les articles en stock
    public function annuler(Commande $commande, GestionStock $stock)
    {
        if (! $commande->peutEtreAnnulee()) {
            return back()->with('erreur', 'Cette commande ne peut plus être annulée.');
        }

        $commande->load('paiement');

        DB::transaction(function () use ($commande, $stock) {
            $stock->restituer($commande);                  // Sans effet si le stock n'avait pas été retiré
            $commande->update(['statut' => 'annulee']);
        });

        // Paiement déjà reçu en ligne : le remboursement se fait hors du site
        $message = 'Commande annulée, stock remis à jour.';
        if ($commande->paiement->statut === 'reussi') {
            $message .= ' Pensez à rembourser le client (paiement déjà reçu).';
        }

        return back()->with('succes', $message);
    }
}