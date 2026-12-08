<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_number',
        'recipient_name',
        'recipient_email',
        'recipient_phone',
        'pickup_location',
        'pickup_slot',
        'payment_method',
        'total_amount',
        'items',
        'status',
        'notes',
    ];

    protected $casts = [
        'items'        => 'array',
        'total_amount' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
