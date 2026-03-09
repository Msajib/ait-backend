<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductStat extends Model
{
    protected $fillable = [
        'product_id',
        'views_today',
        'purchases_today',
        'date',
    ];

    protected $casts = [
        'views_today' => 'integer',
        'purchases_today' => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
