<?php

namespace App\Models;

use Database\Factories\TicketFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $raffle_id
 * @property int|null $purchase_id
 * @property string $number
 * @property string|null $reservation_token
 * @property Carbon|null $reserved_until
 * @property Carbon|null $sold_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Raffle $raffle
 * @property-read Purchase|null $purchase
 */
#[Fillable(['raffle_id', 'purchase_id', 'number', 'reservation_token', 'reserved_until', 'sold_at'])]
class Ticket extends Model
{
    /** @use HasFactory<TicketFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'reserved_until' => 'datetime',
            'sold_at' => 'datetime',
        ];
    }

    #[Scope]
    protected function available(Builder $query): Builder
    {
        return $query
            ->whereNull('purchase_id')
            ->where(function (Builder $query): Builder {
                return $query
                    ->whereNull('reserved_until')
                    ->orWhere('reserved_until', '<=', now());
            });
    }

    public function raffle(): BelongsTo
    {
        return $this->belongsTo(Raffle::class);
    }

    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class);
    }

    public function isSold(): bool
    {
        return $this->purchase_id !== null;
    }

    public function isReserved(): bool
    {
        return $this->reserved_until?->isFuture() ?? false;
    }

    public function isReservedBy(string $reservationToken): bool
    {
        return $this->isReserved() && $this->reservation_token === $reservationToken;
    }

    public function isReservedByOther(string $reservationToken): bool
    {
        return $this->isReserved() && $this->reservation_token !== $reservationToken;
    }
}
