<?php

namespace App\Actions;

use App\Models\Raffle;
use App\Models\Ticket;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SyncRaffleTickets
{
    public function handle(Raffle $raffle): void
    {
        DB::transaction(function () use ($raffle): void {
            $lockedRaffle = Raffle::query()
                ->whereKey($raffle->id)
                ->lockForUpdate()
                ->firstOrFail();

            $ticketCount = $lockedRaffle->ticket_count;
            $lastSoldNumber = Ticket::query()
                ->where('raffle_id', $lockedRaffle->id)
                ->whereNotNull('purchase_id')
                ->max('number');

            if ($lastSoldNumber !== null && (int) $lastSoldNumber > $ticketCount) {
                throw ValidationException::withMessages([
                    'ticketCount' => 'No puedes reducir los boletos por debajo de los números ya vendidos.',
                ]);
            }

            Ticket::query()
                ->where('raffle_id', $lockedRaffle->id)
                ->whereNull('purchase_id')
                ->where('number', '>', str_pad((string) $ticketCount, 5, '0', STR_PAD_LEFT))
                ->delete();

            $existingNumbers = array_fill_keys(Ticket::query()
                ->where('raffle_id', $lockedRaffle->id)
                ->pluck('number')
                ->all(), true);

            $numbersToCreate = [];

            for ($number = 1; $number <= $ticketCount; $number++) {
                $formattedNumber = str_pad((string) $number, 5, '0', STR_PAD_LEFT);

                if (isset($existingNumbers[$formattedNumber])) {
                    continue;
                }

                $numbersToCreate[] = $formattedNumber;
            }

            $timestamp = now();

            foreach (array_chunk($numbersToCreate, 500) as $numbers) {
                Ticket::query()->insertOrIgnore(array_map(
                    fn (string $number): array => [
                        'raffle_id' => $lockedRaffle->id,
                        'number' => $number,
                        'created_at' => $timestamp,
                        'updated_at' => $timestamp,
                    ],
                    $numbers,
                ));
            }
        });
    }
}
