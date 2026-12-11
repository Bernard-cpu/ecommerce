<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Affiche le formulaire d'inscription
    public function formInscription()
    {
        return view('auth.inscription');
    }

    // US05 : crée le compte puis connecte directement le client
    public function inscrire(Request $request)
    {
        $donnees = $request->validate([
            'nom'       => 'required|string|max:100',
            'prenom'    => 'required|string|max:100',
            'email'     => 'required|email|max:255|unique:users,email',
            'telephone' => 'nullable|string|max:20',
            'password'  => 'required|string|min:8|confirmed', // Attend un champ password_confirmation
        ]);

        // Le rôle n'est jamais pris dans le formulaire : tout nouvel inscrit est client
        // Le mot de passe est haché automatiquement grâce au cast 'hashed' du modèle User
        $user = User::create($donnees);

        Auth::login($user);                  // Connexion immédiate
        $request->session()->regenerate();   // Nouvel identifiant de session (sécurité)

        return redirect()->route('catalogue.index')
                         ->with('succes', 'Bienvenue ' . $user->prenom . ' !');
    }

    // Affiche le formulaire de connexion
    public function formConnexion()
    {
        return view('auth.connexion');
    }

    // US06 : vérifie l'e-mail et le mot de passe
    public function connecter(Request $request)
    {
        $identifiants = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        // attempt() compare le mot de passe avec le hash enregistré
        // Le 2e paramètre active "se souvenir de moi" si la case est cochée
        if (Auth::attempt($identifiants, $request->boolean('souvenir'))) {
            $request->session()->regenerate();

            // L'admin va vers son espace ; le client retourne là où il voulait aller
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.produits.index');
            }
            return redirect()->intended(route('catalogue.index'));
        }

        // Échec : on revient avec un message, sans préciser lequel des deux est faux
        return back()->withErrors(['email' => 'E-mail ou mot de passe incorrect.'])
                     ->onlyInput('email');
    }

    // US06 : déconnexion complète
    public function deconnecter(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();       // Détruit la session
        $request->session()->regenerateToken();  // Nouveau jeton CSRF

        return redirect()->route('catalogue.index');
    }
}