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
                    <p class="text-blue-700 font-bold">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</p>
                    {{-- Indique la rupture de stock --}}
                    @unless ($produit->estDisponible())
                        <p class="text-red-600 text-sm">Rupture de stock</p>
                    @endunless
                </div>
            </a>
        @empty
            <p class="col-span-full text-center text-gray-500">Aucun produit pour le moment.</p>
        @endforelse
    </div>

    <div class="mt-6">{{ $produits->links() }}</div>
@endsection