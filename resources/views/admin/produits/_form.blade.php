{{-- Champs communs à l'ajout et à la modification --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block font-semibold mb-1">Nom</label>
        <input type="text" name="nom" value="{{ old('nom', $produit?->nom) }}" class="w-full border rounded p-2">
        @error('nom') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block font-semibold mb-1">Catégorie</label>
        <select name="categorie_id" class="w-full border rounded p-2">
            <option value="">-- Choisir --</option>
            @foreach ($categories as $categorie)
                {{-- @selected coche la catégorie actuelle ou celle choisie avant une erreur --}}
                <option value="{{ $categorie->id }}"
                    @selected(old('categorie_id', $produit?->categorie_id) == $categorie->id)>
                    {{ $categorie->nom }}
                </option>
            @endforeach
        </select>
        @error('categorie_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block font-semibold mb-1">Prix (FCFA)</label>
        <input type="number" name="prix" min="0" step="1" value="{{ old('prix', $produit?->prix) }}"
               class="w-full border rounded p-2">
        @error('prix') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block font-semibold mb-1">Stock</label>
        <input type="number" name="stock" min="0" value="{{ old('stock', $produit?->stock ?? 0) }}"
               class="w-full border rounded p-2">
        @error('stock') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-4">
    <label class="block font-semibold mb-1">Description</label>
    <textarea name="description" rows="4" class="w-full border rounded p-2">{{ old('description', $produit?->description) }}</textarea>
    @error('description') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mt-4">
    <label class="block font-semibold mb-1">Image</label>
    {{-- En modification, on montre l'image actuelle --}}
    @if ($produit?->image)
        <img src="{{ asset('storage/' . $produit->image) }}" class="w-24 h-24 object-cover rounded mb-2">
    @endif
    <input type="file" name="image" accept="image/*">
    @error('image') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mt-6">
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Enregistrer</button>
    <a href="{{ route('admin.produits.index') }}" class="ml-3 text-gray-600">Annuler</a>
</div>