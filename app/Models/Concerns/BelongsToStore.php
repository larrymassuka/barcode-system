<?php

namespace App\Models\Concerns;

use App\Models\Store;
use Illuminate\Database\Eloquent\Builder;

trait BelongsToStore
{
    public static function bootBelongsToStore(): void
    {
        // Auto-set store_id on create from logged-in user — only for staff with a store
        static::creating(function ($model) {
            if (!auth()->check()) {
                return;
            }

            $user = auth()->user();

            if (!$user->seesAllStores() && !$model->store_id) {
                $model->store_id = $user->store_id;
            }
        });

        // Auto-filter queries — skip for owners / users with no store
        static::addGlobalScope('store', function (Builder $builder) {
            if (!auth()->check()) {
                return;
            }

            $user = auth()->user();

            if ($user->seesAllStores()) {
                return; // Owner sees all stores
            }

            $builder->where(
                $builder->getModel()->getTable() . '.store_id',
                $user->store_id
            );
        });
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}