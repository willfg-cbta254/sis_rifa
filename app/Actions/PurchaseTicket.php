<?php

namespace App\Actions;

use App\Models\Purchase;
use App\Models\Raffle;
use App\Models\Ticket;
use App\PaymentMethod;

class PurchaseTicket
{
    public function __construct(private PurchaseTickets $purchaseTickets) {}

    /**
     * @param  array{full_name: string, address: string, phone: string, state: string}  $customerData
     */
    public function handle(Raffle $raffle, Ticket $ticket, array $customerData, PaymentMethod $paymentMethod, ?string $reservationToken = null, ?string $paymentReceiptPath = null): Purchase
    {
        return $this->purchaseTickets->handle(
            $raffle,
            [$ticket->id],
            $customerData,
            $paymentMethod,
            $reservationToken,
            $paymentReceiptPath,
        );
    }
}
