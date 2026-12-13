<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\LigneCommande;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['nom', 'prenom', 'email', 'password', 
    'telephone', 'adresse', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */

    // Un client passe 0..n commandes
    public function commandes(): HasMany
    {
        return $this->hasMany(Commande::class);
    }

    // Un client rédige 0..n avis
    public function avis(): HasMany
    {
        return $this->hasMany(Avis::class);
    }

    // Raccourci pour vérifier si l'utilisateur est administrateur
    public function estAdmin(): bool
    {
        return $this->role === 'admin';
    }
    
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Vrai si le client a reçu ce produit (commande livrée)
    public function aAchete(Produit $produit): bool
    {
        return LigneCommande::where('produit_id', $produit->id)
            ->whereHas('commande', fn ($q) => $q->where('user_id', $this->id)
                                                ->where('statut', 'livree'))
            ->exists();
    }
}
