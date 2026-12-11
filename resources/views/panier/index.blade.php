@extends('layouts.boutique')

@section('titre', 'Mon panier')

@section('contenu')
    <h1 class="text-2xl font-bold mb-4">Mon panier</h1>

    @if ($articles->isEmpty())
        {{-- Panier vide --}}
        <div class="bg-white p-6 rounded shadow text-center">
            <p class="mb-4">Votre panier est vide.</p>
            <a href="{{ route('catalogue.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded">
                Voir les produits
            </a>
        </div>
    @else
        <div class="bg-white rounded shadow divide-y">
            @foreach ($articles as $article)
                @php $produit = $article['produit']; @endphp

                <div class="p-4 flex flex-wrap items-center gap-4">
                    {{-- Image et nom --}}
                    @if ($produit->image)
                        <img src="{{ asset('storage/' . $produit->image) }}" class="w-16 h-16 object-cover rounded">
                    @endif
                    <div class="flex-1 min-w-[150px]">
                        <a href="{{ route('catalogue.show', $produit) }}" class="font-semibold">{{ $produit->nom }}</a>
                        <p class="text-sm text-gray-500">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA l'unité</p>
                    </div>

                    {{-- Modifier la quantité (méthode PATCH simulée) --}}
                    <form action="{{ route('panier.modifier', $produit) }}" method="POST" class="flex gap-2">
                        @csrf
                        @method('PATCH')
                        <input type="number" name="quantite" value="{{ $article['quantite'] }}"
                               min="1" max="{{ $produit->stock }}" class="w-20 border rounded p-1">
                        <button class="text-blue-600 text-sm">Mettre à jour</button>
                    </form>

                    {{-- Sous-total de la ligne --}}
                    <p class="w-32 text-right font-bold">
                        {{ number_format($article['sousTotal'], 0, ',', ' ') }} FCFA
                    </p>

                    {{-- Retirer la ligne --}}
                    <form action="{{ route('panier.retirer', $produit) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 text-sm">Retirer</button>
                    </form>
                </div>
            @endforeach
        </div>

        {{-- Total et suite --}}
        <div class="bg-white rounded shadow p-4 mt-4 flex justify-between items-center">
            <p class="text-xl">Total : <span class="font-bold text-blue-700">{{ number_format($total, 0, ',', ' ') }} FCFA</span></p>
            {{-- Bouton désactivé : la commande arrive au sprint 3 (US10) --}}
            <button class="bg-gray-400 text-white px-6 py-3 rounded cursor-not-allowed" disabled>
                Valider la commande
            </button>
        </div>
    @endif
@endsection