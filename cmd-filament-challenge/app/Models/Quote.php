<?php

namespace App\Models;

use App\Enums\QuoteStatus;
use App\Enums\ServiceType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'service',
        'booking_date',
        'duration',
        'notes',
        'status',
        'estimated_price_cents',
        'final_price_cents',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'service' => ServiceType::class,
            'status' => QuoteStatus::class,
            'booking_date' => 'datetime',
            'duration' => 'decimal:2',
        ];
    }

    public function calculateEstimatedPrice(): int
    {
        return (int) ($this->service->hourlyRateCents() * (float) $this->duration);
    }

    public function getEstimatedPriceAttribute(): int
    {
        return $this->estimated_price_cents ?? $this->calculateEstimatedPrice();
    }

    public function getFinalPriceAttribute(): int
    {
        return $this->final_price_cents ?? $this->estimated_price;
    }

    public function getFormattedEstimatedPriceAttribute(): string
    {
        return '$' . number_format($this->estimated_price / 100, 2);
    }

    public function getFormattedFinalPriceAttribute(): string
    {
        return '$' . number_format($this->final_price / 100, 2);
    }

    public function canApprove(): bool
    {
        return $this->status === QuoteStatus::PENDING;
    }

    public function canReject(): bool
    {
        return $this->status === QuoteStatus::PENDING;
    }

    public function canSchedule(): bool
    {
        return $this->status === QuoteStatus::APPROVED;
    }

    public function canInvoice(): bool
    {
        return $this->status === QuoteStatus::SCHEDULED;
    }

    protected static function booted(): void
    {
        static::creating(function (Quote $quote) {
            if ($quote->estimated_price_cents === null) {
                $quote->estimated_price_cents = $quote->calculateEstimatedPrice();
            }
        });
    }
}
