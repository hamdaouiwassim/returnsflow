<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReturnRequestRequest;
use App\Http\Requests\UpdateReturnRequestRequest;
use App\Models\Product;
use App\Models\ReturnRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReturnRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = ReturnRequest::with(['product','assignedUser','savAgent'])
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->when($request->filled('advancement_status'), fn($q) => $q->where('advancement_status', $request->advancement_status))
            ->when($request->filled('product'), fn($q) => $q->whereHas('product', fn($p) => $p->where('reference', 'like', "%{$request->product}%")))
            ->when($request->filled('from'), fn($q) => $q->whereDate('return_date', '>=', $request->from))
            ->when($request->filled('to'), fn($q) => $q->whereDate('return_date', '<=', $request->to))
            ->latest();

        $returns = $query->paginate(10)->withQueryString();

        return view('returns.index', [
            'returns' => $returns,
            'statuses' => ['Reçu','En cours de vérification','Accepté','Refusé','Remboursé'],
            'advancementStatuses' => [
                'Nouveau',
                'En attente client',
                'En attente fournisseur',
                'En réparation',
                'Test en cours',
                'Résolu',
                'En attente validation'
            ]
        ]);
    }

    public function create()
    {
        return view('returns.create', [
            'products' => Product::orderBy('name')->get(),
            'users' => User::orderBy('name')->get(),
            'statuses' => ['Reçu','En cours de vérification','Accepté','Refusé','Remboursé'],
            'advancementStatuses' => [
                'Nouveau',
                'En attente client',
                'En attente fournisseur',
                'En réparation',
                'Test en cours',
                'Résolu',
                'En attente validation'
            ]
        ]);
    }

    public function store(StoreReturnRequestRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('returns', 'public');
        }

        ReturnRequest::create($data);
        return redirect()->route('returns.index')->with('success', 'Retour enregistré avec succès.');
    }

    public function show(ReturnRequest $return)
    {
        $return->load(['product','assignedUser','savAgent']);
        return view('returns.show', compact('return'));
    }

    public function edit(ReturnRequest $return)
    {
        return view('returns.edit', [
            'return' => $return->load(['product','assignedUser','savAgent']),
            'products' => Product::orderBy('name')->get(),
            'users' => User::orderBy('name')->get(),
            'statuses' => ['Reçu','En cours de vérification','Accepté','Refusé','Remboursé'],
            'advancementStatuses' => [
                'Nouveau',
                'En attente client',
                'En attente fournisseur',
                'En réparation',
                'Test en cours',
                'Résolu',
                'En attente validation'
            ]
        ]);
    }

    public function update(UpdateReturnRequestRequest $request, ReturnRequest $return)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            if ($return->photo_path) {
                Storage::disk('public')->delete($return->photo_path);
            }
            $data['photo_path'] = $request->file('photo')->store('returns', 'public');
        }

        $return->update($data);
        return redirect()->route('returns.show', $return)->with('success', 'Retour mis à jour.');
    }

    public function destroy(ReturnRequest $return)
    {
        if ($return->photo_path) {
            Storage::disk('public')->delete($return->photo_path);
        }
        $return->delete();
        return redirect()->route('returns.index')->with('success', 'Retour supprimé.');
    }
}