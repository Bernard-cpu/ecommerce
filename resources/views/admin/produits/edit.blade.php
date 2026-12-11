@extends('layouts.admin')

@section('contenu')
    <h1 class="text-2xl font-bold mb-4">Modifier : {{ $produit->nom }}</h1>

    <form action="{{ route('admin.produits.update', $produit) }}" method="POST" enctype="multipart/form-data"
          class="bg-white p-6 rounded shadow">
        @csrf
        @method('PUT')
        @include('admin.produits._form')
    </form>
@endsection