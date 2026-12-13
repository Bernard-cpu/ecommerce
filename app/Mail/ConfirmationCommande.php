<?php

namespace App\Mail;

use App\Models\Commande;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

// E-mail envoyé au client quand sa commande est confirmée
class ConfirmationCommande extends Mailable
{
    use Queueable, SerializesModels;

    // Une propriété publique est automatiquement disponible dans la vue ($commande)
    public function __construct(public Commande $commande)
    {
        // Charge les relations nécessaires à l'affichage, si elles ne le sont pas déjà
        $this->commande->loadMissing('ligneCommandes.produit', 'paiement', 'user');
    }

    // Objet de l'e-mail
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Confirmation de votre commande ' . $this->commande->reference,
        );
    }

    // Vue Blade utilisée pour le corps de l'e-mail
    public function content(): Content
    {
        return new Content(view: 'emails.confirmation-commande');
    }
}