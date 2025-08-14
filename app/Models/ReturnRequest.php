<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class ReturnRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id', 'order_number', 'client_name', 'client_email', 'client_phone',
        'reason', 'status', 'advancement_status', 'return_date',
        'photo_path', 'assigned_to', 'sav_agent_id', 'internal_notes'
    ];

    protected $casts = [
        'return_date' => 'date',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function savAgent()
    {
        return $this->belongsTo(User::class, 'sav_agent_id');
    }
}
