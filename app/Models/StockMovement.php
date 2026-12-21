<?php

namespace App\Models;

use App\Models\Concerns\BelongsToStore;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    use BelongsToStore;

    protected $fillable = [
        'store_id',
        'product_id', 'user_id', 'sale_id', 'type', 'quantity',
        'stock_after', 'unit_price', 'note',
    ];

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}