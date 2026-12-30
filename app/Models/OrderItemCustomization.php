<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItemCustomization extends Model
{
    protected $fillable = [
        'order_item_id', 'customization_option_id',
        'group_name', 'option_name', 'extra_price',
    ];

    protected function casts(): array
    {
        return ['extra_price' => 'decimal:2'];
    }

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function option(): BelongsTo
    {
        return $this->belongsTo(CustomizationOption::class, 'customization_option_id');
    }
}
