@extends('layouts.admin')

@section('contenu')
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Produits</h1>
        <a href="{{ route('admin.produits.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded">+ Ajouter</a>
    </div>

    <table class="w-full bg-white rounded shadow">
        <thead class="bg-gray-200 text-left">
            <tr>
                <th class="p-3">Image</th>
                <th class="p-3">Nom</th>
                <th class="p-3">Catégorie</th>
                <th class="p-3">Prix</th>
                <th class="p-3">Stock</th>
                <th class="p-3">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produits as $produit)
                <tr class="border-t">
                    <td class="p-3">
                        {{-- asset('storage/...') pointe vers le lien créé par storage:link --}}
                        @if ($produit->image)
                            <img src="{{ asset('storage/' . $produit->image) }}" class="w-14 h-14 object-cover rounded">
                        @endif
                    </td>
                    <td class="p-3">{{ $produit->nom }}</td>
                    <td class="p-3">{{ $produit->categorie->nom }}</td>
                    {{-- Prix formaté : 15 000 FCFA --}}
                    <td class="p-3">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</td>
                    {{-- Rouge si épuisé, orange si 5 ou moins --}}
                    <td class="p-3 font-bold {{ $produit->stock == 0 ? 'text-red-600' : ($produit->stock <= 5 ? 'text-orange-500' : '') }}">
                        {{ $produit->stock }}
                    </td>
                    <td class="p-3 flex gap-3">
                        <a href="{{ route('admin.produits.edit', $produit) }}" class="text-blue-600">Modifier</a>
                        <form action="{{ route('admin.produits.destroy', $produit) }}" method="POST"
                              onsubmit="return confirm('Supprimer ce produit ?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-3 text-center">Aucun produit.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- Liens de pagination (page 1, 2, 3...) --}}
    <div class="mt-4">{{ $produits->links() }}</div>
@endsection