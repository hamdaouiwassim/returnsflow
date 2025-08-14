@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Nouveau Retour</h1>
            <p class="mt-2 text-lg text-gray-600">Créez un nouveau retour client</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('returns.index') }}" class="btn-outline">
                <svg class="mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 12H5"/>
                    <path d="M12 19l-7-7 7-7"/>
                </svg>
                Retour à la liste
            </a>
        </div>
    </div>

    <!-- Create Form -->
    <div class="max-w-4xl mx-auto">
        <form action="{{ route('returns.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            
            <!-- Product Information Section -->
            <div class="card">
                <div class="card-header">
                    <h2 class="text-xl font-semibold text-gray-900 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100">
                            <svg class="h-5 w-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                                <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/>
                            </svg>
                        </div>
                        Informations Produit
                    </h2>
                </div>
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label for="product_id" class="form-label">Produit *</label>
                            <select name="product_id" id="product_id" required class="form-select">
                                <option value="">Sélectionner un produit</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }} ({{ $product->reference }})
                                    </option>
                                @endforeach
                            </select>
                            @error('product_id')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="space-y-2">
                            <label for="order_number" class="form-label">Numéro de commande *</label>
                            <input type="text" name="order_number" id="order_number" value="{{ old('order_number') }}" required placeholder="CMD-2024-001" class="form-input">
                            @error('order_number')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        <label for="reason" class="form-label">Raison du retour *</label>
                        <textarea name="reason" id="reason" rows="3" required placeholder="Décrivez la raison du retour..." class="form-input resize-none">{{ old('reason') }}</textarea>
                        @error('reason')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Client Information Section -->
            <div class="card">
                <div class="card-header">
                    <h2 class="text-xl font-semibold text-gray-900 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100">
                            <svg class="h-5 w-5 text-emerald-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                        </div>
                        Informations Client
                    </h2>
                </div>
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="space-y-2">
                            <label for="client_name" class="form-label">Nom du client</label>
                            <input type="text" name="client_name" id="client_name" value="{{ old('client_name') }}" placeholder="Jean Dupont" class="form-input">
                            @error('client_name')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="space-y-2">
                            <label for="client_email" class="form-label">Email client</label>
                            <input type="email" name="client_email" id="client_email" value="{{ old('client_email') }}" placeholder="jean.dupont@email.com" class="form-input">
                            @error('client_email')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="space-y-2">
                            <label for="client_phone" class="form-label">Téléphone client</label>
                            <input type="tel" name="client_phone" id="client_phone" value="{{ old('client_phone') }}" placeholder="+33 1 23 45 67 89" class="form-input">
                            @error('client_phone')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- SAV Management Section -->
            <div class="card">
                <div class="card-header">
                    <h2 class="text-xl font-semibold text-gray-900 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-100">
                            <svg class="h-5 w-5 text-purple-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                <polyline points="22,4 12,14.01 9,11.01"/>
                            </svg>
                        </div>
                        Gestion SAV
                    </h2>
                </div>
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="space-y-2">
                            <label for="status" class="form-label">Statut *</label>
                            <select name="status" id="status" required class="form-select">
                                <option value="">Sélectionner un statut</option>
                                @foreach($statuses as $status)
                                    <option value="{{ $status }}" {{ old('status') == $status ? 'selected' : '' }}>{{ $status }}</option>
                                @endforeach
                            </select>
                            @error('status')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="space-y-2">
                            <label for="advancement_status" class="form-label">Statut d'avancement</label>
                            <select name="advancement_status" id="advancement_status" class="form-select">
                                <option value="">Sélectionner un statut</option>
                                @foreach($advancementStatuses as $status)
                                    <option value="{{ $status }}" {{ old('advancement_status') == $status ? 'selected' : '' }}>{{ $status }}</option>
                                @endforeach
                            </select>
                            @error('advancement_status')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="space-y-2">
                            <label for="sav_agent_id" class="form-label">Agent SAV</label>
                            <select name="sav_agent_id" id="sav_agent_id" class="form-select">
                                <option value="">Sélectionner un agent</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('sav_agent_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                @endforeach
                            </select>
                            @error('sav_agent_id')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        <label for="internal_notes" class="form-label">Notes internes</label>
                        <textarea name="internal_notes" id="internal_notes" rows="3" placeholder="Notes internes pour l'équipe SAV..." class="form-input resize-none">{{ old('internal_notes') }}</textarea>
                        @error('internal_notes')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Photo Upload Section -->
            <div class="card">
                <div class="card-header">
                    <h2 class="text-xl font-semibold text-gray-900 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100">
                            <svg class="h-5 w-5 text-amber-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14.828 14.828a4 4 0 0 1-5.656 0M9 10h1m4 0h1m-6 4h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                            </svg>
                        </div>
                        Photo du Produit
                    </h2>
                </div>
                <div>
                    <div class="flex items-center justify-center w-full">
                        <label for="photo_path" class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-xl cursor-pointer bg-gray-50 hover:bg-gray-100 transition-colors duration-200">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <svg class="h-8 w-8 text-gray-400 mb-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14.828 14.828a4 4 0 0 1-5.656 0M9 10h1m4 0h1m-6 4h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                </svg>
                                <p class="mb-2 text-sm text-gray-500">
                                    <span class="font-semibold">Cliquez pour télécharger</span> ou glissez-déposez
                                </p>
                                <p class="text-xs text-gray-500">PNG, JPG ou GIF (MAX. 10MB)</p>
                            </div>
                            <input id="photo_path" name="photo_path" type="file" class="hidden" accept="image/*"/>
                        </label>
                    </div>
                    @error('photo_path')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end gap-4 pt-6">
                <a href="{{ route('returns.index') }}" class="btn-outline">
                    Annuler
                </a>
                <button type="submit" class="btn-primary">
                    <svg class="mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14"/>
                        <path d="M12 5v14"/>
                    </svg>
                    Créer le retour
                </button>
            </div>
        </form>
    </div>
</div>
@endsection