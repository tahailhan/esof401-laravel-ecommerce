<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'user_id',
        'title',
        'keywords',
        'description',
        'detail',
        'image',
        'price',
        'stock',
        'min_stock',
        'discount',
        'status',
    ];

    /**

     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }


    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function imageUrl(): string
    {
        if (! empty($this->image)) {
            if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
                return $this->image;
            }
            if (str_starts_with($this->image, 'assets/')) {
                return asset($this->image);
            }

            return asset('storage/'.ltrim($this->image, '/'));
        }

        return asset('assets/img/products/probook-14.jpg');
    }

    public function hasDiscount(): bool
    {
        return (float) ($this->discount ?? 0) > 0;
    }

    public function effectivePrice(): float
    {
        return max(0.0, (float) $this->price - (float) ($this->discount ?? 0));
    }
}
