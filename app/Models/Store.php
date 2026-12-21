<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    protected $fillable = ['name', 'code', 'location', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function users()      { return $this->hasMany(User::class); }
    public function products()   { return $this->hasMany(Product::class); }
    public function sales()      { return $this->hasMany(Sale::class); }
    public function categories() { return $this->hasMany(Category::class); }
}