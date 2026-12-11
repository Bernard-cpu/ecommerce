@extends('layouts.admin')

@section('contenu')
    <h1 class="text-2xl font-bold mb-4">Nouvelle catégorie</h1>

    <form action="{{ route('admin.categories.store') }}" method="POST" class="bg-white p-6 rounded shadow">
        @csrf {{-- Jeton de sécurité obligatoire --}}
        @include('admin.categories._form', ['categorie' => null])
    </form>
@endsection