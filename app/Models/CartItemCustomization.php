<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItemCustomization extends Model
{
    protected $fillable = ['cart_item_id', 'customization_option_id'];

    public function cartItem(): BelongsTo
    {
        return $this->belongsTo(CartItem::class);
    }

    public function option(): BelongsTo
    {
        return $this->belongsTo(CustomizationOption::class, 'customization_option_id');
    }
}
