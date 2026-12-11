<?php

namespace App\Services;

use App\Models\Produit;
use Illuminate\Support\Collection;

// Panier stocké en session sous la forme [id_produit => quantité]
class Panier
{
    // Clé utilisée dans la session
    private const CLE = 'panier';

    // Contenu brut : ex. [3 => 2, 7 => 1]
    private function contenu(): array
    {
        return session(self::CLE, []);
    }

    // Enregistre le contenu dans la session
    private function sauvegarder(array $contenu): void
    {
        session([self::CLE => $contenu]);
    }

    // US08 : ajoute une quantité ; renvoie false si le stock ne suffit pas
    public function ajouter(Produit $produit, int $quantite): bool
    {
        $contenu = $this->contenu();
        $nouvelleQuantite = ($contenu[$produit->id] ?? 0) + $quantite;

        if ($nouvelleQuantite > $produit->stock) {
            return false;
        }

        $contenu[$produit->id] = $nouvelleQuantite;
        $this->sauvegarder($contenu);
        return true;
    }

    // US09 : remplace la quantité d'un article ; renvoie false si le stock ne suffit pas
    public function modifierQuantite(Produit $produit, int $quantite): bool
    {
        if ($quantite > $produit->stock) {
            return false;
        }

        $contenu = $this->contenu();
        $contenu[$produit->id] = $quantite;
        $this->sauvegarder($contenu);
        return true;
    }

    // US09 : retire un article
    public function retirer(int $produitId): void
    {
        $contenu = $this->contenu();
        unset($contenu[$produitId]);
        $this->sauvegarder($contenu);
    }

    // Vide entièrement le panier (utilisé après la commande, au sprint 3)
    public function vider(): void
    {
        session()->forget(self::CLE);
    }

    // Liste détaillée : produit, quantité et sous-total de chaque ligne
    public function articles(): Collection
    {
        $contenu = $this->contenu();

        // Charge tous les produits du panier en une seule requête
        $produits = Produit::whereIn('id', array_keys($contenu))->get();

        return $produits->map(fn ($produit) => [
            'produit'   => $produit,
            'quantite'  => $contenu[$produit->id],
            'sousTotal' => $produit->prix * $contenu[$produit->id],
        ]);
    }

    // Montant total du panier
    public function calculerTotal(): float
    {
        return $this->articles()->sum('sousTotal');
    }

    // Nombre total d'articles (pour le badge de l'en-tête)
    public function nombreArticles(): int
    {
        return array_sum($this->contenu());
    }
}