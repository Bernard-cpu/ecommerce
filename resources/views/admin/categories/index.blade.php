@extends('layouts.admin')

@section('contenu')
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Catégories</h1>
        <a href="{{ route('admin.categories.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded">+ Ajouter</a>
    </div>

    <table class="w-full bg-white rounded shadow">
        <thead class="bg-gray-200 text-left">
            <tr>
                <th class="p-3">Nom</th>
                <th class="p-3">Produits</th>
                <th class="p-3">Actions</th>
            </tr>
        </thead>
        <tbody>
            {{-- @forelse gère aussi le cas d'une liste vide --}}
            @forelse ($categories as $categorie)
                <tr class="border-t">
                    <td class="p-3">{{ $categorie->nom }}</td>
                    <td class="p-3">{{ $categorie->produits_count }}</td>
                    <td class="p-3 flex gap-3">
                        <a href="{{ route('admin.categories.edit', $categorie) }}" class="text-blue-600">Modifier</a>

                        {{-- Suppression : formulaire DELETE avec confirmation --}}
                        <form action="{{ route('admin.categories.destroy', $categorie) }}" method="POST"
                              onsubmit="return confirm('Supprimer cette catégorie ?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="p-3 text-center">Aucune catégorie.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection