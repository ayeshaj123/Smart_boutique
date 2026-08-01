<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'items', 'total_amount', 'status', 'shipping_name', 'shipping_phone', 'shipping_address'];

    protected $casts = [
        'items' => 'array',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}