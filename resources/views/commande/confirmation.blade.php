@extends('layouts.boutique')

@section('titre', 'Commande enregistrée')

@section('contenu')
    <div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold text-green-700 mb-2">Merci pour votre commande !</h1>
        <p class="mb-4">Référence : <strong>{{ $commande->reference }}</strong></p>

        {{-- Message selon le mode de paiement --}}
        @if ($commande->paiement->mode === 'livraison')
            <p class="bg-blue-50 p-3 rounded mb-4">
                Vous paierez {{ number_format($commande->montant_total, 0, ',', ' ') }} FCFA en espèces à la livraison.
            </p>
        @elseif ($commande->paiement->statut === 'reussi')
            {{-- Paiement validé --}}
            <p class="bg-green-50 text-green-800 p-3 rounded mb-4">
                Paiement reçu par {{ $commande->paiement->mode === 'flooz' ? 'Flooz' : 'T-Money' }}
                (réf. {{ $commande->paiement->reference_transaction }}).
            </p>
        @else
            {{-- Paiement en attente ou échoué : on propose de payer --}}
            <p class="bg-yellow-50 p-3 rounded mb-4">
                Paiement non finalisé.
                <a href="{{ route('paiement.show', $commande) }}" class="text-blue-600 underline">Payer maintenant</a>
            </p>
        @endif

        {{-- Détail des articles commandés --}}
        <table class="w-full text-sm mb-4">
            <thead class="text-left border-b">
                <tr><th class="py-2">Produit</th><th>Qté</th><th class="text-right">Sous-total</th></tr>
            </thead>
            <tbody>
                @foreach ($commande->ligneCommandes as $ligne)
                    <tr class="border-b">
                        <td class="py-2">{{ $ligne->produit->nom }}</td>
                        <td>{{ $ligne->quantite }}</td>
                        <td class="text-right">{{ number_format($ligne->sousTotal(), 0, ',', ' ') }} FCFA</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p class="text-right text-lg font-bold mb-4">
            Total : {{ number_format($commande->montant_total, 0, ',', ' ') }} FCFA
        </p>
        <p class="text-sm text-gray-600 mb-6">Livraison à : {{ $commande->adresse_livraison }}</p>

        <a href="{{ route('catalogue.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Continuer mes achats</a>
    </div>
@endsection