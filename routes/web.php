<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategorieController;
use App\Http\Controllers\Admin\ProduitController;
use App\Http\Controllers\CatalogueController;

Route::get('/', [CatalogueController::class, 'index'])->name('catalogue.index');
// Fiche d'un produit
Route::get('/produits/{produit}', [CatalogueController::class, 'show'])->name('catalogue.show');

// Groupe des routes d'administration : URL /admin/... et noms admin.xxx
// (la protection par connexion admin sera ajoutée au sprint 2)
Route::prefix('admin')->name('admin.')->group(function () {
    // Crée toutes les routes CRUD sauf "show" (inutile pour une catégorie)
    Route::resource('categories', CategorieController::class)
         ->except(['show'])
         ->parameters(['categories' => 'categorie']); // {categorie} au lieu de {category}

    Route::resource('produits', ProduitController::class)
         ->except(['show']);
});
