@props(['status'])

@php
	$classes = match($status) {
		'Nouveau' => 'bg-slate-50 text-slate-700 ring-slate-200/60 border border-slate-200/60',
		'En attente client' => 'bg-amber-50 text-amber-700 ring-amber-200/60 border border-amber-200/60',
		'En attente fournisseur' => 'bg-orange-50 text-orange-700 ring-orange-200/60 border border-orange-200/60',
		'En réparation' => 'bg-blue-50 text-blue-700 ring-blue-200/60 border border-blue-200/60',
		'Test en cours' => 'bg-purple-50 text-purple-700 ring-purple-200/60 border border-purple-200/60',
		'Résolu' => 'bg-emerald-50 text-emerald-700 ring-emerald-200/60 border border-emerald-200/60',
		'En attente validation' => 'bg-indigo-50 text-indigo-700 ring-indigo-200/60 border border-indigo-200/60',
		default => 'bg-slate-50 text-slate-700 ring-slate-200/60 border border-slate-200/60',
	};
@endphp

<span class="inline-flex items-center rounded-full px-3 py-1.5 text-xs font-semibold {{ $classes }} shadow-sm">
	{{ $status }}
</span> 