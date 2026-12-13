@extends('layouts.boutique')

@section('titre', 'Mes commandes')

@section('contenu')
    <h1 class="text-2xl font-bold mb-4">Mes commandes</h1>

    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-200 text-left">
                <tr>
                    <th class="p-3">Référence</th>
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
                        {{-- d/m/Y à H:i : format jour/mois/année --}}
                        <td class="p-3">{{ $commande->date_commande->format('d/m/Y H:i') }}</td>
                        <td class="p-3">{{ number_format($commande->montant_total, 0, ',', ' ') }} FCFA</td>
                        <td class="p-3">
                            {{-- Mode de paiement en toutes lettres --}}
                            {{ ['flooz' => 'Flooz', 'tmoney' => 'T-Money', 'livraison' => 'À la livraison'][$commande->paiement->mode] }}
                        </td>
                        <td class="p-3">
                            <span class="px-2 py-1 rounded text-sm {{ $commande->couleurStatut() }}">
                                {{ $commande->libelleStatut() }}
                            </span>
                        </td>
                        <td class="p-3">
                            <a href="{{ route('commande.show', $commande) }}" class="text-blue-600">Détails</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-6 text-center text-gray-500">
                            Vous n'avez pas encore passé de commande.
                            <a href="{{ route('catalogue.index') }}" class="text-blue-600">Voir les produits</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $commandes->links() }}</div>
@endsection