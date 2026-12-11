@extends('layouts.boutique')

@section('titre', 'Valider ma commande')

@section('contenu')
    <h1 class="text-2xl font-bold mb-4">Valider ma commande</h1>

    <div class="grid md:grid-cols-3 gap-6">
        {{-- Formulaire : 2 colonnes sur 3 --}}
        <form action="{{ route('commande.store') }}" method="POST" class="md:col-span-2 bg-white p-6 rounded shadow space-y-5">
            @csrf

            {{-- Adresse pré-remplie avec celle du compte, si elle existe --}}
            <div>
                <label class="block font-semibold mb-1">Adresse de livraison</label>
                <textarea name="adresse_livraison" rows="3" class="w-full border rounded p-2"
                          placeholder="Quartier, rue, repère...">{{ old('adresse_livraison', auth()->user()->adresse) }}</textarea>
                @error('adresse_livraison') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            {{-- Choix du mode de paiement --}}
            <div>
                <p class="font-semibold mb-2">Mode de paiement</p>

                {{-- Tableau des modes : valeur => libellé --}}
                @foreach (['flooz' => 'Flooz (Moov Africa)', 'tmoney' => 'T-Money (Togocom)', 'livraison' => 'Paiement à la livraison'] as $valeur => $libelle)
                    <label class="flex items-center gap-3 border rounded p-3 mb-2 cursor-pointer">
                        <input type="radio" name="mode" value="{{ $valeur }}" @checked(old('mode') === $valeur)>
                        {{ $libelle }}
                    </label>
                @endforeach
                @error('mode') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <button class="w-full bg-blue-600 text-white py-3 rounded">Confirmer la commande</button>
        </form>

        {{-- Récapitulatif : 1 colonne sur 3 --}}
        <aside class="bg-white p-6 rounded shadow h-fit">
            <h2 class="font-bold mb-3">Récapitulatif</h2>
            @foreach ($articles as $article)
                <div class="flex justify-between text-sm mb-2">
                    <span>{{ $article['produit']->nom }} × {{ $article['quantite'] }}</span>
                    <span>{{ number_format($article['sousTotal'], 0, ',', ' ') }} FCFA</span>
                </div>
            @endforeach
            <hr class="my-3">
            <div class="flex justify-between font-bold">
                <span>Total</span>
                <span class="text-blue-700">{{ number_format($total, 0, ',', ' ') }} FCFA</span>
            </div>
        </aside>
    </div>
@endsection