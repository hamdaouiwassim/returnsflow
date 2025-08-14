@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Modifier le retour #{{ $return->id }}</h1>

<form method="POST" action="{{ route('returns.update', $return) }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-white p-6 rounded-xl shadow-sm ring-1 ring-gray-200">
  @csrf @method('PUT')

  <!-- Product and Order Information -->
  <div>
    <label class="block text-sm font-medium mb-1">Produit</label>
    <select name="product_id" class="border rounded w-full px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-blue-400">
      @foreach($products as $p)
        <option value="{{ $p->id }}" @selected($return->product_id==$p->id)>{{ $p->name }} ({{ $p->reference }})</option>
      @endforeach
    </select>
  </div>

  <div>
    <label class="block text-sm font-medium mb-1">Numéro de commande</label>
    <input type="text" name="order_number" value="{{ old('order_number', $return->order_number) }}" class="border rounded w-full px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
  </div>

  <!-- Client Information -->
  <div>
    <label class="block text-sm font-medium mb-1">Nom du client</label>
    <input type="text" name="client_name" value="{{ old('client_name', $return->client_name) }}" class="border rounded w-full px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="Nom complet du client">
  </div>

  <div>
    <label class="block text-sm font-medium mb-1">Email du client</label>
    <input type="email" name="client_email" value="{{ old('client_email', $return->client_email) }}" class="border rounded w-full px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="email@exemple.com">
  </div>

  <div>
    <label class="block text-sm font-medium mb-1">Téléphone du client</label>
    <input type="tel" name="client_phone" value="{{ old('client_phone', $return->client_phone) }}" class="border rounded w-full px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="+33 1 23 45 67 89">
  </div>

  <!-- Return Details -->
  <div>
    <label class="block text-sm font-medium mb-1">Motif</label>
    <input type="text" name="reason" value="{{ old('reason', $return->reason) }}" class="border rounded w-full px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
  </div>

  <div>
    <label class="block text-sm font-medium mb-1">Statut</label>
    <select name="status" class="border rounded w-full px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-blue-400">
      @foreach($statuses as $s)
        <option value="{{ $s }}" @selected($return->status===$s)>{{ $s }}</option>
      @endforeach
    </select>
  </div>

  <div>
    <label class="block text-sm font-medium mb-1">Statut d'avancement</label>
    <select name="advancement_status" class="border rounded w-full px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-blue-400">
      @foreach($advancementStatuses as $as)
        <option value="{{ $as }}" @selected($return->advancement_status===$as)>{{ $as }}</option>
      @endforeach
    </select>
  </div>

  <div>
    <label class="block text-sm font-medium mb-1">Date de retour</label>
    <input type="date" name="return_date" value="{{ old('return_date', $return->return_date->format('Y-m-d')) }}" class="border rounded w-full px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
  </div>

  <!-- SAV Assignment -->
  <div>
    <label class="block text-sm font-medium mb-1">Assigner à (utilisateur)</label>
    <select name="assigned_to" class="border rounded w-full px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-blue-400">
      <option value="">Aucun utilisateur assigné</option>
      @foreach($users as $user)
        <option value="{{ $user->id }}" @selected($return->assigned_to==$user->id)>{{ $user->name }}</option>
      @endforeach
    </select>
  </div>

  <div>
    <label class="block text-sm font-medium mb-1">Agent SAV responsable</label>
    <select name="sav_agent_id" class="border rounded w-full px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-blue-400">
      <option value="">Sélectionner un agent</option>
      @foreach($users as $user)
        <option value="{{ $user->id }}" @selected($return->sav_agent_id==$user->id)>{{ $user->name }}</option>
      @endforeach
    </select>
  </div>

  <!-- Additional Fields -->
  <div class="md:col-span-2">
    <label class="block text-sm font-medium mb-1">Notes internes</label>
    <textarea name="internal_notes" rows="4" class="border rounded w-full px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">{{ old('internal_notes', $return->internal_notes) }}</textarea>
  </div>

  <div class="md:col-span-2">
    <label class="block text-sm font-medium mb-1">Photo (remplacer)</label>
    <input type="file" name="photo" class="border rounded w-full px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-blue-400">
    @if($return->photo_path)
      <p class="text-sm text-gray-600 mt-1">Actuelle : {{ $return->photo_path }}</p>
    @endif
  </div>

  <div class="md:col-span-2 flex items-center gap-3">
    <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Enregistrer</button>
    <a href="{{ route('returns.show', $return) }}" class="px-4 py-2 rounded-lg bg-gray-200 hover:bg-gray-300">Annuler</a>
  </div>
</form>
@endsection