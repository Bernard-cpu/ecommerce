@extends('layouts.boutique')

@section('titre', 'Catalogue')

@section('contenu')
    {{-- Menu des catégories --}}
    <nav class="flex flex-wrap gap-2 mb-6">
        <a href="{{ route('catalogue.index') }}"
           class="px-4 py-2 rounded-full {{ !$categorieActive ? 'bg-blue-600 text-white' : 'bg-white border' }}">
            Tout
        </a>
        @foreach ($categories as $categorie)
            <a href="{{ route('catalogue.index', ['categorie' => $categorie->id]) }}"
               class="px-4 py-2 rounded-full {{ $categorieActive == $categorie->id ? 'bg-blue-600 text-white' : 'bg-white border' }}">
                {{ $categorie->nom }}
            </a>
        @endforeach
    </nav>

    {{-- Formulaire de recherche : GET pour que les filtres apparaissent dans l'URL --}}
    <form action="{{ route('catalogue.index') }}" method="GET"
        class="bg-white p-4 rounded shadow mb-4 grid grid-cols-2 md:grid-cols-5 gap-3">

        {{-- Garde la catégorie choisie pendant la recherche --}}
        @if ($categorieActive)
            <input type="hidden" name="categorie" value="{{ $categorieActive }}">
        @endif

        <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher un produit..."
            class="col-span-2 border rounded p-2">

        <input type="number" name="prix_min" value="{{ request('prix_min') }}" min="0" placeholder="Prix min"
            class="border rounded p-2">

        <input type="number" name="prix_max" value="{{ request('prix_max') }}" min="0" placeholder="Prix max"
            class="border rounded p-2">

        <div class="col-span-2 md:col-span-1 flex gap-2">
            <button class="flex-1 bg-blue-600 text-white rounded p-2">Filtrer</button>
            {{-- Efface tous les filtres --}}
            <a href="{{ route('catalogue.index') }}" class="flex-1 border rounded p-2 text-center">Effacer</a>
        </div>
    </form>

    {{-- Grille des produits : 2 colonnes sur mobile, 4 sur ordinateur --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @forelse ($produits as $produit)
            <a href="{{ route('catalogue.show', $produit) }}" class="bg-white rounded shadow hover:shadow-lg transition">
                {{-- Image, ou une zone grise si le produit n'en a pas --}}
                @if ($produit->image)
                    <img src="{{ asset('storage/' . $produit->image) }}" alt="{{ $produit->nom }}"
                         class="w-full h-40 object-cover rounded-t">
                @else
                    <div class="w-full h-40 bg-gray-200 rounded-t"></div>
                @endif

                <div class="p-3">
                    <p class="text-xs text-gray-500">{{ $produit->categorie->nom }}</p>
                    <h2 class="font-semibold">{{ $produit->nom }}</h2>
                    {{-- Note moyenne, affichée seulement si le produit a au moins un avis --}}
                    @if ($produit->avis_avg_note)
                        <p class="text-yellow-500 text-sm">★ {{ number_format($produit->avis_avg_note, 1, ',', '') }}</p>
                    @endif
                    <p class="text-blue-700 font-bold">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</p>
                    {{-- Indique la rupture de stock --}}
                    @unless ($produit->estDisponible())
                        <p class="text-red-600 text-sm">Rupture de stock</p>
                    @endunless
                </div>
            </a>
        @empty
            <p class="col-span-full text-center text-gray-500">Aucun produit ne correspond à votre recherche.</p>
        @endforelse
    </div>

    <div class="mt-6">{{ $produits->links() }}</div>
@endsection