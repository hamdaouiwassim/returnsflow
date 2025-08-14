@extends('layouts.app')

@section('content')
<!-- Page Header -->
<div class="mb-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-slate-800 mb-2">Nouveau Retour</h1>
            <p class="text-slate-600">Créez un nouveau retour client</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('returns.index') }}" class="inline-flex items-center gap-2 text-slate-600 hover:text-slate-800 hover:bg-slate-100 px-4 py-2 rounded-lg font-medium transition-all duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4">
                    <path fill-rule="evenodd" d="M7.72 12.53a.75.75 0 010-1.06l7.5-7.5a.75.75 0 111.06 1.06L9.31 12l6.97 6.97a.75.75 0 11-1.06 1.06l-7.5-7.5z" clip-rule="evenodd"/>
                </svg>
                Retour à la liste
            </a>
        </div>
    </div>
</div>

<!-- Create Form -->
<div class="max-w-4xl mx-auto">
    <form action="{{ route('returns.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        
        <!-- Product Information Section -->
        <div class="bg-white/80 backdrop-blur-sm rounded-2xl border border-slate-200/60 shadow-sm">
            <div class="p-6 border-b border-slate-200/60">
                <h2 class="text-xl font-semibold text-slate-800 flex items-center gap-2">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5 text-blue-600">
                            <path d="M2.25 2.25a.75.75 0 000 1.5H3v10.5a3 3 0 003 3h1.21l-1.172 3.513a.75.75 0 001.424.474l.329-.987h8.418l.33.987a.75.75 0 001.422-.474l-1.17-3.513H18a3 3 0 003-3V3.75h.75a.75.75 0 000-1.5H2.25zM6 18a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM16.5 18a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/>
                        </svg>
                    </div>
                    Informations Produit
                </h2>
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="product_id" class="block text-sm font-medium text-slate-700 mb-2">Produit *</label>
                        <select name="product_id" id="product_id" required class="w-full border border-slate-300 rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                            <option value="">Sélectionner un produit</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }} ({{ $product->reference }})
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="order_number" class="block text-sm font-medium text-slate-700 mb-2">Numéro de commande *</label>
                        <input type="text" name="order_number" id="order_number" value="{{ old('order_number') }}" required placeholder="CMD-2024-001" class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                        @error('order_number')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div>
                    <label for="reason" class="block text-sm font-medium text-slate-700 mb-2">Raison du retour *</label>
                    <textarea name="reason" id="reason" rows="3" required placeholder="Décrivez la raison du retour..." class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 resize-none">{{ old('reason') }}</textarea>
                    @error('reason')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Client Information Section -->
        <div class="bg-white/80 backdrop-blur-sm rounded-2xl border border-slate-200/60 shadow-sm">
            <div class="p-6 border-b border-slate-200/60">
                <h2 class="text-xl font-semibold text-slate-800 flex items-center gap-2">
                    <div class="p-2 bg-green-100 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5 text-green-600">
                            <path d="M4.5 6.375a4.125 4.125 0 118.25 0 4.125 4.125 0 01-8.25 0zM2.25 19.125a7.125 7.125 0 0114.25 0v.243l-.621-.501a2.25 2.25 0 00-2.829 0l-.621.501V19.125zM21.75 6.375a4.125 4.125 0 11-8.25 0 4.125 4.125 0 018.25 0zM12.75 19.125a7.125 7.125 0 00-14.25 0v.243l.621-.501a2.25 2.25 0 012.829 0l.621.501V19.125z"/>
                        </svg>
                    </div>
                    Informations Client
                </h2>
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="client_name" class="block text-sm font-medium text-slate-700 mb-2">Nom du client</label>
                        <input type="text" name="client_name" id="client_name" value="{{ old('client_name') }}" placeholder="Jean Dupont" class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                        @error('client_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="client_email" class="block text-sm font-medium text-slate-700 mb-2">Email client</label>
                        <input type="email" name="client_email" id="client_email" value="{{ old('client_email') }}" placeholder="jean.dupont@email.com" class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                        @error('client_email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="client_phone" class="block text-sm font-medium text-slate-700 mb-2">Téléphone client</label>
                        <input type="tel" name="client_phone" id="client_phone" value="{{ old('client_phone') }}" placeholder="+33 1 23 45 67 89" class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                        @error('client_phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- SAV Management Section -->
        <div class="bg-white/80 backdrop-blur-sm rounded-2xl border border-slate-200/60 shadow-sm">
            <div class="p-6 border-b border-slate-200/60">
                <h2 class="text-xl font-semibold text-slate-800 flex items-center gap-2">
                    <div class="p-2 bg-purple-100 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5 text-purple-600">
                            <path d="M11.584 2.376a.75.75 0 01.832 0l9 6a.75.75 0 11-.832 1.248L12 3.901 3.416 9.624a.75.75 0 01-.832-1.248l9-6z"/>
                            <path d="M20.25 11.25v8.25a1.5 1.5 0 01-1.5 1.5H5.25a1.5 1.5 0 01-1.5-1.5v-8.25a.75.75 0 011.5 0v8.25h13.5v-8.25a.75.75 0 011.5 0z"/>
                            <path d="M12 12.75a.75.75 0 01.75-.75h6a.75.75 0 010 1.5h-6a.75.75 0 01-.75-.75z"/>
                            <path d="M12 15.75a.75.75 0 01.75-.75h6a.75.75 0 010 1.5h-6a.75.75 0 01-.75-.75z"/>
                        </svg>
                    </div>
                    Gestion SAV
                </h2>
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="status" class="block text-sm font-medium text-slate-700 mb-2">Statut *</label>
                        <select name="status" id="status" required class="w-full border border-slate-300 rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                            <option value="">Sélectionner un statut</option>
                            @foreach($statuses as $status)
                                <option value="{{ $status }}" {{ old('status') == $status ? 'selected' : '' }}>{{ $status }}</option>
                            @endforeach
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="advancement_status" class="block text-sm font-medium text-slate-700 mb-2">Statut d'avancement</label>
                        <select name="advancement_status" id="advancement_status" class="w-full border border-slate-300 rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                            <option value="">Sélectionner un statut</option>
                            @foreach($advancementStatuses as $status)
                                <option value="{{ $status }}" {{ old('advancement_status') == $status ? 'selected' : '' }}>{{ $status }}</option>
                            @endforeach
                        </select>
                        @error('advancement_status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="sav_agent_id" class="block text-sm font-medium text-slate-700 mb-2">Agent SAV</label>
                        <select name="sav_agent_id" id="sav_agent_id" class="w-full border border-slate-300 rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                            <option value="">Sélectionner un agent</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('sav_agent_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        </select>
                        @error('sav_agent_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div>
                    <label for="internal_notes" class="block text-sm font-medium text-slate-700 mb-2">Notes internes</label>
                    <textarea name="internal_notes" id="internal_notes" rows="3" placeholder="Notes internes pour l'équipe SAV..." class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 resize-none">{{ old('internal_notes') }}</textarea>
                    @error('internal_notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Photo Upload Section -->
        <div class="bg-white/80 backdrop-blur-sm rounded-2xl border border-slate-200/60 shadow-sm">
            <div class="p-6 border-b border-slate-200/60">
                <h2 class="text-xl font-semibold text-slate-800 flex items-center gap-2">
                    <div class="p-2 bg-yellow-100 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5 text-yellow-600">
                            <path d="M4.5 6.375a4.125 4.125 0 118.25 0 4.125 4.125 0 01-8.25 0zM2.25 19.125a7.125 7.125 0 0114.25 0v.243l-.621-.501a2.25 2.25 0 00-2.829 0l-.621.501V19.125zM21.75 6.375a4.125 4.125 0 11-8.25 0 4.125 4.125 0 018.25 0zM12.75 19.125a7.125 7.125 0 00-14.25 0v.243l.621-.501a2.25 2.25 0 012.829 0l.621.501V19.125z"/>
                        </svg>
                    </div>
                    Photo du Produit
                </h2>
            </div>
            <div class="p-6">
                <div class="flex items-center justify-center w-full">
                    <label for="photo_path" class="flex flex-col items-center justify-center w-full h-32 border-2 border-slate-300 border-dashed rounded-lg cursor-pointer bg-slate-50 hover:bg-slate-100 transition-colors duration-200">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-8 w-8 text-slate-400 mb-2">
                                <path d="M12 9a3.75 3.75 0 100 7.5A3.75 3.75 0 0012 9z"/>
                                <path fill-rule="evenodd" d="M9.344 3.071a49.52 49.52 0 015.312 0c.967.052 1.83.585 2.332 1.39l.821 1.317c.24.383.645.643 1.11.71.386.054.77.113 1.152.177 1.432.239 2.429 1.493 2.429 2.909V18a3 3 0 01-3 3h-9a3 3 0 01-3-3V9.574c0-1.416.997-2.67 2.429-2.909.382-.064.766-.123 1.151-.178a1.56 1.56 0 001.11-.71l.822-1.315a2.942 2.942 0 012.332-1.39zM6.75 12.75a5.25 5.25 0 1110.5 0 5.25 5.25 0 01-10.5 0zm12-1.5a.75.75 0 100-1.5.75.75 0 000 1.5z" clip-rule="evenodd"/>
                            </svg>
                            <p class="mb-2 text-sm text-slate-500">
                                <span class="font-semibold">Cliquez pour télécharger</span> ou glissez-déposez
                            </p>
                            <p class="text-xs text-slate-500">PNG, JPG ou GIF (MAX. 10MB)</p>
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
            <a href="{{ route('returns.index') }}" class="px-6 py-3 text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 font-medium transition-all duration-200">
                Annuler
            </a>
            <button type="submit" class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-3 rounded-lg hover:from-blue-700 hover:to-indigo-700 font-medium shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4">
                    <path d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>
                </svg>
                Créer le retour
            </button>
        </div>
    </form>
</div>
@endsection