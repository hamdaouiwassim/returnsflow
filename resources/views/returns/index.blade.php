@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Gestion des Retours</h1>
            <p class="mt-2 text-lg text-gray-600">Gérez et suivez tous vos retours clients</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('returns.create') }}" class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-3 text-sm font-semibold text-white shadow-lg transition-all duration-200 hover:from-blue-700 hover:to-blue-800 hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                <svg class="mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14"/>
                    <path d="M12 5v14"/>
                </svg>
                Nouveau retour
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-900">Filtres de recherche</h3>
            <p class="text-sm text-gray-600">Affinez votre recherche selon vos critères</p>
        </div>
        <form method="GET" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-6">
            <div class="space-y-2">
                <label for="product" class="text-sm font-medium text-gray-700">Référence produit</label>
                <input type="text" name="product" id="product" value="{{ request('product') }}" placeholder="Rechercher..." class="flex h-10 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder:text-gray-500 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>
            
            <div class="space-y-2">
                <label for="status" class="text-sm font-medium text-gray-700">Statut</label>
                <select name="status" id="status" class="flex h-10 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                    <option value="">Tous statuts</option>
                    @foreach($statuses as $s)
                        <option value="{{ $s }}" @selected(request('status')===$s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="space-y-2">
                <label for="advancement_status" class="text-sm font-medium text-gray-700">Avancement</label>
                <select name="advancement_status" id="advancement_status" class="flex h-10 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                    <option value="">Tous avancements</option>
                    @foreach($advancementStatuses as $as)
                        <option value="{{ $as }}" @selected(request('advancement_status')===$as)>{{ $as }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="space-y-2">
                <label for="from" class="text-sm font-medium text-gray-700">Date début</label>
                <input type="date" name="from" id="from" value="{{ request('from') }}" class="flex h-10 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>
            
            <div class="space-y-2">
                <label for="to" class="text-sm font-medium text-gray-700">Date fin</label>
                <input type="date" name="to" id="to" value="{{ request('to') }}" class="flex h-10 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>
            
            <div class="flex items-end">
                <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                    <svg class="mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="m21 21-4.35-4.35"/>
                    </svg>
                    Filtrer
                </button>
            </div>
        </form>
    </div>

    <!-- Results Summary -->
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <div class="inline-flex items-center rounded-full bg-blue-50 px-4 py-2 text-sm font-medium text-blue-700 ring-1 ring-blue-200">
                {{ $returns->total() }} retour(s) trouvé(s)
            </div>
            @if(request()->hasAny(['product', 'status', 'advancement_status', 'from', 'to']))
                <a href="{{ route('returns.index') }}" class="text-sm text-gray-600 hover:text-gray-900 underline transition-colors">
                    Effacer les filtres
                </a>
            @endif
        </div>
    </div>

    <!-- Returns Table -->
    <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-900 uppercase tracking-wider">#</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-900 uppercase tracking-wider">Commande</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-900 uppercase tracking-wider">Client</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-900 uppercase tracking-wider">Produit</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-900 uppercase tracking-wider">Statut</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-900 uppercase tracking-wider">Avancement</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-900 uppercase tracking-wider">Agent SAV</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-900 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-900 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($returns as $r)
                        <tr class="hover:bg-gray-50 transition-colors duration-200">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gray-100 text-sm font-semibold text-gray-900">#{{ $r->id }}</span>
                            </td>
                            
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-sm font-medium text-gray-800">
                                    {{ $r->order_number }}
                                </span>
                            </td>
                            
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($r->client_name)
                                    <div class="flex items-center space-x-3">
                                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100">
                                            <svg class="h-5 w-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                                <circle cx="12" cy="7" r="4"/>
                                            </svg>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-sm font-medium text-gray-900 truncate">{{ $r->client_name }}</p>
                                            @if($r->client_email)
                                                <p class="text-sm text-gray-500 truncate">{{ $r->client_email }}</p>
                                            @endif
                                            @if($r->client_phone)
                                                <p class="text-sm text-gray-500 truncate">{{ $r->client_phone }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center space-x-3">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-100">
                                        <svg class="h-5 w-5 text-gray-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                                            <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/>
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate">{{ $r->product->name }}</p>
                                        <p class="text-sm text-gray-500 truncate">{{ $r->product->reference }}</p>
                                    </div>
                                </div>
                            </td>
                            
                            <td class="px-6 py-4 whitespace-nowrap">
                                @include('components.status-badge', ['status' => $r->status])
                            </td>
                            
                            <td class="px-6 py-4 whitespace-nowrap">
                                @include('components.advancement-badge', ['status' => $r->advancement_status])
                            </td>
                            
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($r->savAgent)
                                    <div class="flex items-center space-x-2">
                                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-indigo-100">
                                            <span class="text-sm font-semibold text-indigo-700">{{ substr($r->savAgent->name, 0, 1) }}</span>
                                        </div>
                                        <span class="text-sm font-medium text-gray-900">{{ $r->savAgent->name }}</span>
                                    </div>
                                @else
                                    <span class="text-sm text-gray-400">Non assigné</span>
                                @endif
                            </td>
                            
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900 font-medium">{{ $r->return_date->format('d/m/Y') }}</div>
                                <div class="text-sm text-gray-500">{{ $r->return_date->diffForHumans() }}</div>
                            </td>
                            
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('returns.show', $r) }}" class="inline-flex items-center justify-center rounded-lg p-2 text-gray-400 transition-all duration-200 hover:bg-gray-100 hover:text-gray-600" title="Voir les détails">
                                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M2 12s3.75-7.5 10.5-7.5S22 12 22 12 18.25 19.5 12 19.5 2 12 2 12"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                    </a>
                                    
                                    <a href="{{ route('returns.edit', $r) }}" class="inline-flex items-center justify-center rounded-lg p-2 text-gray-400 transition-all duration-200 hover:bg-blue-100 hover:text-blue-600" title="Modifier">
                                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>
                                            <path d="m15 5 4 4"/>
                                        </svg>
                                    </a>
                                    
                                    <form action="{{ route('returns.destroy', $r) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce retour ?')">
                                        @csrf @method('DELETE')
                                        <button class="inline-flex items-center justify-center rounded-lg p-2 text-gray-400 transition-all duration-200 hover:bg-red-100 hover:text-red-600" title="Supprimer">
                                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M3 6h18"/>
                                                <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                                                <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-12">
                                <div class="flex flex-col items-center justify-center space-y-4">
                                    <div class="flex h-20 w-20 items-center justify-center rounded-full bg-gray-100">
                                        <svg class="h-10 w-10 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                                            <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/>
                                        </svg>
                                    </div>
                                    <div class="text-center">
                                        <p class="text-lg font-medium text-gray-900">Aucun retour trouvé</p>
                                        <p class="text-sm text-gray-500">Essayez de modifier vos critères de recherche</p>
                                    </div>
                                    <a href="{{ route('returns.create') }}" class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:bg-blue-700">
                                        <svg class="mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M5 12h14"/>
                                            <path d="M12 5v14"/>
                                        </svg>
                                        Créer le premier retour
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($returns->hasPages())
        <div class="flex justify-center">
            <div class="rounded-xl bg-white px-6 py-3 shadow-sm ring-1 ring-gray-200">
                {{ $returns->links() }}
            </div>
        </div>
    @endif
</div>
@endsection