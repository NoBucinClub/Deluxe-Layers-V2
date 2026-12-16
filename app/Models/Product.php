<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'description', 'base_price',
        'image', 'is_available', 'is_featured', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'base_price' => 'decimal:2',
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /** URL foto menu, atau null kalau belum ada (tampilan memakai emoji sebagai cadangan). */
    public function imageUrl(): ?string
    {
        // asset() memakai host yang sedang dibuka, jadi tidak tergantung APP_URL.
        return $this->image ? asset('storage/'.$this->image) : null;
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function customizationGroups(): BelongsToMany
    {
        return $this->belongsToMany(
            CustomizationGroup::class,
            'product_customization_groups',
            'product_id',
            'customization_group_id'
        )->withPivot('sort_order')->withTimestamps();
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
