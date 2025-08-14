@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Détail du retour #{{ $return->id }}</h1>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
  <!-- Main Information -->
  <div class="bg-white p-6 rounded-xl shadow-sm ring-1 ring-gray-200 space-y-4">
    <h2 class="text-lg font-semibold text-gray-800 border-b pb-2">Informations générales</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <p><span class="text-gray-600 text-sm">Commande</span><br><span class="font-medium">{{ $return->order_number }}</span></p>
      </div>
      <div>
        <p><span class="text-gray-600 text-sm">Produit</span><br><span class="font-medium">{{ $return->product->name }} ({{ $return->product->reference }})</span></p>
      </div>
      <div>
        <p><span class="text-gray-600 text-sm">Statut</span><br>@include('components.status-badge', ['status' => $return->status])</p>
      </div>
      <div>
        <p><span class="text-gray-600 text-sm">Date de retour</span><br><span class="font-medium">{{ $return->return_date->format('d/m/Y') }}</span></p>
      </div>
      <div>
        <p><span class="text-gray-600 text-sm">Motif</span><br><span class="font-medium">{{ $return->reason }}</span></p>
      </div>
      <div>
        <p><span class="text-gray-600 text-sm">Assigné à</span><br><span class="font-medium">{{ optional($return->assignedUser)->name ?? '—' }}</span></p>
      </div>
    </div>
  </div>

  <!-- Client and SAV Information -->
  <div class="bg-white p-6 rounded-xl shadow-sm ring-1 ring-gray-200 space-y-4">
    <h2 class="text-lg font-semibold text-gray-800 border-b pb-2">Client et SAV</h2>
    
    <div class="space-y-4">
      <!-- Client Details -->
      <div>
        <h3 class="font-medium text-gray-700 mb-2">Informations client</h3>
        @if($return->client_name)
          <div class="space-y-2">
            <p><span class="text-gray-600 text-sm">Nom :</span> <span class="font-medium">{{ $return->client_name }}</span></p>
            @if($return->client_email)
              <p><span class="text-gray-600 text-sm">Email :</span> <span class="font-medium">{{ $return->client_email }}</span></p>
            @endif
            @if($return->client_phone)
              <p><span class="text-gray-600 text-sm">Téléphone :</span> <span class="font-medium">{{ $return->client_phone }}</span></p>
            @endif
          </div>
        @else
          <p class="text-gray-400">Aucune information client</p>
        @endif
      </div>

      <!-- SAV Information -->
      <div>
        <h3 class="font-medium text-gray-700 mb-2">Suivi SAV</h3>
        <div class="space-y-2">
          <p><span class="text-gray-600 text-sm">Statut d'avancement :</span><br>
            @include('components.advancement-badge', ['status' => $return->advancement_status])
          </p>
          <p><span class="text-gray-600 text-sm">Agent SAV responsable :</span><br>
            @if($return->savAgent)
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                {{ $return->savAgent->name }}
              </span>
            @else
              <span class="text-gray-400">Non assigné</span>
            @endif
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Additional Information -->
<div class="mt-6 bg-white p-6 rounded-xl shadow-sm ring-1 ring-gray-200">
  <h2 class="text-lg font-semibold text-gray-800 border-b pb-2 mb-4">Informations complémentaires</h2>
  
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Internal Notes -->
    <div>
      <h3 class="font-medium text-gray-700 mb-2">Notes internes</h3>
      <div class="bg-gray-50 p-3 rounded-lg min-h-[100px]">
        @if($return->internal_notes)
          <p class="text-gray-800">{{ $return->internal_notes }}</p>
        @else
          <p class="text-gray-400">Aucune note interne</p>
        @endif
      </div>
    </div>

    <!-- Photo -->
    <div>
      <h3 class="font-medium text-gray-700 mb-2">Photo du retour</h3>
      @if($return->photo_path)
        <img src="{{ asset('storage/'.$return->photo_path) }}" alt="Photo du retour" class="max-h-48 rounded-lg border">
      @else
        <div class="bg-gray-50 p-3 rounded-lg min-h-[100px] flex items-center justify-center">
          <p class="text-gray-400">Aucune photo</p>
        </div>
      @endif
    </div>
  </div>
</div>

<div class="mt-6 flex items-center gap-3">
  <a href="{{ route('returns.edit', $return) }}" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600">Modifier</a>
  <a href="{{ route('returns.index') }}" class="px-4 py-2 rounded-lg bg-gray-200 hover:bg-gray-300">Retour à la liste</a>
</div>
@endsection