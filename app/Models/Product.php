<?php

namespace App\Models;

use App\Models\Concerns\BelongsToStore;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes, BelongsToStore;

    protected $fillable = [
        'store_id',
        'category_id', 'name', 'sku', 'barcode', 'image',
        'description', 'selling_price', 'selling_price_tzs',
        'stock_quantity',
    ];

    protected $casts = [
        'selling_price'     => 'decimal:2',
        'selling_price_tzs' => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function movements()
    {
        return $this->hasMany(StockMovement::class);
    }

    protected static function booted()
    {
        static::creating(function ($product) {
            if (empty($product->sku)) {
                $next = (static::withTrashed()->max('id') ?? 0) + 1;
                $product->sku = 'CURIO-' . str_pad($next, 4, '0', STR_PAD_LEFT);
            }
            if (empty($product->barcode)) {
                $product->barcode = '2' . str_pad((string) (microtime(true) * 10000), 12, '0', STR_PAD_LEFT);
                $product->barcode = substr($product->barcode, 0, 13);
            }
        });
    }
}