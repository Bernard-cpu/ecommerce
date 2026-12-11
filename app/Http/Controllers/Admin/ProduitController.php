<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProduitController extends Controller
{
    // Règles communes à l'ajout et à la modification
    private function regles(): array
    {
        return [
            'nom'          => 'required|string|max:150',
            'description'  => 'nullable|string',
            'prix'         => 'required|numeric|min:0',
            'stock'        => 'required|integer|min:0',
            'categorie_id' => 'required|exists:categories,id', // La catégorie doit exister
            'image'        => 'nullable|image|max:2048',        // Image de 2 Mo maximum
        ];
    }

    // Liste paginée des produits, avec leur catégorie chargée en une seule requête
    public function index()
    {
        $produits = Produit::with('categorie')->latest()->paginate(10);
        return view('admin.produits.index', compact('produits'));
    }

    // Formulaire d'ajout : on lui passe les catégories pour la liste déroulante
    public function create()
    {
        $categories = Categorie::orderBy('nom')->get();
        return view('admin.produits.create', compact('categories'));
    }

    // Enregistre un nouveau produit
    public function store(Request $request)
    {
        $donnees = $request->validate($this->regles());

        // Si une image est envoyée, on la range dans storage/app/public/produits
        if ($request->hasFile('image')) {
            $donnees['image'] = $request->file('image')->store('produits', 'public');
        }

        Produit::create($donnees);

        return redirect()->route('admin.produits.index')
                         ->with('succes', 'Produit ajouté.');
    }

    // Formulaire de modification
    public function edit(Produit $produit)
    {
        $categories = Categorie::orderBy('nom')->get();
        return view('admin.produits.edit', compact('produit', 'categories'));
    }

    // Enregistre les modifications
    public function update(Request $request, Produit $produit)
    {
        $donnees = $request->validate($this->regles());

        if ($request->hasFile('image')) {
            // On supprime l'ancienne image pour ne pas encombrer le disque
            if ($produit->image) {
                Storage::disk('public')->delete($produit->image);
            }
            $donnees['image'] = $request->file('image')->store('produits', 'public');
        }

        $produit->update($donnees);

        return redirect()->route('admin.produits.index')
                         ->with('succes', 'Produit modifié.');
    }

    // Supprime un produit, sauf s'il a déjà été vendu
    public function destroy(Produit $produit)
    {
        if ($produit->ligneCommandes()->exists()) {
            return back()->with('erreur', 'Impossible : ce produit figure dans des commandes.');
        }

        // Supprime aussi son image
        if ($produit->image) {
            Storage::disk('public')->delete($produit->image);
        }

        $produit->delete();

        return redirect()->route('admin.produits.index')
                         ->with('succes', 'Produit supprimé.');
    }
}