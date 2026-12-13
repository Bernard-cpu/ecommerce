@extends('layouts.admin')

@section('contenu')
    <a href="{{ route('admin.commandes.index') }}" class="text-blue-600 text-sm">Retour aux commandes</a>

    @php
        // Étape suivante possible (null si aucune)
        $suivant = $commande->prochainStatut();
    @endphp

    <div class="bg-white p-6 rounded shadow mt-3">
        <div class="flex flex-wrap justify-between items-center gap-2 mb-4">
            <h1 class="text-2xl font-bold">{{ $commande->reference }}</h1>
            <span class="px-3 py-1 rounded {{ $commande->couleurStatut() }}">{{ $commande->libelleStatut() }}</span>
        </div>

        {{-- Informations client --}}
        <div class="grid md:grid-cols-2 gap-4 mb-6 text-sm">
            <div>
                <p class="font-semibold">Client</p>
                <p>{{ $commande->user->prenom }} {{ $commande->user->nom }}</p>
                <p>{{ $commande->user->email }}</p>
                <p>{{ $commande->user->telephone ?? 'Téléphone non renseigné' }}</p>
            </div>
            <div>
                <p class="font-semibold">Livraison</p>
                <p>{{ $commande->adresse_livraison }}</p>
                <p class="mt-2 font-semibold">Paiement</p>
                <p>
                    {{ ['flooz' => 'Flooz', 'tmoney' => 'T-Money', 'livraison' => 'À la livraison'][$commande->paiement->mode] }}
                    : {{ ['en_attente' => 'en attente', 'reussi' => 'reçu', 'echoue' => 'échoué'][$commande->paiement->statut] }}
                </p>
            </div>
        </div>

        {{-- Articles --}}
        <table class="w-full text-sm mb-4">
            <thead class="text-left border-b">
                <tr><th class="py-2">Produit</th><th>Prix unitaire</th><th>Qté</th><th class="text-right">Sous-total</th></tr>
            </thead>
            <tbody>
                @foreach ($commande->ligneCommandes as $ligne)
                    <tr class="border-b">
                        <td class="py-2">{{ $ligne->produit->nom }}</td>
                        <td>{{ number_format($ligne->prix_unitaire, 0, ',', ' ') }} FCFA</td>
                        <td>{{ $ligne->quantite }}</td>
                        <td class="text-right">{{ number_format($ligne->sousTotal(), 0, ',', ' ') }} FCFA</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p class="text-right text-lg font-bold mb-6">
            Total : {{ number_format($commande->montant_total, 0, ',', ' ') }} FCFA
        </p>

        {{-- Action : un seul bouton, selon l'étape suivante --}}
        @if ($suivant)
            <form action="{{ route('admin.commandes.avancer', $commande) }}" method="POST"
                  onsubmit="return confirm('Confirmer ce changement de statut ?')">
                @csrf
                @method('PATCH')
                <button class="bg-blue-600 text-white px-5 py-2 rounded">
                    {{ $suivant === 'expediee' ? 'Marquer comme expédiée' : 'Marquer comme livrée' }}
                    @if ($suivant === 'livree' && $commande->paiement->mode === 'livraison')
                        et encaissée
                    @endif
                </button>
            </form>
        @elseif ($commande->statut === 'en_attente')
            <p class="bg-yellow-50 p-3 rounded">En attente du paiement du client.</p>
        @else
            <p class="text-gray-500">Aucune action possible : commande terminée.</p>
        @endif
    </div>

    {{-- Annulation possible tant que la commande n'est pas expédiée --}}
    @if ($commande->peutEtreAnnulee())
        <form action="{{ route('admin.commandes.annuler', $commande) }}" method="POST" class="mt-4"
            onsubmit="return confirm('Annuler cette commande ? Les articles retourneront en stock.')">
            @csrf
            @method('PATCH')
            <button class="text-red-600 underline">Annuler la commande</button>
        </form>
    @endif
@endsection