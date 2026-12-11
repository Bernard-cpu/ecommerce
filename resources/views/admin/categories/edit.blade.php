@extends('layouts.admin')

@section('contenu')
    <h1 class="text-2xl font-bold mb-4">Modifier : {{ $categorie->nom }}</h1>

    <form action="{{ route('admin.categories.update', $categorie) }}" method="POST" class="bg-white p-6 rounded shadow">
        @csrf
        @method('PUT') {{-- Les formulaires HTML ne connaissent pas PUT : Laravel le simule --}}
        @include('admin.categories._form')
    </form>
@endsection