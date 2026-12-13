@extends('layouts.admin')

@section('contenu')
    <h1 class="text-2xl font-bold mb-4">Tableau de bord</h1>

    {{-- Cartes de chiffres clés --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded shadow">
            <p class="text-sm text-gray-500">Ventes aujourd'hui</p>
            <p class="text-xl font-bold text-blue-700">{{ number_format($ventesAujourdhui, 0, ',', ' ') }} FCFA</p>
        </div>
        <div class="bg-white p-4 rounded shadow">
            <p class="text-sm text-gray-500">Ventes du mois</p>
            <p class="text-xl font-bold text-blue-700">{{ number_format($ventesMois, 0, ',', ' ') }} FCFA</p>
        </div>
        <div class="bg-white p-4 rounded shadow">
            <p class="text-sm text-gray-500">Commandes aujourd'hui</p>
            <p class="text-xl font-bold">{{ $commandesAujourdhui }}</p>
        </div>
        <div class="bg-white p-4 rounded shadow">
            <p class="text-sm text-gray-500">Clients inscrits</p>
            <p class="text-xl font-bold">{{ $nbClients }}</p>
        </div>
    </div>

    {{-- Alertes : actions à faire --}}
    <div class="grid md:grid-cols-2 gap-4 mb-6">
        <a href="{{ route('admin.commandes.index', ['statut' => 'payee']) }}"
           class="p-4 rounded shadow {{ $aTraiter > 0 ? 'bg-yellow-100' : 'bg-white' }}">
            <p class="text-sm text-gray-600">Commandes à expédier</p>
            <p class="text-2xl font-bold">{{ $aTraiter }}</p>
        </a>
        <a href="{{ route('admin.produits.index') }}"
           class="p-4 rounded shadow {{ $ruptures > 0 ? 'bg-red-100' : 'bg-white' }}">
            <p class="text-sm text-gray-600">Produits en rupture de stock</p>
            <p class="text-2xl font-bold">{{ $ruptures }}</p>
        </a>
    </div>

    {{-- Graphique des 7 derniers jours : des barres en CSS, sans bibliothèque --}}
    <div class="bg-white p-4 rounded shadow mb-6">
        <h2 class="font-bold mb-4">Ventes des 7 derniers jours</h2>
        <div class="flex items-end gap-3 h-48">
            @foreach ($graphique as $jour)
                <div class="flex-1 flex flex-col items-center justify-end h-full">
                    {{-- Hauteur proportionnelle au maximum de la période (2 % minimum pour voir la barre) --}}
                    <div class="w-full bg-blue-500 rounded-t"
                         @style(['height: ' . max($jour['total'] / $maximum * 100, 2) . '%'])
                         title="{{ number_format($jour['total'], 0, ',', ' ') }} FCFA"></div>
                    <span class="text-xs text-gray-500 mt-1">{{ $jour['label'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="grid md:grid-cols-2 gap-4">
        {{-- Produits les plus vendus --}}
        <div class="bg-white p-4 rounded shadow">
            <h2 class="font-bold mb-3">Produits les plus vendus</h2>
            @forelse ($topProduits as $ligne)
                <div class="flex justify-between border-b py-2 text-sm">
                    <span>{{ $ligne->produit->nom }}</span>
                    <span class="font-semibold">{{ $ligne->vendus }} vendu(s)</span>
                </div>
            @empty
                <p class="text-gray-500 text-sm">Aucune vente pour le moment.</p>
            @endforelse
        </div>

        {{-- Stock bas --}}
        <div class="bg-white p-4 rounded shadow">
            <h2 class="font-bold mb-3">Stock bas (5 ou moins)</h2>
            @forelse ($stockBas as $produit)
                <div class="flex justify-between border-b py-2 text-sm">
                    <a href="{{ route('admin.produits.edit', $produit) }}" class="text-blue-600">{{ $produit->nom }}</a>
                    <span class="font-semibold text-orange-500">{{ $produit->stock }} restant(s)</span>
                </div>
            @empty
                <p class="text-gray-500 text-sm">Tous les stocks sont corrects.</p>
            @endforelse
        </div>
    </div>

    {{-- Dernières commandes --}}
    <div class="bg-white p-4 rounded shadow mt-4">
        <h2 class="font-bold mb-3">Dernières commandes</h2>
        @forelse ($dernieresCommandes as $commande)
            <div class="flex flex-wrap justify-between items-center border-b py-2 text-sm gap-2">
                <a href="{{ route('admin.commandes.show', $commande) }}" class="text-blue-600 font-semibold">
                    {{ $commande->reference }}
                </a>
                <span>{{ $commande->user->prenom }} {{ $commande->user->nom }}</span>
                <span>{{ number_format($commande->montant_total, 0, ',', ' ') }} FCFA</span>
                <span class="px-2 py-1 rounded {{ $commande->couleurStatut() }}">{{ $commande->libelleStatut() }}</span>
            </div>
        @empty
            <p class="text-gray-500 text-sm">Aucune commande.</p>
        @endforelse
    </div>
@endsection