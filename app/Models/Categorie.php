<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categorie extends Model
{
    // Champs remplissables depuis un formulaire
    protected $fillable = ['nom', 'description'];

    // Une catégorie contient 0..n produits
    public function produits(): HasMany
    {
        return $this->hasMany(Produit::class);
    }
}
