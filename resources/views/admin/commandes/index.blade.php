@extends('layouts.admin')

@section('contenu')
    <h1 class="text-2xl font-bold mb-4">Commandes</h1>

    @php
        // Onglets : valeur de ?statut => libellé
        $onglets = [
            ''           => 'Toutes',
            'en_attente' => 'En attente',
            'payee'      => 'Payées',
            'expediee'   => 'Expédiées',
            'livree'     => 'Livrées',
            'annulee'    => 'Annulées',
        ];
    @endphp

    {{-- Onglets de filtre avec le nombre de commandes --}}
    <nav class="flex flex-wrap gap-2 mb-4">
        @foreach ($onglets as $valeur => $libelle)
            <a href="{{ route('admin.commandes.index', array_filter(['statut' => $valeur, 'q' => request('q')])) }}"
               class="px-3 py-1 rounded-full text-sm {{ ($statut ?? '') === $valeur ? 'bg-blue-600 text-white' : 'bg-white border' }}">
                {{ $libelle }}
                ({{ $valeur === '' ? $compteurs->sum() : ($compteurs[$valeur] ?? 0) }})
            </a>
        @endforeach
    </nav>

    {{-- Recherche par référence ou nom du client --}}
    <form method="GET" class="flex gap-2 mb-4">
        @if ($statut) <input type="hidden" name="statut" value="{{ $statut }}"> @endif
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Référence ou nom du client"
               class="border rounded p-2 w-72">
        <button class="bg-blue-600 text-white px-4 rounded">Rechercher</button>
    </form>

    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-200 text-left">
                <tr>
                    <th class="p-3">Référence</th>
                    <th class="p-3">Client</th>
                    <th class="p-3">Date</th>
                    <th class="p-3">Total</th>
                    <th class="p-3">Paiement</th>
                    <th class="p-3">Statut</th>
                    <th class="p-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($commandes as $commande)
                    <tr class="border-t">
                        <td class="p-3 font-semibold">{{ $commande->reference }}</td>
                        <td class="p-3">{{ $commande->user->prenom }} {{ $commande->user->nom }}</td>
                        <td class="p-3">{{ $commande->date_commande->format('d/m/Y H:i') }}</td>
                        <td class="p-3">{{ number_format($commande->montant_total, 0, ',', ' ') }} FCFA</td>
                        <td class="p-3">{{ ['flooz' => 'Flooz', 'tmoney' => 'T-Money', 'livraison' => 'Livraison'][$commande->paiement->mode] }}</td>
                        <td class="p-3">
                            <span class="px-2 py-1 rounded text-sm {{ $commande->couleurStatut() }}">{{ $commande->libelleStatut() }}</span>
                        </td>
                        <td class="p-3"><a href="{{ route('admin.commandes.show', $commande) }}" class="text-blue-600">Ouvrir</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-6 text-center text-gray-500">Aucune commande.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $commandes->links() }}</div>
@endsection