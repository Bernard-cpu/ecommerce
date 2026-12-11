<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Services\Panier;
use Illuminate\Http\Request;

class PanierController extends Controller
{
    // Laravel crée automatiquement l'objet Panier et le passe aux méthodes

    // Affiche le panier
    public function index(Panier $panier)
    {
        return view('panier.index', [
            'articles' => $panier->articles(),
            'total'    => $panier->calculerTotal(),
        ]);
    }

    // US08 : ajoute un produit depuis sa fiche
    public function ajouter(Request $request, Produit $produit, Panier $panier)
    {
        $request->validate(['quantite' => 'required|integer|min:1']);

        if (! $panier->ajouter($produit, $request->integer('quantite'))) {
            return back()->with('erreur', "Stock insuffisant : il reste {$produit->stock} article(s).");
        }

        return back()->with('succes', "{$produit->nom} a été ajouté au panier.");
    }

    // US09 : modifie la quantité d'une ligne
    public function modifier(Request $request, Produit $produit, Panier $panier)
    {
        $request->validate(['quantite' => 'required|integer|min:1']);

        if (! $panier->modifierQuantite($produit, $request->integer('quantite'))) {
            return back()->with('erreur', "Stock insuffisant pour {$produit->nom}.");
        }

        return back()->with('succes', 'Quantité mise à jour.');
    }

    // US09 : retire une ligne
    public function retirer(Produit $produit, Panier $panier)
    {
        $panier->retirer($produit->id);
        return back()->with('succes', "{$produit->nom} a été retiré du panier.");
    }
}