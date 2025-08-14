<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference', 'name', 'stock'
    ];

    public function returnRequests()
    {
        return $this->hasMany(ReturnRequest::class);
    }
}
