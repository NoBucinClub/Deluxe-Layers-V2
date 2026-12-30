<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomizationGroup extends Model
{
    protected $fillable = [
        'name', 'description', 'selection_type', 'is_required',
        'min_select', 'max_select', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_required' => 'boolean',
            'min_select' => 'integer',
            'max_select' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function options(): HasMany
    {
        return $this->hasMany(CustomizationOption::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(
            Product::class,
            'product_customization_groups',
            'customization_group_id',
            'product_id'
        )->withPivot('sort_order')->withTimestamps();
    }
}
