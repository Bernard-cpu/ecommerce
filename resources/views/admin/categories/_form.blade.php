{{-- $categorie n'existe qu'en modification : on utilise ?-> pour éviter une erreur à l'ajout --}}
<div class="mb-4">
    <label class="block font-semibold mb-1">Nom</label>
    <input type="text" name="nom" value="{{ old('nom', $categorie?->nom) }}"
           class="w-full border rounded p-2">
    @error('nom') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block font-semibold mb-1">Description</label>
    <textarea name="description" rows="3"
              class="w-full border rounded p-2">{{ old('description', $categorie?->description) }}</textarea>
    @error('description') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<button class="bg-blue-600 text-white px-4 py-2 rounded">Enregistrer</button>
<a href="{{ route('admin.categories.index') }}" class="ml-3 text-gray-600">Annuler</a>