<?php

namespace App\Actions;

use App\Models\Raffle;
use App\Models\Ticket;

class ReleaseTicketReservations
{
    public function releaseExpired(Raffle $raffle): int
    {
        return Ticket::query()
            ->where('raffle_id', $raffle->id)
            ->whereNotNull('reservation_token')
            ->where('reserved_until', '<=', now())
            ->update([
                'reservation_token' => null,
                'reserved_until' => null,
            ]);
    }

    public function releaseForCustomer(Raffle $raffle, string $reservationToken): int
    {
        return Ticket::query()
            ->where('raffle_id', $raffle->id)
            ->where('reservation_token', $reservationToken)
            ->update([
                'reservation_token' => null,
                'reserved_until' => null,
            ]);
    }

    public function releaseTicket(Ticket $ticket, string $reservationToken): int
    {
        return Ticket::query()
            ->whereKey($ticket->id)
            ->where('reservation_token', $reservationToken)
            ->update([
                'reservation_token' => null,
                'reserved_until' => null,
            ]);
    }
}
