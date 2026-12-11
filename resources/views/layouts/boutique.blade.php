<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Titre propre à chaque page, "Boutique" par défaut --}}
    <title>@yield('titre', 'Boutique')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">
    {{-- En-tête du site --}}
    <header class="bg-white shadow">
        <div class="max-w-6xl mx-auto p-4 flex justify-between items-center">
            <a href="{{ route('catalogue.index') }}" class="text-xl font-bold text-blue-700">Sabino Store</a>
            {{-- Le panier et la connexion arriveront au sprint 2 --}}
        </div>
    </header>

    <main class="max-w-6xl mx-auto p-4 flex-1 w-full">
        @yield('contenu')
    </main>

    <footer class="bg-gray-800 text-gray-300 text-center p-4 text-sm">
        © {{ date('Y') }} Sabino Store – Lomé, Togo
    </footer>
</body>
</html>