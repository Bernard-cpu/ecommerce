@extends('layouts.boutique')

{{-- Le nom du produit devient le titre de l'onglet --}}
@section('titre', $produit->nom)

@section('contenu')
    {{-- Fil d'Ariane : Catalogue > Catégorie > Produit --}}
    <p class="text-sm text-gray-500 mb-4">
        <a href="{{ route('catalogue.index') }}" class="hover:underline">Catalogue</a> ›
        <a href="{{ route('catalogue.index', ['categorie' => $produit->categorie_id]) }}" class="hover:underline">
            {{ $produit->categorie->nom }}
        </a> ›
        {{ $produit->nom }}
    </p>

    <div class="grid md:grid-cols-2 gap-8 bg-white p-6 rounded shadow">
        {{-- Colonne image --}}
        @if ($produit->image)
            <img src="{{ asset('storage/' . $produit->image) }}" alt="{{ $produit->nom }}"
                 class="w-full rounded object-cover">
        @else
            <div class="w-full h-80 bg-gray-200 rounded"></div>
        @endif

        {{-- Colonne informations --}}
        <div>
            <h1 class="text-3xl font-bold mb-2">{{ $produit->nom }}</h1>
            <p class="text-2xl text-blue-700 font-bold mb-4">
                {{ number_format($produit->prix, 0, ',', ' ') }} FCFA
            </p>

            {{-- Note moyenne en étoiles, si le produit a des avis --}}
            @if ($produit->avis_count > 0)
                <p class="mb-2 text-yellow-500">
                    {{ str_repeat('★', round($produit->avis_avg_note)) }}{{ str_repeat('☆', 5 - round($produit->avis_avg_note)) }}
                    <span class="text-gray-600 text-sm">
                        {{ number_format($produit->avis_avg_note, 1, ',', '') }}/5 ({{ $produit->avis_count }} avis)
                    </span>
                </p>
            @endif

            {{-- Disponibilité selon le stock --}}
            @if ($produit->estDisponible())
                <p class="text-green-700 mb-4">En stock ({{ $produit->stock }} disponible(s))</p>
            @else
                <p class="text-red-600 mb-4">Rupture de stock</p>
            @endif

            {{-- nl2br garde les retours à la ligne ; e() protège contre le code malveillant --}}
            <p class="text-gray-700 mb-6">{!! nl2br(e($produit->description)) !!}</p>

            {{-- Formulaire d'ajout, seulement si le produit est en stock --}}
            @if ($produit->estDisponible())
                <form action="{{ route('panier.ajouter', $produit) }}" method="POST" class="flex gap-3">
                    @csrf
                    <input type="number" name="quantite" value="1" min="1" max="{{ $produit->stock }}"
                        class="w-20 border rounded p-2">
                    <button class="bg-blue-600 text-white px-6 py-3 rounded">Ajouter au panier</button>
                </form>
            @endif
        </div>
    </div>

    {{-- Produits de la même catégorie --}}
    @if ($similaires->isNotEmpty())
        <h2 class="text-xl font-bold mt-10 mb-4">Dans la même catégorie</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach ($similaires as $similaire)
                <a href="{{ route('catalogue.show', $similaire) }}" class="bg-white rounded shadow p-3">
                    @if ($similaire->image)
                        <img src="{{ asset('storage/' . $similaire->image) }}" class="w-full h-32 object-cover rounded mb-2">
                    @endif
                    <p class="font-semibold">{{ $similaire->nom }}</p>
                    <p class="text-blue-700">{{ number_format($similaire->prix, 0, ',', ' ') }} FCFA</p>
                </a>
            @endforeach
        </div>
    @endif

    <div class="bg-white p-6 rounded shadow mt-6">
        <h2 class="text-xl font-bold mb-4">Avis des clients</h2>

        {{-- Formulaire : seulement pour un client qui a reçu le produit --}}
        @if ($peutNoter)
            <form action="{{ route('avis.store', $produit) }}" method="POST" class="mb-6 bg-gray-50 p-4 rounded">
                @csrf
                <p class="font-semibold mb-2">{{ $monAvis ? 'Modifier mon avis' : 'Donner mon avis' }}</p>

                {{-- Note de 1 à 5 : on coche l'ancienne valeur en cas d'erreur ou de modification --}}
                <div class="flex gap-4 mb-2">
                    @for ($i = 1; $i <= 5; $i++)
                        <label class="flex items-center gap-1">
                            <input type="radio" name="note" value="{{ $i }}"
                                @checked(old('note', $monAvis?->note) == $i)> {{ $i }} ★
                        </label>
                    @endfor
                </div>
                @error('note') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror

                <textarea name="commentaire" rows="3" placeholder="Votre commentaire (facultatif)"
                        class="w-full border rounded p-2 mb-2">{{ old('commentaire', $monAvis?->commentaire) }}</textarea>
                @error('commentaire') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror

                <button class="bg-blue-600 text-white px-4 py-2 rounded">Publier</button>
            </form>
        @elseif (auth()->check())
            <p class="text-sm text-gray-500 mb-4">Vous pourrez donner votre avis une fois ce produit livré.</p>
        @else
            <p class="text-sm text-gray-500 mb-4">
                <a href="{{ route('login') }}" class="text-blue-600">Connectez-vous</a> pour donner votre avis après achat.
            </p>
        @endif

        {{-- Liste des avis --}}
        @forelse ($avis as $unAvis)
            <div class="border-b py-3">
                <p class="text-yellow-500">
                    {{ str_repeat('★', $unAvis->note) }}{{ str_repeat('☆', 5 - $unAvis->note) }}
                    <span class="text-gray-700 text-sm ml-2">{{ $unAvis->user->prenom }}</span>
                    <span class="text-gray-400 text-xs ml-2">{{ $unAvis->date_avis->format('d/m/Y') }}</span>
                </p>
                {{-- e() protège contre le code malveillant, nl2br garde les retours à la ligne --}}
                @if ($unAvis->commentaire)
                    <p class="text-gray-700 mt-1">{!! nl2br(e($unAvis->commentaire)) !!}</p>
                @endif
            </div>
        @empty
            <p class="text-gray-500">Aucun avis pour le moment.</p>
        @endforelse
    </div>
@endsection