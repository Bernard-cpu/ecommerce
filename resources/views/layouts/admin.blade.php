<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration</title>
    {{-- Tailwind via CDN pour aller vite pendant le développement --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    {{-- Barre de navigation de l'admin --}}
    <nav class="bg-gray-800 text-white p-4 flex gap-6">
        <span class="font-bold">Admin</span>
        <a href="{{ route('admin.tableau') }}">Tableau de bord</a>
        <a href="{{ route('admin.categories.index') }}">Catégories</a>
        <a href="{{ route('admin.produits.index') }}">Produits</a>
        <a href="{{ route('admin.commandes.index') }}">Commandes</a>
    </nav>

    <main class="max-w-5xl mx-auto p-6">
        {{-- Messages de succès ou d'erreur envoyés par le contrôleur --}}
        @if (session('succes'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('succes') }}</div>
        @endif
        @if (session('erreur'))
            <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ session('erreur') }}</div>
        @endif

        {{-- Contenu propre à chaque page --}}
        @yield('contenu')
    </main>
</body>
</html>