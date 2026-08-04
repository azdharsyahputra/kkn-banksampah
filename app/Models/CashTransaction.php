<?php

namespace App\Models;

use Database\Factories\CashTransactionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CashTransaction extends Model
{
    /** @use HasFactory<CashTransactionFactory> */
    use HasFactory;

    protected $fillable = [
        'transaction_code',
        'description',
        'category',
        'type',
        'amount',
        'transaction_date',
        'waste_transaction_id',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'transaction_date' => 'date',
        ];
    }

    public function wasteTransaction(): BelongsTo
    {
        return $this->belongsTo(WasteTransaction::class);
    }
}
