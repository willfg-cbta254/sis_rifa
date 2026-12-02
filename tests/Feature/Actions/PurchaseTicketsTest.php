<?php

use App\Actions\PurchaseTickets;
use App\Actions\SyncRaffleTickets;
use App\CustomerState;
use App\Models\Raffle;
use App\Models\TicketPackage;
use App\PaymentMethod;
use Illuminate\Validation\ValidationException;

it('buys several tickets in one purchase and sums the individual price', function () {
    $raffle = Raffle::factory()->create(['ticket_count' => 5, 'ticket_price' => '100.00']);
    app(SyncRaffleTickets::class)->handle($raffle);

    $ticketIds = $raffle->tickets()->orderBy('number')->limit(3)->pluck('id')->all();

    $purchase = app(PurchaseTickets::class)->handle(
        $raffle,
        $ticketIds,
        [
            'full_name' => 'Ana Torres',
            'address' => 'Calle 12 #34, Centro',
            'phone' => '5512345678',
            'state' => CustomerState::Jalisco->value,
        ],
        PaymentMethod::CreditCard,
    );

    expect((float) $purchase->amount)->toBe(300.0)
        ->and($purchase->tickets()->count())->toBe(3);

    $this->assertDatabaseCount('customers', 1);
    $this->assertDatabaseCount('purchases', 1);
});

it('charges the package price when the selected quantity matches an active package', function () {
    $raffle = Raffle::factory()->create(['ticket_count' => 5, 'ticket_price' => '100.00']);
    app(SyncRaffleTickets::class)->handle($raffle);

    TicketPackage::factory()->for($raffle)->create([
        'min_quantity' => 3,
        'max_quantity' => 3,
        'quantity' => 3,
        'price' => '250.00',
    ]);

    $ticketIds = $raffle->tickets()->orderBy('number')->limit(3)->pluck('id')->all();

    $purchase = app(PurchaseTickets::class)->handle(
        $raffle,
        $ticketIds,
        [
            'full_name' => 'Ana Torres',
            'address' => 'Calle 12 #34, Centro',
            'phone' => '5512345678',
            'state' => CustomerState::Jalisco->value,
        ],
        PaymentMethod::DebitCard,
    );

    expect((float) $purchase->amount)->toBe(250.0)
        ->and($purchase->tickets()->count())->toBe(3);
});

it('ignores inactive packages when calculating the total', function () {
    $raffle = Raffle::factory()->create(['ticket_count' => 5, 'ticket_price' => '100.00']);
    app(SyncRaffleTickets::class)->handle($raffle);

    TicketPackage::factory()->for($raffle)->inactive()->create([
        'quantity' => 2,
        'price' => '50.00',
    ]);

    $ticketIds = $raffle->tickets()->orderBy('number')->limit(2)->pluck('id')->all();

    $purchase = app(PurchaseTickets::class)->handle(
        $raffle,
        $ticketIds,
        [
            'full_name' => 'Ana Torres',
            'address' => 'Calle 12 #34, Centro',
            'phone' => '5512345678',
            'state' => CustomerState::Jalisco->value,
        ],
        PaymentMethod::CreditCard,
    );

    expect((float) $purchase->amount)->toBe(200.0);
});

it('rejects an empty selection', function () {
    $raffle = Raffle::factory()->create();

    expect(fn () => app(PurchaseTickets::class)->handle(
        $raffle,
        [],
        [
            'full_name' => 'Ana Torres',
            'address' => 'Calle 12 #34, Centro',
            'phone' => '5512345678',
            'state' => CustomerState::Jalisco->value,
        ],
        PaymentMethod::CreditCard,
    ))->toThrow(ValidationException::class, 'Selecciona al menos un número para comprar.');

    $this->assertDatabaseCount('purchases', 0);
});

it('rejects a selection containing a ticket reserved by another customer', function () {
    $raffle = Raffle::factory()->create(['ticket_count' => 3, 'ticket_price' => '100.00']);
    app(SyncRaffleTickets::class)->handle($raffle);

    $tickets = $raffle->tickets()->orderBy('number')->limit(2)->get();
    $tickets[1]->update([
        'reservation_token' => 'other-customer-token',
        'reserved_until' => now()->addMinutes(15),
    ]);

    expect(fn () => app(PurchaseTickets::class)->handle(
        $raffle,
        $tickets->pluck('id')->all(),
        [
            'full_name' => 'Ana Torres',
            'address' => 'Calle 12 #34, Centro',
            'phone' => '5512345678',
            'state' => CustomerState::Jalisco->value,
        ],
        PaymentMethod::CreditCard,
        'my-reservation-token',
    ))->toThrow(ValidationException::class, 'Estos números están apartados por otra persona: 00002. Elige otros números.');

    $this->assertDatabaseCount('customers', 0);
    $this->assertDatabaseCount('purchases', 0);
});
