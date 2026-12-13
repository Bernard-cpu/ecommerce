<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategorieController;
use App\Http\Controllers\Admin\ProduitController;
use App\Http\Controllers\CatalogueController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PanierController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\Admin\CommandeController as AdminCommandeController;
use App\Http\Controllers\Admin\TableauBordController;
use App\Http\Controllers\AvisController;

Route::get('/', [CatalogueController::class, 'index'])->name('catalogue.index');
// Fiche d'un produit
Route::get('/produits/{produit}', [CatalogueController::class, 'show'])->name('catalogue.show');

// Groupe des routes d'administration : URL /admin/... et noms admin.xxx
// (la protection par connexion admin sera ajoutée au sprint 2)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // URL /admin : page d'accueil de l'administration
    Route::get('/', TableauBordController::class)->name('tableau');
    // Crée toutes les routes CRUD sauf "show" (inutile pour une catégorie)
    Route::resource('categories', CategorieController::class)
         ->except(['show'])
         ->parameters(['categories' => 'categorie']); // {categorie} au lieu de {category}

    Route::resource('produits', ProduitController::class)
         ->except(['show']);
    
    Route::get('commandes', [AdminCommandeController::class, 'index'])->name('commandes.index');
    Route::get('commandes/{commande}', [AdminCommandeController::class, 'show'])->name('commandes.show');
    Route::patch('commandes/{commande}/avancer', [AdminCommandeController::class, 'avancer'])->name('commandes.avancer');
    Route::patch('commandes/{commande}/annuler', [AdminCommandeController::class, 'annuler'])->name('commandes.annuler');     
});

// Accessibles seulement aux visiteurs NON connectés
Route::middleware('guest')->group(function () {
    Route::get('/inscription', [AuthController::class, 'formInscription'])->name('inscription');
    Route::post('/inscription', [AuthController::class, 'inscrire']);
    Route::get('/connexion', [AuthController::class, 'formConnexion'])->name('login'); // "login" : nom attendu par Laravel
    Route::post('/connexion', [AuthController::class, 'connecter']);
});

// Déconnexion : seulement si connecté, et en POST (protégé par CSRF)
Route::post('/deconnexion', [AuthController::class, 'deconnecter'])
     ->middleware('auth')->name('deconnexion');

// Routes du panier : /panier/...
Route::prefix('panier')->name('panier.')->group(function () {
    Route::get('/', [PanierController::class, 'index'])->name('index');
    Route::post('/ajouter/{produit}', [PanierController::class, 'ajouter'])->name('ajouter');
    Route::patch('/modifier/{produit}', [PanierController::class, 'modifier'])->name('modifier');
    Route::delete('/retirer/{produit}', [PanierController::class, 'retirer'])->name('retirer');
});

// Commande : connexion obligatoire
// Un visiteur est envoyé vers /connexion, puis ramené ici automatiquement
Route::middleware('auth')->group(function () {
    Route::get('/commande/creer', [CommandeController::class, 'create'])->name('commande.create');
    Route::post('/commande', [CommandeController::class, 'store'])->name('commande.store');
    Route::get('/commande/{commande}/confirmation', [CommandeController::class, 'confirmation'])
         ->name('commande.confirmation');
    
    // Page de paiement simulée et traitement du résultat
    Route::get('/commande/{commande}/paiement', [PaiementController::class, 'show'])->name('paiement.show');
    Route::post('/commande/{commande}/paiement', [PaiementController::class, 'traiter'])->name('paiement.traiter');
    
    // Historique des commandes du client
    Route::get('/mes-commandes', [CommandeController::class, 'index'])->name('commande.index');
    Route::get('/mes-commandes/{commande}', [CommandeController::class, 'show'])->name('commande.show');

    // Gestion des avis
    Route::post('/produits/{produit}/avis', [AvisController::class, 'store'])->name('avis.store');
});