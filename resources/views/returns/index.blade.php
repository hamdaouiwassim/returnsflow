@extends('layouts.app')

@section('content')
<div class="flex-1 space-y-4 p-4 pt-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between space-y-2">
        <h2 class="text-3xl font-bold tracking-tight">Gestion des Retours</h2>
        <div class="flex items-center space-x-2">
            <a href="{{ route('returns.create') }}" class="inline-flex items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground shadow transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50">
                <svg class="mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14"/>
                    <path d="M12 5v14"/>
                </svg>
                Nouveau retour
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="rounded-xl border bg-card text-card-foreground shadow">
        <div class="p-6">
            <h3 class="text-lg font-semibold mb-4">Filtres de recherche</h3>
            <form method="GET" class="grid gap-4 md:grid-cols-2 lg:grid-cols-6">
                <div class="space-y-2">
                    <label for="product" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Référence produit</label>
                    <input type="text" name="product" id="product" value="{{ request('product') }}" placeholder="Rechercher..." class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
                </div>
                
                <div class="space-y-2">
                    <label for="status" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Statut</label>
                    <select name="status" id="status" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
                        <option value="">Tous statuts</option>
                        @foreach($statuses as $s)
                            <option value="{{ $s }}" @selected(request('status')===$s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="space-y-2">
                    <label for="advancement_status" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Avancement</label>
                    <select name="advancement_status" id="advancement_status" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
                        <option value="">Tous avancements</option>
                        @foreach($advancementStatuses as $as)
                            <option value="{{ $as }}" @selected(request('advancement_status')===$as)>{{ $as }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="space-y-2">
                    <label for="from" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Date début</label>
                    <input type="date" name="from" id="from" value="{{ request('from') }}" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
                </div>
                
                <div class="space-y-2">
                    <label for="to" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Date fin</label>
                    <input type="date" name="to" id="to" value="{{ request('to') }}" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
                </div>
                
                <div class="flex items-end">
                    <button type="submit" class="inline-flex items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground shadow transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50">
                        <svg class="mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>
                        Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Results Summary -->
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-2">
            <div class="inline-flex items-center rounded-md border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2">
                {{ $returns->total() }} retour(s) trouvé(s)
            </div>
            @if(request()->hasAny(['product', 'status', 'advancement_status', 'from', 'to']))
                <a href="{{ route('returns.index') }}" class="text-sm text-muted-foreground hover:text-foreground underline">
                    Effacer les filtres
                </a>
            @endif
        </div>
    </div>

    <!-- Returns Table -->
    <div class="rounded-xl border bg-card text-card-foreground shadow">
        <div class="relative w-full overflow-auto">
            <table class="w-full caption-bottom text-sm">
                <thead class="[&_tr]:border-b">
                    <tr class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted">
                        <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground [&:has([role=checkbox])]:pr-0">#</th>
                        <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground [&:has([role=checkbox])]:pr-0">Commande</th>
                        <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground [&:has([role=checkbox])]:pr-0">Client</th>
                        <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground [&:has([role=checkbox])]:pr-0">Produit</th>
                        <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground [&:has([role=checkbox])]:pr-0">Statut</th>
                        <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground [&:has([role=checkbox])]:pr-0">Avancement</th>
                        <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground [&:has([role=checkbox])]:pr-0">Agent SAV</th>
                        <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground [&:has([role=checkbox])]:pr-0">Date</th>
                        <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground [&:has([role=checkbox])]:pr-0">Actions</th>
                    </tr>
                </thead>
                <tbody class="[&_tr:last-child]:border-0">
                    @forelse ($returns as $r)
                        <tr class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted">
                            <td class="p-4 align-middle [&:has([role=checkbox])]:pr-0">
                                <span class="font-medium">#{{ $r->id }}</span>
                            </td>
                            
                            <td class="p-4 align-middle [&:has([role=checkbox])]:pr-0">
                                <span class="inline-flex items-center rounded-md border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2">
                                    {{ $r->order_number }}
                                </span>
                            </td>
                            
                            <td class="p-4 align-middle [&:has([role=checkbox])]:pr-0">
                                @if($r->client_name)
                                    <div class="flex items-center space-x-3">
                                        <div class="h-8 w-8 rounded-full bg-muted flex items-center justify-center">
                                            <svg class="h-4 w-4 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                                <circle cx="12" cy="7" r="4"/>
                                            </svg>
                                        </div>
                                        <div class="space-y-1">
                                            <p class="text-sm font-medium leading-none">{{ $r->client_name }}</p>
                                            @if($r->client_email)
                                                <p class="text-xs text-muted-foreground">{{ $r->client_email }}</p>
                                            @endif
                                            @if($r->client_phone)
                                                <p class="text-xs text-muted-foreground">{{ $r->client_phone }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <span class="text-muted-foreground">-</span>
                                @endif
                            </td>
                            
                            <td class="p-4 align-middle [&:has([role=checkbox])]:pr-0">
                                <div class="flex items-center space-x-3">
                                    <div class="h-8 w-8 rounded-full bg-muted flex items-center justify-center">
                                        <svg class="h-4 w-4 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                                            <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/>
                                        </svg>
                                    </div>
                                    <div class="space-y-1">
                                        <p class="text-sm font-medium leading-none">{{ $r->product->name }}</p>
                                        <p class="text-xs text-muted-foreground">{{ $r->product->reference }}</p>
                                    </div>
                                </div>
                            </td>
                            
                            <td class="p-4 align-middle [&:has([role=checkbox])]:pr-0">
                                @include('components.status-badge', ['status' => $r->status])
                            </td>
                            
                            <td class="p-4 align-middle [&:has([role=checkbox])]:pr-0">
                                @include('components.advancement-badge', ['status' => $r->advancement_status])
                            </td>
                            
                            <td class="p-4 align-middle [&:has([role=checkbox])]:pr-0">
                                @if($r->savAgent)
                                    <div class="flex items-center space-x-2">
                                        <div class="h-6 w-6 rounded-full bg-muted flex items-center justify-center">
                                            <span class="text-xs font-medium">{{ substr($r->savAgent->name, 0, 1) }}</span>
                                        </div>
                                        <span class="text-sm font-medium">{{ $r->savAgent->name }}</span>
                                    </div>
                                @else
                                    <span class="text-muted-foreground text-sm">Non assigné</span>
                                @endif
                            </td>
                            
                            <td class="p-4 align-middle [&:has([role=checkbox])]:pr-0">
                                <div class="space-y-1">
                                    <p class="text-sm font-medium">{{ $r->return_date->format('d/m/Y') }}</p>
                                    <p class="text-xs text-muted-foreground">{{ $r->return_date->diffForHumans() }}</p>
                                </div>
                            </td>
                            
                            <td class="p-4 align-middle [&:has([role=checkbox])]:pr-0">
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('returns.show', $r) }}" class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 hover:bg-accent hover:text-accent-foreground h-8 w-8" title="Voir les détails">
                                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M2 12s3.75-7.5 10.5-7.5S22 12 22 12 18.25 19.5 12 19.5 2 12 2 12"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                    </a>
                                    
                                    <a href="{{ route('returns.edit', $r) }}" class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 hover:bg-accent hover:text-accent-foreground h-8 w-8" title="Modifier">
                                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>
                                            <path d="m15 5 4 4"/>
                                        </svg>
                                    </a>
                                    
                                    <form action="{{ route('returns.destroy', $r) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce retour ?')">
                                        @csrf @method('DELETE')
                                        <button class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 hover:bg-accent hover:text-accent-foreground h-8 w-8" title="Supprimer">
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
                            <td colspan="9" class="p-8 text-center">
                                <div class="flex flex-col items-center space-y-2">
                                    <svg class="h-16 w-16 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                                        <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/>
                                    </svg>
                                    <p class="text-lg font-medium">Aucun retour trouvé</p>
                                    <p class="text-sm text-muted-foreground">Essayez de modifier vos critères de recherche</p>
                                    <a href="{{ route('returns.create') }}" class="inline-flex items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground shadow transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50">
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
            <div class="rounded-xl border bg-card text-card-foreground shadow">
                {{ $returns->links() }}
            </div>
        </div>
    @endif
</div>
@endsection