<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Produit;
use Illuminate\Http\Request;


class CatalogueController extends Controller
{
    // US01 + US07 : liste des produits, avec filtres catégorie, mot-clé et prix
public function index(Request $request)
    {
        // Valide les filtres pour éviter des valeurs absurdes dans l'URL
        $filtres = $request->validate([
            'categorie' => 'nullable|integer',
            'q'         => 'nullable|string|max:100',
            'prix_min'  => 'nullable|numeric|min:0',
            'prix_max'  => 'nullable|numeric|min:0',
        ]);

        $categories = Categorie::has('produits')->orderBy('nom')->get();
        $categorieActive = $filtres['categorie'] ?? null;

        $produits = Produit::with('categorie')
            ->withAvg('avis', 'note') // Note moyenne calculée par MySQL
            // Filtre catégorie
            ->when($categorieActive, fn ($r) => $r->where('categorie_id', $categorieActive))
            // Mot-clé cherché dans le nom OU la description
            // Les parenthèses (fonction) évitent que le OR annule les autres filtres
            ->when($filtres['q'] ?? null, function ($r, $motCle) {
                $r->where(function ($sous) use ($motCle) {
                    $sous->where('nom', 'like', "%{$motCle}%")
                        ->orWhere('description', 'like', "%{$motCle}%");
                });
            })

            // Prix minimum et maximum
            ->when($filtres['prix_min'] ?? null, fn ($r, $min) => $r->where('prix', '>=', $min))
            ->when($filtres['prix_max'] ?? null, fn ($r, $max) => $r->where('prix', '<=', $max))
            ->latest()
            ->paginate(12)
            ->withQueryString(); // Garde tous les filtres dans les liens de pagination

        return view('catalogue.index', compact('categories', 'produits', 'categorieActive'));
    }

    // US02 : fiche détaillée d'un produit
    public function show(Produit $produit)
    {
        // Nombre d'avis et note moyenne, calculés par MySQL
        $produit->loadCount('avis')->loadAvg('avis', 'note');

        // Liste des avis, les plus récents d'abord
        $avis = $produit->avis()->with('user')->latest('date_avis')->get();

        // Le client connecte peut-il noter ? A-t-il déjà noté ?
        $peutNoter = auth()->check() && auth()->user()->aAchete($produit);
        $monAvis   = auth()->check() ? $avis->firstWhere('user_id', auth()->id()) : null;
        // 4 autres produits de la même catégorie, pour inciter à continuer
        $similaires = Produit::where('categorie_id', $produit->categorie_id)
            ->where('id', '!=', $produit->id)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('catalogue.show', compact('produit', 'similaires', 'avis', 'peutNoter', 'monAvis'));
    }
}