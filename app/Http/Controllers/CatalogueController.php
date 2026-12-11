<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Produit;
use Illuminate\Http\Request;

class CatalogueController extends Controller
{
    // US01 : liste des produits, filtrable par catégorie (?categorie=3)
    public function index(Request $request)
    {
        // Seules les catégories qui ont au moins un produit apparaissent dans le menu
        $categories = Categorie::has('produits')->orderBy('nom')->get();

        // Catégorie choisie dans l'URL (null si aucune)
        $categorieActive = $request->query('categorie');

        // when() n'ajoute le filtre que si une catégorie est choisie
        $produits = Produit::with('categorie')
            ->when($categorieActive, fn ($requete) => $requete->where('categorie_id', $categorieActive))
            ->latest()
            ->paginate(12)
            ->withQueryString(); // Garde ?categorie=... dans les liens de pagination

        return view('catalogue.index', compact('categories', 'produits', 'categorieActive'));
    }

    // US02 : fiche détaillée d'un produit
    public function show(Produit $produit)
    {
        // 4 autres produits de la même catégorie, pour inciter à continuer
        $similaires = Produit::where('categorie_id', $produit->categorie_id)
            ->where('id', '!=', $produit->id)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('catalogue.show', compact('produit', 'similaires'));
    }
}