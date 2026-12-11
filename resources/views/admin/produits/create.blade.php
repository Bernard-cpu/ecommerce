@extends('layouts.admin')

@section('contenu')
    <h1 class="text-2xl font-bold mb-4">Nouveau produit</h1>

    {{-- enctype obligatoire pour envoyer un fichier --}}
    <form action="{{ route('admin.produits.store') }}" method="POST" enctype="multipart/form-data"
          class="bg-white p-6 rounded shadow">
        @csrf
        @include('admin.produits._form', ['produit' => null])
    </form>
@endsection