@props(['status'])

@php
	$classes = match($status) {
		'Nouveau' => 'bg-gray-50 text-gray-700 ring-1 ring-gray-200/50',
		'En attente client' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-200/50',
		'En attente fournisseur' => 'bg-orange-50 text-orange-700 ring-1 ring-orange-200/50',
		'En réparation' => 'bg-blue-50 text-blue-700 ring-1 ring-blue-200/50',
		'Test en cours' => 'bg-purple-50 text-purple-700 ring-1 ring-purple-200/50',
		'Résolu' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/50',
		'En attente validation' => 'bg-indigo-50 text-indigo-700 ring-1 ring-indigo-200/50',
		default => 'bg-gray-50 text-gray-700 ring-1 ring-gray-200/50',
	};
@endphp

<span class="inline-flex items-center rounded-full px-3 py-1.5 text-xs font-semibold {{ $classes }} shadow-sm">
	{{ $status }}
</span> 