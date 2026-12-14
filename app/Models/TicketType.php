<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TicketType extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'name',
        'description',
        'price',
        'quota',
        'remaining_quota',
        'max_tickets_per_order',
        'is_active',
        'sales_start',
        'sales_end',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'quota' => 'integer',
            'remaining_quota' => 'integer',
            'max_tickets_per_order' => 'integer',
            'is_active' => 'boolean',
            'sales_start' => 'datetime',
            'sales_end' => 'datetime',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function isAvailable(): bool
    {
        if (!$this->is_active || $this->remaining_quota <= 0) {
            return false;
        }

        $now = now();
        if ($this->sales_start && $now->lt($this->sales_start)) {
            return false;
        }
        if ($this->sales_end && $now->gt($this->sales_end)) {
            return false;
        }

        return true;
    }

    public function isFree(): bool
    {
        return $this->price === 0;
    }

    public function getFormattedPriceAttribute(): string
    {
        if ($this->price === 0) {
            return 'Gratis';
        }
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }
}
