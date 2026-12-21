<?php

namespace App\Models\Concerns;

use App\Models\Store;
use Illuminate\Database\Eloquent\Builder;

trait BelongsToStore
{
    public static function bootBelongsToStore(): void
    {
        // Auto-set store_id when creating, from the logged-in user's store
        static::creating(function ($model) {
            if (auth()->check() && auth()->user()->store_id && !$model->store_id) {
                $model->store_id = auth()->user()->store_id;
            }
        });

        // Auto-filter queries by the logged-in user's store
        // (only when the user has a store assigned)
        static::addGlobalScope('store', function (Builder $builder) {
            if (auth()->check() && auth()->user()->store_id) {
                $builder->where(
                    $builder->getModel()->getTable() . '.store_id',
                    auth()->user()->store_id
                );
            }
        });
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}