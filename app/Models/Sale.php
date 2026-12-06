<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'user_id',
        'subtotal',
        'discount',
        'total_amount',
        'total_amount_tzs',
        'payment_method',
        'payment_currency',
        'payment_status',
        'amount_paid',
        'paid_at',
        'paid_by',
        'customer_name',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function paidBy()
    {
        return $this->belongsTo(User::class, 'paid_by');
    }

    public function items()
    {
        return $this->hasMany(StockMovement::class, 'sale_id');
    }
}