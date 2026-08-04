<?php

namespace App\Models;

use Database\Factories\WasteTypeFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WasteType extends Model
{
    /** @use HasFactory<WasteTypeFactory> */
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'category',
        'buying_price',
        'unit',
        'is_active',
    ];

    protected $attributes = [
        'unit' => 'Kg',
        'is_active' => true,
    ];

    protected function casts(): array
    {
        return [
            'buying_price' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function transactionItems(): HasMany
    {
        return $this->hasMany(WasteTransactionItem::class);
    }
}
