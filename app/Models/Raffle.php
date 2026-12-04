<?php

namespace App\Models;

use App\RaffleTheme;
use Database\Factories\RaffleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property Carbon $draw_date
 * @property string $prize
 * @property array<int, string>|null $prize_images
 * @property string $ticket_price
 * @property int $ticket_count
 * @property bool $is_active
 * @property string $theme_color
 * @property string|null $winning_number
 * @property Carbon|null $winner_published_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection<int, Ticket> $tickets
 * @property-read Collection<int, TicketPackage> $ticketPackages
 */
#[Fillable(['name', 'draw_date', 'prize', 'prize_images', 'ticket_price', 'ticket_count', 'is_active', 'theme_color', 'winning_number', 'winner_published_at'])]
class Raffle extends Model
{
    /** @use HasFactory<RaffleFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'draw_date' => 'date',
            'prize_images' => 'array',
            'ticket_price' => 'decimal:2',
            'is_active' => 'boolean',
            'winner_published_at' => 'datetime',
        ];
    }

    public function theme(): RaffleTheme
    {
        return RaffleTheme::tryFrom($this->theme_color) ?? RaffleTheme::Red;
    }

    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function availableTickets(): HasMany
    {
        return $this->hasMany(Ticket::class)->whereNull('purchase_id');
    }

    public function soldTickets(): HasMany
    {
        return $this->hasMany(Ticket::class)->whereNotNull('purchase_id');
    }

    public function winningTicket(): ?Ticket
    {
        if ($this->winning_number === null) {
            return null;
        }

        return $this->soldTickets()
            ->with('purchase.customer')
            ->where('number', $this->winning_number)
            ->first();
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    /**
     * @return HasMany<TicketPackage, $this>
     */
    public function ticketPackages(): HasMany
    {
        return $this->hasMany(TicketPackage::class);
    }

    /**
     * @return HasMany<TicketPackage, $this>
     */
    public function activeTicketPackages(): HasMany
    {
        return $this->hasMany(TicketPackage::class)->where('is_active', true);
    }
}
