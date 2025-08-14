@props(['status'])

@php
	$classes = match($status) {
		'Reçu' => 'bg-blue-50 text-blue-700 ring-1 ring-blue-200/50',
		'En cours de vérification' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-200/50',
		'Accepté' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/50',
		'Refusé' => 'bg-red-50 text-red-700 ring-1 ring-red-200/50',
		'Remboursé' => 'bg-indigo-50 text-indigo-700 ring-1 ring-indigo-200/50',
		default => 'bg-gray-50 text-gray-700 ring-1 ring-gray-200/50',
	};
@endphp

<span class="inline-flex items-center rounded-full px-3 py-1.5 text-xs font-semibold {{ $classes }} shadow-sm">
	{{ $status }}
</span> 