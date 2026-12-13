<div style="font-family: Arial, sans-serif; max-width: 600px; margin: auto; color: #222;">
    <h1 style="color: #1d4ed8;">Merci pour votre commande, {{ $commande->user->prenom }} !</h1>

    <p>Votre commande <strong>{{ $commande->reference }}</strong> est bien enregistrée.</p>

    {{-- Message selon le mode et le statut du paiement --}}
    @if ($commande->paiement->mode === 'livraison')
        <p style="background: #eff6ff; padding: 10px;">
            Vous paierez {{ number_format($commande->montant_total, 0, ',', ' ') }} FCFA en espèces à la livraison.
        </p>
    @else
        <p style="background: #f0fdf4; padding: 10px;">
            Paiement reçu par {{ $commande->paiement->mode === 'flooz' ? 'Flooz' : 'T-Money' }}
            (réf. {{ $commande->paiement->reference_transaction }}).
        </p>
    @endif

    {{-- Détail des articles --}}
    <table style="width: 100%; border-collapse: collapse;">
        <tr style="border-bottom: 2px solid #ddd; text-align: left;">
            <th style="padding: 8px;">Produit</th>
            <th>Qté</th>
            <th style="text-align: right;">Sous-total</th>
        </tr>
        @foreach ($commande->ligneCommandes as $ligne)
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 8px;">{{ $ligne->produit->nom }}</td>
                <td>{{ $ligne->quantite }}</td>
                <td style="text-align: right;">{{ number_format($ligne->sousTotal(), 0, ',', ' ') }} FCFA</td>
            </tr>
        @endforeach
    </table>

    <p style="text-align: right; font-size: 18px;">
        <strong>Total : {{ number_format($commande->montant_total, 0, ',', ' ') }} FCFA</strong>
    </p>

    <p>Livraison à : {{ $commande->adresse_livraison }}</p>

    <p style="color: #666; font-size: 13px;">{{ config('app.name') }} – Lomé, Togo</p>
</div>