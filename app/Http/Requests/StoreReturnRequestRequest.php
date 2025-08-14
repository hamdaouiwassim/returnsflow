<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReturnRequestRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'product_id'   => ['required','exists:products,id'],
            'order_number' => ['required','string','max:255'],
            'client_name'  => ['nullable','string','max:255'],
            'client_email' => ['nullable','email','max:255'],
            'client_phone' => ['nullable','string','max:20'],
            'reason'       => ['required','string','max:255'],
            'status'       => ['nullable','in:Reçu,En cours de vérification,Accepté,Refusé,Remboursé'],
            'advancement_status' => ['nullable','in:Nouveau,En attente client,En attente fournisseur,En réparation,Test en cours,Résolu,En attente validation'],
            'return_date'  => ['required','date'],
            'photo'        => ['nullable','image','max:4096'],
            'assigned_to'  => ['nullable','exists:users,id'],
            'sav_agent_id' => ['nullable','exists:users,id'],
            'internal_notes' => ['nullable','string'],
        ];
    }
}