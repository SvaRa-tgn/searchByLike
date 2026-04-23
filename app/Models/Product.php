<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property string $name
 * @property int $category_id
 * @property string $price
 * @property bool $in_stock
 * @property float $rating
 * @property CarbonImmutable $created_at
 * @property CarbonImmutable $updated_at
 */
class Product extends Model
{
    use HasFactory;

    protected $casts = [
        'price'      => 'decimal:2',
        'in_stock'   => 'boolean',
        'rating'     => 'float',
        'created_at' => 'immutable_datetime',
        'updated_at' => 'immutable_datetime',
    ];

    protected $attributes = [
        'in_stock' => true,
        'rating'   => 0,
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
