<?php

namespace App\Actions;

use App\Models\Raffle;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReserveTickets
{
    public function __construct(private ReleaseTicketReservations $releaseTicketReservations) {}

    /**
     * @param  array<int, string>  $numbers
     * @return Collection<int, Ticket>
     */
    public function handle(Raffle $raffle, array $numbers, string $reservationToken, int $minutes = 15): Collection
    {
        $this->releaseTicketReservations->releaseExpired($raffle);

        return DB::transaction(function () use ($raffle, $numbers, $reservationToken, $minutes): Collection {
            $lockedRaffle = Raffle::query()
                ->whereKey($raffle->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $lockedRaffle->is_active) {
                throw ValidationException::withMessages([
                    'reservationNumbers' => 'La rifa ya no está activa.',
                ]);
            }

            $lockedTickets = Ticket::query()
                ->where('raffle_id', $lockedRaffle->id)
                ->whereIn('number', $numbers)
                ->whereNull('purchase_id')
                ->lockForUpdate()
                ->get()
                ->keyBy('number');

            $unavailableNumbers = [];

            foreach ($numbers as $number) {
                $ticket = $lockedTickets->get($number);

                if ($ticket === null || $ticket->isReservedByOther($reservationToken)) {
                    $unavailableNumbers[] = $number;
                }
            }

            if ($unavailableNumbers !== []) {
                throw ValidationException::withMessages([
                    'reservationNumbers' => 'Estos números ya no están disponibles: '.implode(', ', $unavailableNumbers).'.',
                ]);
            }

            $reservedUntil = now()->addMinutes($minutes);

            Ticket::query()
                ->whereIn('id', $lockedTickets->modelKeys())
                ->update([
                    'reservation_token' => $reservationToken,
                    'reserved_until' => $reservedUntil,
                ]);

            return $lockedTickets->values();
        });
    }
}
