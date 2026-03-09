<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'shopify_product_id',
        'title',
        'price',
        'description',
        'image_url',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function stats(): HasMany
    {
        return $this->hasMany(ProductStat::class);
    }

    public function todayStats(): ?ProductStat
    {
        return $this->stats()->where('date', today())->first();
    }
}
