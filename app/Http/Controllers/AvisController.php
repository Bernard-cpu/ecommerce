<?php

namespace App\Http\Controllers;

use App\Models\Avis;
use App\Models\Produit;
use Illuminate\Http\Request;

class AvisController extends Controller
{
    // US18 : enregistre (ou modifie) l'avis du client connecté sur un produit
    public function store(Request $request, Produit $produit)
    {
        // Seul un client ayant reçu le produit peut le noter
        abort_unless(auth()->user()->aAchete($produit), 403);

        $donnees = $request->validate([
            'note'        => 'required|integer|between:1,5',
            'commentaire' => 'nullable|string|max:1000',
        ]);

        // updateOrCreate : crée l'avis, ou met à jour celui qui existe déjà pour ce client et ce produit
        Avis::updateOrCreate(
            ['user_id' => auth()->id(), 'produit_id' => $produit->id], // Critère de recherche
            $donnees + ['date_avis' => now()]                          // Valeurs enregistrées
        );

        return back()->with('succes', 'Merci pour votre avis !');
    }
}
