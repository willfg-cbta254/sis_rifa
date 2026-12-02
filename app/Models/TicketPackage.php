<?php

namespace App\Models;

use Database\Factories\TicketPackageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $raffle_id
 * @property string $name
 * @property int $quantity
 * @property string $price
 * @property bool $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Raffle $raffle
 */
#[Fillable(['raffle_id', 'name', 'quantity', 'min_quantity', 'max_quantity', 'price', 'is_active'])]
class TicketPackage extends Model
{
    /** @use HasFactory<TicketPackageFactory> */
    use HasFactory;

    public const DEFAULT_MIN_QUANTITY = 2;

    public const MAX_QUANTITY = 1000;

    public const DEFAULT_MAX_QUANTITY = 1000;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
            'min_quantity' => 'integer',
            'max_quantity' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Raffle, $this>
     */
    public function raffle(): BelongsTo
    {
        return $this->belongsTo(Raffle::class);
    }
}
