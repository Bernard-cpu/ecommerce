@extends('layouts.boutique')

@section('titre', 'Créer un compte')

@section('contenu')
    <div class="max-w-md mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">Créer un compte</h1>

        <form action="{{ route('inscription') }}" method="POST" class="space-y-4">
            @csrf

            {{-- Nom et prénom côte à côte --}}
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold mb-1">Nom</label>
                    <input type="text" name="nom" value="{{ old('nom') }}" class="w-full border rounded p-2">
                    @error('nom') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block font-semibold mb-1">Prénom</label>
                    <input type="text" name="prenom" value="{{ old('prenom') }}" class="w-full border rounded p-2">
                    @error('prenom') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block font-semibold mb-1">E-mail</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded p-2">
                @error('email') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-semibold mb-1">Téléphone (facultatif)</label>
                <input type="tel" name="telephone" value="{{ old('telephone') }}" placeholder="90 00 00 00"
                       class="w-full border rounded p-2">
                @error('telephone') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            {{-- Pas de old() pour les mots de passe : on ne les renvoie jamais --}}
            <div>
                <label class="block font-semibold mb-1">Mot de passe</label>
                <input type="password" name="password" class="w-full border rounded p-2">
                @error('password') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-semibold mb-1">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" class="w-full border rounded p-2">
            </div>

            <button class="w-full bg-blue-600 text-white py-2 rounded">S'inscrire</button>
        </form>

        <p class="text-center text-sm mt-4">
            Déjà inscrit ? <a href="{{ route('login') }}" class="text-blue-600">Se connecter</a>
        </p>
    </div>
@endsection