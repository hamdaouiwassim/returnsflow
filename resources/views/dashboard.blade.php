@extends('layouts.app')

@section('content')
<div class="flex-1 space-y-4 p-4 pt-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between space-y-2">
        <h2 class="text-3xl font-bold tracking-tight">Dashboard</h2>
        <div class="flex items-center space-x-2">
            <div class="inline-flex items-center rounded-md border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2">
                {{ now()->format('d/m/Y à H:i') }}
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
        <!-- Total Returns -->
        <div class="rounded-xl border bg-card text-card-foreground shadow">
            <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
                <h3 class="tracking-tight text-sm font-medium">Total Retours</h3>
                <svg class="h-4 w-4 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                    <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/>
                </svg>
            </div>
            <div class="p-6 pt-0">
                <div class="text-2xl font-bold">{{ $total }}</div>
                <p class="text-xs text-muted-foreground">
                    +12% par rapport au mois dernier
                </p>
            </div>
        </div>

        <!-- Defective Rate -->
        <div class="rounded-xl border bg-card text-card-foreground shadow">
            <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
                <h3 class="tracking-tight text-sm font-medium">Taux de Défauts</h3>
                <svg class="h-4 w-4 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                    <line x1="12" y1="9" x2="12" y2="13"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
            </div>
            <div class="p-6 pt-0">
                <div class="text-2xl font-bold">{{ $defectiveRate }}%</div>
                <p class="text-xs text-muted-foreground">
                    -3% par rapport au mois dernier
                </p>
            </div>
        </div>

        <!-- Processing Time -->
        <div class="rounded-xl border bg-card text-card-foreground shadow">
            <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
                <h3 class="tracking-tight text-sm font-medium">Temps Moyen</h3>
                <svg class="h-4 w-4 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12,6 12,12 16,14"/>
                </svg>
            </div>
            <div class="p-6 pt-0">
                <div class="text-2xl font-bold">{{ $avgProcessingDays ?? 0 }}j</div>
                <p class="text-xs text-muted-foreground">
                    -2 jours par rapport au mois dernier
                </p>
            </div>
        </div>

        <!-- Resolution Rate -->
        <div class="rounded-xl border bg-card text-card-foreground shadow">
            <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
                <h3 class="tracking-tight text-sm font-medium">Taux de Résolution</h3>
                <svg class="h-4 w-4 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22,4 12,14.01 9,11.01"/>
                </svg>
            </div>
            <div class="p-6 pt-0">
                <div class="text-2xl font-bold">87%</div>
                <p class="text-xs text-muted-foreground">
                    +5% par rapport au mois dernier
                </p>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-7">
        <!-- Monthly Returns Chart -->
        <div class="col-span-4 rounded-xl border bg-card text-card-foreground shadow">
            <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
                <h3 class="tracking-tight text-sm font-medium">Tendance Mensuelle des Retours</h3>
            </div>
            <div class="p-6 pt-0">
                <div class="h-[300px]">
                    <canvas id="monthlyReturnsChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Category Chart -->
        <div class="col-span-3 rounded-xl border bg-card text-card-foreground shadow">
            <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
                <h3 class="tracking-tight text-sm font-medium">Retours par Catégorie</h3>
            </div>
            <div class="p-6 pt-0">
                <div class="h-[300px]">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Charts -->
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-7">
        <!-- Processing Time Chart -->
        <div class="col-span-4 rounded-xl border bg-card text-card-foreground shadow">
            <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
                <h3 class="tracking-tight text-sm font-medium">Distribution des Temps de Traitement</h3>
            </div>
            <div class="p-6 pt-0">
                <div class="h-[300px]">
                    <canvas id="processingTimeChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Defective Rate Chart -->
        <div class="col-span-3 rounded-xl border bg-card text-card-foreground shadow">
            <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
                <h3 class="tracking-tight text-sm font-medium">Tendance du Taux de Défauts</h3>
            </div>
            <div class="p-6 pt-0">
                <div class="h-[300px]">
                    <canvas id="defectiveRateChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Products Table -->
    <div class="rounded-xl border bg-card text-card-foreground shadow">
        <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
            <h3 class="tracking-tight text-sm font-medium">Top Produits Retournés</h3>
            <div class="flex items-center space-x-2">
                <svg class="h-4 w-4 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12,6 12,12 16,14"/>
                </svg>
                <span class="text-xs text-muted-foreground">Dernières 30 jours</span>
            </div>
        </div>
        <div class="p-6 pt-0">
            <div class="space-y-4">
                @forelse($topReturnedProducts as $p)
                    <div class="flex items-center space-x-4 rounded-lg border p-4">
                        <div class="h-10 w-10 rounded-full bg-muted flex items-center justify-center">
                            <svg class="h-5 w-5 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                                <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/>
                            </svg>
                        </div>
                        <div class="flex-1 space-y-1">
                            <p class="text-sm font-medium leading-none">{{ $p->name }}</p>
                            <p class="text-xs text-muted-foreground">{{ $p->reference }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium">{{ $p->return_requests_count }}</p>
                            <p class="text-xs text-muted-foreground">
                                @if($p->return_requests_count > 5)
                                    <span class="text-red-600">Élevé</span>
                                @elseif($p->return_requests_count > 2)
                                    <span class="text-yellow-600">Moyen</span>
                                @else
                                    <span class="text-green-600">Faible</span>
                                @endif
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center space-y-2 py-8">
                        <svg class="h-12 w-12 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                            <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/>
                        </svg>
                        <p class="text-sm text-muted-foreground">Aucune donnée disponible</p>
                        <p class="text-xs text-muted-foreground">Commencez par créer quelques retours</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Chart Data Script -->
<script>
    window.monthlyReturnsData = @json($monthlyReturns);
    window.categoryData = @json($categoryData);
    window.processingTimeData = @json($processingTimeData);
    window.defectiveRateData = @json($defectiveRateTrend);
</script>
@endsection
@endsection