<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'payment_reference',
        'payment_method',
        'amount',
        'status',
        'snap_token',
        'payment_url',
        'payload',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'payload' => 'array',
            'paid_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function isSuccess(): bool
    {
        return in_array($this->status, ['settlement', 'success']);
    }

    public function getFormattedAmountAttribute(): string
    {
        if ($this->amount === 0) {
            return 'Gratis';
        }
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }
}
