<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // Liste des catégories avec le nombre de produits de chacune
    public function index()
    {
        $categories = Categorie::withCount('produits')->orderBy('nom')->get();
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    // Affiche le formulaire d'ajout
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    // Enregistre une nouvelle catégorie
    public function store(Request $request)
    {
        // Valide les données; en cas d'erreur, retour au formulaire automatiquement
        $donnees = $request->validate([
            'nom' => 'required|string|max:100|unique:categories,nom',
            'description' => 'nullable|string',
        ]);

        Categorie::create($donnees);

        return redirect()->route('admin.categories.index')
                        ->with('succes', 'Catégorie ajoutée.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Categorie $categorie)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    // Affiche le formulaire de modification
    public function edit(Categorie $categorie)
    {
        return view('admin.categories.edit', compact('categorie'));
    }

    /**
     * Update the specified resource in storage.
     */
    // Enregistre les modifications
    public function update(Request $request, Categorie $categorie)
    {
        $donnees = $request->validate([
            // Le nom doit rester unique, sauf pour la catégorie elle-même
            'nom'         => 'required|string|max:100|unique:categories,nom,' . $categorie->id,
            'description' => 'nullable|string',
        ]);

        $categorie->update($donnees);

        return redirect()->route('admin.categories.index')
                         ->with('succes', 'Catégorie modifiée.');
    }

    /**
     * Remove the specified resource from storage.
     */
    // Supprime une catégorie, seulement si elle est vide
    public function destroy(Categorie $categorie)
    {
        if ($categorie->produits()->exists()) {
            return back()->with('erreur', 'Impossible : cette catégorie contient des produits.');
        }

        $categorie->delete();

        return redirect()->route('admin.categories.index')
                         ->with('succes', 'Catégorie supprimée.');
        
    }
}
