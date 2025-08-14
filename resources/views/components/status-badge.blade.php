@props(['status'])

@php
	$classes = match($status) {
		'Reçu' => 'bg-blue-50 text-blue-700 ring-blue-200/60 border border-blue-200/60',
		'En cours de vérification' => 'bg-amber-50 text-amber-700 ring-amber-200/60 border border-amber-200/60',
		'Accepté' => 'bg-emerald-50 text-emerald-700 ring-emerald-200/60 border border-emerald-200/60',
		'Refusé' => 'bg-red-50 text-red-700 ring-red-200/60 border border-red-200/60',
		'Remboursé' => 'bg-indigo-50 text-indigo-700 ring-indigo-200/60 border border-indigo-200/60',
		default => 'bg-slate-50 text-slate-700 ring-slate-200/60 border border-slate-200/60',
	};
@endphp

<span class="inline-flex items-center rounded-full px-3 py-1.5 text-xs font-semibold {{ $classes }} shadow-sm">
	{{ $status }}
</span> 