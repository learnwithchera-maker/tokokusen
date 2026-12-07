<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'transaction_code',
    'order_id',
    'type',
    'category',
    'description',
    'amount',
    'transaction_date',
    'payment_method',
    'created_by',
])]
class FinancialTransaction extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'transaction_date' => 'date',
        ];
    }

    /**
     * Generate a unique financial transaction code like KEU-261207-4X9AB.
     */
    public static function generateTransactionCode(): string
    {
        do {
            $code = 'KEU-'.now()->format('ymd').'-'.Str::upper(Str::random(5));
        } while (self::where('transaction_code', $code)->exists());

        return $code;
    }

    /**
     * Get the related order if applicable.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the user who recorded this transaction.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Format amount in Rupiah.
     */
    public function getFormattedAmountAttribute(): string
    {
        return 'Rp '.number_format($this->amount, 0, ',', '.');
    }
}
