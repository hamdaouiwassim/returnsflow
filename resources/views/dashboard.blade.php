@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Dashboard</h1>
            <p class="mt-2 text-lg text-gray-600">Vue d'ensemble de vos retours et performances</p>
        </div>
        <div class="flex items-center space-x-3">
            <div class="inline-flex items-center rounded-full bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm ring-1 ring-gray-200">
                <svg class="mr-2 h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12,6 12,12 16,14"/>
                </svg>
                {{ now()->format('d/m/Y à H:i') }}
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Total Returns -->
        <div class="relative overflow-hidden rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200 transition-all duration-200 hover:shadow-md">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Retours</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ number_format($total) }}</p>
                    <p class="mt-1 text-sm text-green-600">
                        <span class="inline-flex items-center">
                            <svg class="mr-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z" clip-rule="evenodd"/>
                            </svg>
                            +12% ce mois
                        </span>
                    </p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50">
                    <svg class="h-6 w-6 text-blue-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                        <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Defective Rate -->
        <div class="relative overflow-hidden rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200 transition-all duration-200 hover:shadow-md">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Taux de Défauts</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ $defectiveRate }}%</p>
                    <p class="mt-1 text-sm text-red-600">
                        <span class="inline-flex items-center">
                            <svg class="mr-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12 13a1 1 0 100 2h5a1 1 0 001-1v-5a1 1 0 10-2 0v2.586l-4.293-4.293a1 1 0 00-1.414 0L8 9.586l-4.293-4.293a1 1 0 00-1.414 1.414l5 5a1 1 0 001.414 0L11 13.414 16.586 8H14a1 1 0 100-2h5a1 1 0 001 1v5z" clip-rule="evenodd"/>
                            </svg>
                            -3% ce mois
                        </span>
                    </p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50">
                    <svg class="h-6 w-6 text-amber-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                        <line x1="12" y1="9" x2="12" y2="13"/>
                        <line x1="12" y1="17" x2="12.01" y2="17"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Processing Time -->
        <div class="relative overflow-hidden rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200 transition-all duration-200 hover:shadow-md">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Temps Moyen</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ $avgProcessingDays ?? 0 }}j</p>
                    <p class="mt-1 text-sm text-green-600">
                        <span class="inline-flex items-center">
                            <svg class="mr-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z" clip-rule="evenodd"/>
                            </svg>
                            -2 jours
                        </span>
                    </p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50">
                    <svg class="h-6 w-6 text-emerald-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12,6 12,12 16,14"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Resolution Rate -->
        <div class="relative overflow-hidden rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200 transition-all duration-200 hover:shadow-md">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Taux de Résolution</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">87%</p>
                    <p class="mt-1 text-sm text-green-600">
                        <span class="inline-flex items-center">
                            <svg class="mr-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z" clip-rule="evenodd"/>
                            </svg>
                            +5% ce mois
                        </span>
                    </p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50">
                    <svg class="h-6 w-6 text-indigo-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22,4 12,14.01 9,11.01"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid gap-6 lg:grid-cols-7">
        <!-- Monthly Returns Chart -->
        <div class="lg:col-span-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Tendance Mensuelle des Retours</h3>
                    <p class="text-sm text-gray-600">Évolution des retours sur les 12 derniers mois</p>
                </div>
            </div>
            <div class="h-80">
                <canvas id="monthlyReturnsChart"></canvas>
            </div>
        </div>

        <!-- Category Chart -->
        <div class="lg:col-span-3 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Retours par Catégorie</h3>
                    <p class="text-sm text-gray-600">Répartition des retours par type de produit</p>
                </div>
            </div>
            <div class="h-80">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Additional Charts -->
    <div class="grid gap-6 lg:grid-cols-7">
        <!-- Processing Time Chart -->
        <div class="lg:col-span-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Distribution des Temps de Traitement</h3>
                    <p class="text-sm text-gray-600">Répartition des délais de traitement</p>
                </div>
            </div>
            <div class="h-80">
                <canvas id="processingTimeChart"></canvas>
            </div>
        </div>

        <!-- Defective Rate Chart -->
        <div class="lg:col-span-3 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Tendance du Taux de Défauts</h3>
                    <p class="text-sm text-gray-600">Évolution du taux de produits défectueux</p>
                </div>
            </div>
            <div class="h-80">
                <canvas id="defectiveRateChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Top Products Table -->
    <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-200">
        <div class="p-6 border-b border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Top Produits Retournés</h3>
                    <p class="text-sm text-gray-600">Produits avec le plus de retours ce mois</p>
                </div>
                <div class="flex items-center space-x-2">
                    <svg class="h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12,6 12,12 16,14"/>
                    </svg>
                    <span class="text-sm text-gray-500">Dernières 30 jours</span>
                </div>
            </div>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @forelse($topReturnedProducts as $p)
                    <div class="flex items-center space-x-4 rounded-xl border border-gray-100 p-4 transition-all duration-200 hover:bg-gray-50">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gray-100">
                            <svg class="h-6 w-6 text-gray-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                                <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-900 truncate">{{ $p->name }}</p>
                            <p class="text-sm text-gray-500">{{ $p->reference }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-bold text-gray-900">{{ $p->return_requests_count }}</p>
                            <p class="text-sm">
                                @if($p->return_requests_count > 5)
                                    <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-800">Élevé</span>
                                @elseif($p->return_requests_count > 2)
                                    <span class="inline-flex items-center rounded-full bg-yellow-100 px-2.5 py-0.5 text-xs font-medium text-yellow-800">Moyen</span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800">Faible</span>
                                @endif
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center space-y-3 py-12">
                        <div class="flex h-16 w-16 items-center justify-center rounded-full bg-gray-100">
                            <svg class="h-8 w-8 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                                <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/>
                            </svg>
                        </div>
                        <div class="text-center">
                            <p class="text-sm font-medium text-gray-900">Aucune donnée disponible</p>
                            <p class="text-sm text-gray-500">Commencez par créer quelques retours</p>
                        </div>
                        <a href="{{ route('returns.create') }}" class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:bg-blue-700">
                            <svg class="mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14"/>
                                <path d="M12 5v14"/>
                            </svg>
                            Créer un retour
                        </a>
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