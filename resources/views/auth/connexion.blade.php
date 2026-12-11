@extends('layouts.boutique')

@section('titre', 'Connexion')

@section('contenu')
    <div class="max-w-md mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">Connexion</h1>

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block font-semibold mb-1">E-mail</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded p-2">
                @error('email') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-semibold mb-1">Mot de passe</label>
                <input type="password" name="password" class="w-full border rounded p-2">
            </div>

            <label class="flex items-center gap-2">
                <input type="checkbox" name="souvenir"> Se souvenir de moi
            </label>

            <button class="w-full bg-blue-600 text-white py-2 rounded">Se connecter</button>
        </form>

        <p class="text-center text-sm mt-4">
            Pas de compte ? <a href="{{ route('inscription') }}" class="text-blue-600">Créer un compte</a>
        </p>
    </div>
@endsection