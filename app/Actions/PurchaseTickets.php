<?php

namespace App\Actions;

use App\Models\Customer;
use App\Models\Purchase;
use App\Models\Raffle;
use App\Models\Ticket;
use App\Models\TicketPackage;
use App\PaymentMethod;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PurchaseTickets
{
    public const MAX_TICKETS = TicketPackage::DEFAULT_MAX_QUANTITY;

    /**
     * @param  array<int, int>  $ticketIds
     * @param  array{full_name: string, address: string, phone: string, state: string}  $customerData
     */
    public function handle(Raffle $raffle, array $ticketIds, array $customerData, PaymentMethod $paymentMethod, ?string $reservationToken = null, ?string $paymentReceiptPath = null): Purchase
    {
        $ticketIds = array_values(array_unique(array_map('intval', $ticketIds)));

        if ($ticketIds === []) {
            throw ValidationException::withMessages([
                'tickets' => 'Selecciona al menos un número para comprar.',
            ]);
        }

        if (count($ticketIds) > self::MAX_TICKETS) {
            throw ValidationException::withMessages([
                'tickets' => 'Puedes comprar hasta '.self::MAX_TICKETS.' números por compra.',
            ]);
        }

        return DB::transaction(function () use ($raffle, $ticketIds, $customerData, $paymentMethod, $reservationToken, $paymentReceiptPath): Purchase {
            $lockedRaffle = Raffle::query()
                ->whereKey($raffle->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $lockedRaffle->is_active) {
                throw ValidationException::withMessages([
                    'tickets' => 'La rifa ya no está activa.',
                ]);
            }

            $lockedTickets = Ticket::query()
                ->where('raffle_id', $lockedRaffle->id)
                ->whereIn('id', $ticketIds)
                ->whereNull('purchase_id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $requestedCount = count($ticketIds);

            if ($lockedTickets->count() !== $requestedCount) {
                $missingIds = array_diff($ticketIds, $lockedTickets->modelKeys());
                $unavailableNumbers = Ticket::query()
                    ->whereIn('id', $missingIds)
                    ->pluck('number')
                    ->all();

                throw ValidationException::withMessages([
                    'tickets' => match (true) {
                        $requestedCount === 1 => 'Este boleto ya fue comprado. Elige otro número.',
                        $unavailableNumbers === [] => 'Algunos de los números seleccionados ya no están disponibles. Elige otros números.',
                        default => 'Estos números ya no están disponibles: '.implode(', ', $unavailableNumbers).'. Elige otros números.',
                    },
                ]);
            }

            $reservedByOthers = $lockedTickets->filter(
                fn (Ticket $ticket): bool => $ticket->isReservedByOther($reservationToken ?? ''),
            );

            if ($reservedByOthers->isNotEmpty()) {
                throw ValidationException::withMessages([
                    'tickets' => $requestedCount === 1
                        ? 'Este número está apartado por otra persona. Elige otro número.'
                        : 'Estos números están apartados por otra persona: '.$reservedByOthers->pluck('number')->implode(', ').'. Elige otros números.',
                ]);
            }

            $customer = Customer::query()->create($customerData);

            $purchase = Purchase::query()->create([
                'raffle_id' => $lockedRaffle->id,
                'customer_id' => $customer->id,
                'payment_method' => $paymentMethod,
                'payment_receipt_path' => $paymentReceiptPath,
                'amount' => $this->priceFor($lockedRaffle, $requestedCount),
                'paid_at' => now(),
            ]);

            Ticket::query()
                ->whereIn('id', $lockedTickets->modelKeys())
                ->update([
                    'purchase_id' => $purchase->id,
                    'reservation_token' => null,
                    'reserved_until' => null,
                    'sold_at' => $purchase->paid_at,
                ]);

            return $purchase;
        });
    }

    private function priceFor(Raffle $raffle, int $ticketCount): string
    {
        $package = TicketPackage::query()
            ->where('raffle_id', $raffle->id)
            ->where('is_active', true)
            ->where(function ($query) use ($ticketCount) {
                $query->where('min_quantity', '<=', $ticketCount)
                    ->where('max_quantity', '>=', $ticketCount);
            })
            ->first();

        if ($package !== null) {
            return $package->price;
        }

        return number_format((float) $raffle->ticket_price * $ticketCount, 2, '.', '');
    }
}
