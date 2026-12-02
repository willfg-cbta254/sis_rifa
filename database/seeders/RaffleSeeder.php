<?php

namespace Database\Seeders;

use App\Actions\PurchaseTicket;
use App\Actions\SyncRaffleTickets;
use App\Models\Raffle;
use App\PaymentMethod;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RaffleSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $raffle = Raffle::query()->updateOrCreate(
            ['name' => 'Sorteo Nacional de Noviembre'],
            [
                'draw_date' => now()->addDays(15)->toDateString(),
                'prize' => 'Bono de $50,000',
                'ticket_price' => '150.00',
                'ticket_count' => 100,
                'is_active' => true,
            ],
        );

        app(SyncRaffleTickets::class)->handle($raffle);

        $raffle->ticketPackages()->updateOrCreate(
            ['min_quantity' => 3, 'max_quantity' => 5],
            [
                'name' => 'Paquete de 3-5 boletos',
                'quantity' => 4,  // Default quantity when using range
                'price' => '600.00',
                'is_active' => true,
            ],
        );

        if ($raffle->purchases()->doesntExist()) {
            $demoPurchases = [
                ['full_name' => 'Ana Torres', 'address' => 'Calle 12 #34, Centro', 'phone' => '5512345678', 'method' => PaymentMethod::CreditCard],
                ['full_name' => 'Carlos Ruiz', 'address' => 'Av. Reforma #56, Roma', 'phone' => '5587654321', 'method' => PaymentMethod::DebitCard],
                ['full_name' => 'María López', 'address' => 'Calle 8 #19, Del Valle', 'phone' => '5544556677', 'method' => PaymentMethod::CreditCard],
            ];

            foreach ($demoPurchases as $demoPurchase) {
                $ticket = $raffle->availableTickets()->orderBy('number')->first();

                if ($ticket === null) {
                    break;
                }

                app(PurchaseTicket::class)->handle(
                    $raffle,
                    $ticket,
                    [
                        'full_name' => $demoPurchase['full_name'],
                        'address' => $demoPurchase['address'],
                        'phone' => $demoPurchase['phone'],
                    ],
                    $demoPurchase['method'],
                );
            }
        }
    }
}
