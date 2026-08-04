<?php

namespace App\Models;

use Database\Factories\WasteTransactionItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WasteTransactionItem extends Model
{
    /** @use HasFactory<WasteTransactionItemFactory> */
    use HasFactory;

    protected $fillable = [
        'waste_transaction_id',
        'waste_type_id',
        'weight',
        'unit_price',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'weight' => 'decimal:2',
            'unit_price' => 'integer',
            'subtotal' => 'integer',
        ];
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(WasteTransaction::class, 'waste_transaction_id');
    }

    public function wasteType(): BelongsTo
    {
        return $this->belongsTo(WasteType::class);
    }
}
