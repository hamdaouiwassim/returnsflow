<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateReturnRequestRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'product_id'   => ['sometimes','exists:products,id'],
            'order_number' => ['sometimes','string','max:255'],
            'client_name'  => ['nullable','string','max:255'],
            'client_email' => ['nullable','email','max:255'],
            'client_phone' => ['nullable','string','max:20'],
            'reason'       => ['sometimes','string','max:255'],
            'status'       => ['sometimes','in:Reçu,En cours de vérification,Accepté,Refusé,Remboursé'],
            'advancement_status' => ['sometimes','in:Nouveau,En attente client,En attente fournisseur,En réparation,Test en cours,Résolu,En attente validation'],
            'return_date'  => ['sometimes','date'],
            'photo'        => ['nullable','image','max:4096'],
            'assigned_to'  => ['nullable','exists:users,id'],
            'sav_agent_id' => ['nullable','exists:users,id'],
            'internal_notes' => ['nullable','string'],
        ];
    }
}