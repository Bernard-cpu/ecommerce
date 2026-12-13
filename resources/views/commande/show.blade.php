@extends('layouts.boutique')

@section('titre', 'Commande ' . $commande->reference)

@section('contenu')
    <a href="{{ route('commande.index') }}" class="text-blue-600 text-sm">Retour aux commandes</a>

    <div class="bg-white p-6 rounded shadow mt-3">
        <div class="flex flex-wrap justify-between items-center gap-2 mb-4">
            <h1 class="text-2xl font-bold">Commande {{ $commande->reference }}</h1>
            <span class="px-3 py-1 rounded {{ $commande->couleurStatut() }}">{{ $commande->libelleStatut() }}</span>
        </div>

        <p class="text-gray-600 mb-4">Passée le {{ $commande->date_commande->format('d/m/Y à H:i') }}</p>

        {{-- Paiement en ligne non finalisé : on propose de payer --}}
        @if ($commande->statut === 'en_attente' && $commande->paiement->mode !== 'livraison')
            <p class="bg-yellow-50 p-3 rounded mb-4">
                Paiement non finalisé.
                <a href="{{ route('paiement.show', $commande) }}" class="text-blue-600 underline">Payer maintenant</a>
            </p>
        @endif

        {{-- Détail des articles --}}
        <table class="w-full text-sm mb-4">
            <thead class="text-left border-b">
                <tr>
                    <th class="py-2">Produit</th>
                    <th>Prix unitaire</th>
                    <th>Qté</th>
                    <th class="text-right">Sous-total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($commande->ligneCommandes as $ligne)
                    <tr class="border-b">
                        <td class="py-2">{{ $ligne->produit->nom }}</td>
                        {{-- Prix figé au moment de l'achat, même si le produit a changé de prix depuis --}}
                        <td>{{ number_format($ligne->prix_unitaire, 0, ',', ' ') }} FCFA</td>
                        <td>{{ $ligne->quantite }}</td>
                        <td class="text-right">{{ number_format($ligne->sousTotal(), 0, ',', ' ') }} FCFA</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p class="text-right text-lg font-bold mb-4">
            Total : {{ number_format($commande->montant_total, 0, ',', ' ') }} FCFA
        </p>

        <p class="text-sm text-gray-600">Livraison à : {{ $commande->adresse_livraison }}</p>
        @if ($commande->paiement->reference_transaction)
            <p class="text-sm text-gray-600">Référence de paiement : {{ $commande->paiement->reference_transaction }}</p>
        @endif
    </div>
@endsection