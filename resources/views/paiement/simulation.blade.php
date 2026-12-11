@extends('layouts.boutique')

@section('titre', 'Paiement')

@section('contenu')
    @php
        // Nom de l'opérateur affiché selon le mode choisi
        $operateur = $commande->paiement->mode === 'flooz' ? 'Flooz (Moov Africa)' : 'T-Money (Togocom)';
    @endphp

    <div class="max-w-md mx-auto bg-white p-6 rounded shadow">
        {{-- Bandeau pour rappeler que ce n'est pas un vrai paiement --}}
        <p class="bg-yellow-100 text-yellow-800 text-sm p-2 rounded mb-4 text-center">
            MODE SIMULATION : aucun argent réel n'est débité
        </p>

        <h1 class="text-xl font-bold mb-1">Paiement {{ $operateur }}</h1>
        <p class="text-gray-600 mb-4">Commande {{ $commande->reference }}</p>

        <p class="text-3xl font-bold text-blue-700 mb-6">
            {{ number_format($commande->montant_total, 0, ',', ' ') }} FCFA
        </p>

        {{-- Rappel si un essai précédent a échoué --}}
        @if ($commande->paiement->statut === 'echoue')
            <p class="bg-red-100 text-red-800 p-2 rounded mb-4">Le paiement précédent a échoué. Vous pouvez réessayer.</p>
        @endif

        <form action="{{ route('paiement.traiter', $commande) }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block font-semibold mb-1">Numéro {{ $commande->paiement->mode === 'flooz' ? 'Flooz' : 'T-Money' }}</label>
                <input type="tel" name="telephone" value="{{ old('telephone', auth()->user()->telephone) }}"
                       placeholder="90 00 00 00" class="w-full border rounded p-2">
                @error('telephone') <p class="text-red-600 text-sm">Entrez un numéro de 8 chiffres.</p> @enderror
            </div>

            {{-- Deux boutons : la valeur du bouton cliqué est envoyée dans "resultat" --}}
            <p class="text-sm text-gray-500">Simulez la réponse de l'opérateur :</p>
            <div class="grid grid-cols-2 gap-3">
                <button name="resultat" value="succes" class="bg-green-600 text-white py-2 rounded">
                    Valider le paiement
                </button>
                <button name="resultat" value="echec" class="bg-red-600 text-white py-2 rounded">
                    Simuler un échec
                </button>
            </div>
        </form>
    </div>
@endsection