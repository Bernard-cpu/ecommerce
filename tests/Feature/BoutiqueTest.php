<?php

namespace Tests\Feature;

use App\Models\Categorie;
use App\Models\Commande;
use App\Models\Produit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BoutiqueTest extends TestCase
{
    // Recrée une base vide avant chaque test : les tests ne se polluent pas entre eux
    use RefreshDatabase;

    // ---------- Fonctions utilitaires ----------

    // Crée un utilisateur (client par défaut)
    private function creerUtilisateur(string $role = 'client'): User
    {
        return User::create([
            'nom'      => 'Test',
            'prenom'   => ucfirst($role),
            'email'    => uniqid() . '@test.tg',
            'password' => 'motdepasse1',
            'role'     => $role,
        ]);
    }

    // Crée un produit avec le stock voulu
    private function creerProduit(int $stock): Produit
    {
        $categorie = Categorie::create(['nom' => uniqid('cat')]);

        return Produit::create([
            'nom'          => 'Produit test',
            'prix'         => 5000,
            'stock'        => $stock,
            'categorie_id' => $categorie->id,
        ]);
    }

    // Fait passer une commande à un client : le panier est mis directement en session
    private function commander(User $client, Produit $produit, int $quantite, string $mode)
    {
        return $this->actingAs($client)
            ->withSession(['panier' => [$produit->id => $quantite]])
            ->post(route('commande.store'), [
                'adresse_livraison' => 'Lomé, quartier test',
                'mode'              => $mode,
            ]);
    }

    // ---------- Accès à l'administration ----------

    public function test_acces_administration_selon_le_role(): void
    {
        // Visiteur : renvoyé vers la connexion
        $this->get('/admin')->assertRedirect(route('login'));

        // Client : accès interdit (403)
        $this->actingAs($this->creerUtilisateur('client'))->get('/admin')->assertForbidden();

        // Administrateur : accès autorisé
        $this->actingAs($this->creerUtilisateur('admin'))->get('/admin')->assertOk();
    }

    // ---------- Stock ----------

    public function test_commande_a_la_livraison_retire_le_stock_et_annulation_le_restitue(): void
    {
        Mail::fake(); // Aucun vrai e-mail envoyé pendant les tests
        $produit = $this->creerProduit(10);

        $this->commander($this->creerUtilisateur(), $produit, 2, 'livraison');
        $this->assertEquals(8, $produit->fresh()->stock); // 10 - 2

        // L'admin annule : le stock revient à 10
        $commande = Commande::firstOrFail();
        $this->actingAs($this->creerUtilisateur('admin'))
             ->patch(route('admin.commandes.annuler', $commande));

        $this->assertEquals(10, $produit->fresh()->stock);
        $this->assertEquals('annulee', $commande->fresh()->statut);
    }

    public function test_commande_refusee_si_stock_insuffisant(): void
    {
        $produit = $this->creerProduit(3);

        // 5 demandés pour 3 en stock
        $this->commander($this->creerUtilisateur(), $produit, 5, 'livraison')
             ->assertRedirect(route('panier.index'));

        $this->assertDatabaseCount('commandes', 0); // Aucune commande créée
        $this->assertEquals(3, $produit->fresh()->stock);
    }

    public function test_paiement_en_ligne_retire_le_stock_une_seule_fois(): void
    {
        Mail::fake();
        $client  = $this->creerUtilisateur();
        $produit = $this->creerProduit(10);

        // Commande Flooz : le stock n'est pas touché tant que le paiement n'est pas validé
        $this->commander($client, $produit, 2, 'flooz');
        $this->assertEquals(10, $produit->fresh()->stock);

        $commande = Commande::firstOrFail();

        // On valide le paiement DEUX fois (comme un double clic ou une notification rejouée)
        for ($i = 0; $i < 2; $i++) {
            $this->actingAs($client)->post(route('paiement.traiter', $commande), [
                'telephone' => '90000000',
                'resultat'  => 'succes',
            ]);
        }

        $this->assertEquals(8, $produit->fresh()->stock); // Retiré une seule fois
        $this->assertEquals('payee', $commande->fresh()->statut);
    }

    // ---------- Confidentialité ----------

    public function test_un_client_ne_voit_pas_la_commande_d_un_autre(): void
    {
        Mail::fake();
        $this->commander($this->creerUtilisateur(), $this->creerProduit(10), 1, 'livraison');

        $this->actingAs($this->creerUtilisateur()) // Un autre client
             ->get(route('commande.show', Commande::firstOrFail()))
             ->assertForbidden();
    }

    // ---------- Avis ----------

    public function test_avis_reserve_aux_produits_livres_et_unique_par_client(): void
    {
        Mail::fake();
        $client  = $this->creerUtilisateur();
        $admin   = $this->creerUtilisateur('admin');
        $produit = $this->creerProduit(10);

        // Avant la livraison : avis interdit
        $this->commander($client, $produit, 1, 'livraison');
        $this->actingAs($client)->post(route('avis.store', $produit), ['note' => 5])->assertForbidden();

        // L'admin expédie puis livre la commande
        $commande = Commande::firstOrFail();
        $this->actingAs($admin)->patch(route('admin.commandes.avancer', $commande)); // expédiée
        $this->actingAs($admin)->patch(route('admin.commandes.avancer', $commande->fresh())); // livrée

        // Après la livraison : avis autorisé, et un second avis remplace le premier
        $this->actingAs($client)->post(route('avis.store', $produit), ['note' => 4, 'commentaire' => 'Bien']);
        $this->actingAs($client)->post(route('avis.store', $produit), ['note' => 2]);

        $this->assertDatabaseCount('avis', 1);
        $this->assertDatabaseHas('avis', ['produit_id' => $produit->id, 'note' => 2]);

        // Note hors limites : refusée
        $this->actingAs($client)->post(route('avis.store', $produit), ['note' => 9])
             ->assertSessionHasErrors('note');
    }
}