<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Titre propre à chaque page, "Boutique" par défaut --}}
    <title>@yield('titre', 'Boutique')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">
    {{-- En-tête du site --}}
    <header class="bg-white shadow">
        <div class="max-w-6xl mx-auto p-4 flex justify-between items-center">
            <a href="{{ route('catalogue.index') }}" class="text-xl font-bold text-blue-700">Sabino Store</a>
            <div class="flex items-center gap-4">
                {{-- Lien du panier avec le nombre d'articles --}}
                @php $nbArticles = app(\App\Services\Panier::class)->nombreArticles(); @endphp
                <a href="{{ route('panier.index') }}" class="relative">
                    🛒 Panier
                    @if ($nbArticles > 0)
                        <span class="absolute -top-2 -right-4 bg-red-600 text-white text-xs rounded-full px-1.5">
                            {{ $nbArticles }}
                        </span>
                    @endif
                </a>
                {{-- @auth : visible seulement si connecté --}}
                @auth
                    <a href="{{ route('commande.index') }}" class="text-blue-600">Mes commandes</a>
                    <span>Bonjour {{ auth()->user()->prenom }}</span>
                    @if (auth()->user()->estAdmin())
                        <a href="{{ route('admin.produits.index') }}" class="text-blue-600">Administration</a>
                    @endif
                    <form action="{{ route('deconnexion') }}" method="POST">
                        @csrf
                        <button class="text-red-600">Déconnexion</button>
                    </form>
                @endauth

                {{-- @guest : visible seulement si NON connecté --}}
                @guest
                    <a href="{{ route('login') }}">Connexion</a>
                    <a href="{{ route('inscription') }}" class="bg-blue-600 text-white px-3 py-1 rounded">Inscription</a>
                @endguest
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto p-4 flex-1 w-full">
        @yield('contenu')
    </main>

    @if (session('succes'))
    <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('succes') }}</div>
    @endif

    @if (session('erreur'))
    <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ session('erreur') }}</div>
    @endif

    <footer class="bg-gray-800 text-gray-300 text-center p-4 text-sm">
        © {{ date('Y') }} Sabino Store – Lomé, Togo
    </footer>
</body>
</html>