<?php

use App\Actions\PurchaseTicket;
use App\CustomerState;
use App\Models\Raffle;
use App\Models\Ticket;
use App\PaymentMethod;
use Illuminate\Validation\ValidationException;

it('rejects a sold ticket without creating another purchase', function () {
    $raffle = Raffle::factory()->create(['ticket_price' => '100.00']);
    $ticket = Ticket::factory()->for($raffle)->create(['number' => '00001']);

    app(PurchaseTicket::class)->handle(
        $raffle,
        $ticket,
        [
            'full_name' => 'Ana Torres',
            'address' => 'Calle 12 #34, Centro',
            'phone' => '5512345678',
            'state' => CustomerState::Jalisco->value,
        ],
        PaymentMethod::CreditCard,
    );

    expect(fn () => app(PurchaseTicket::class)->handle(
        $raffle,
        $ticket,
        [
            'full_name' => 'Carlos Ruiz',
            'address' => 'Av. Reforma #56, Roma',
            'phone' => '5587654321',
            'state' => CustomerState::MexicoCity->value,
        ],
        PaymentMethod::DebitCard,
    ))->toThrow(ValidationException::class, 'Este boleto ya fue comprado. Elige otro número.');

    $this->assertDatabaseCount('customers', 1);
    $this->assertDatabaseCount('purchases', 1);
});

it('rejects purchases from an inactive raffle', function () {
    $raffle = Raffle::factory()->inactive()->create();
    $ticket = Ticket::factory()->for($raffle)->create(['number' => '00001']);

    expect(fn () => app(PurchaseTicket::class)->handle(
        $raffle,
        $ticket,
        [
            'full_name' => 'Ana Torres',
            'address' => 'Calle 12 #34, Centro',
            'phone' => '5512345678',
            'state' => CustomerState::Jalisco->value,
        ],
        PaymentMethod::CreditCard,
    ))->toThrow(ValidationException::class, 'La rifa ya no está activa.');

    $this->assertDatabaseCount('customers', 0);
    $this->assertDatabaseCount('purchases', 0);
});

it('does not sell a ticket belonging to another raffle', function () {
    $selectedRaffle = Raffle::factory()->create();
    $otherRaffle = Raffle::factory()->create();
    $ticket = Ticket::factory()->for($otherRaffle)->create(['number' => '00001']);

    expect(fn () => app(PurchaseTicket::class)->handle(
        $selectedRaffle,
        $ticket,
        [
            'full_name' => 'Ana Torres',
            'address' => 'Calle 12 #34, Centro',
            'phone' => '5512345678',
            'state' => CustomerState::Jalisco->value,
        ],
        PaymentMethod::CreditCard,
    ))->toThrow(ValidationException::class, 'Este boleto ya fue comprado. Elige otro número.');

    $this->assertDatabaseCount('customers', 0);
    $this->assertDatabaseCount('purchases', 0);
});

it('rejects a ticket reserved by another customer', function () {
    $raffle = Raffle::factory()->create();
    $ticket = Ticket::factory()->for($raffle)->create([
        'number' => '00001',
        'reservation_token' => 'other-customer-token',
        'reserved_until' => now()->addMinutes(15),
    ]);

    expect(fn () => app(PurchaseTicket::class)->handle(
        $raffle,
        $ticket,
        [
            'full_name' => 'Ana Torres',
            'address' => 'Calle 12 #34, Centro',
            'phone' => '5512345678',
            'state' => CustomerState::Jalisco->value,
        ],
        PaymentMethod::CreditCard,
        'my-reservation-token',
    ))->toThrow(ValidationException::class, 'Este número está apartado por otra persona. Elige otro número.');

    $this->assertDatabaseCount('customers', 0);
    $this->assertDatabaseCount('purchases', 0);
});

it('stores the customer state and clears the matching reservation after purchase', function () {
    $raffle = Raffle::factory()->create(['ticket_price' => '100.00']);
    $ticket = Ticket::factory()->for($raffle)->create([
        'number' => '00001',
        'reservation_token' => 'my-reservation-token',
        'reserved_until' => now()->addMinutes(15),
    ]);

    $purchase = app(PurchaseTicket::class)->handle(
        $raffle,
        $ticket,
        [
            'full_name' => 'Ana Torres',
            'address' => 'Calle 12 #34, Centro',
            'phone' => '5512345678',
            'state' => CustomerState::NuevoLeon->value,
        ],
        PaymentMethod::DebitCard,
        'my-reservation-token',
    );

    $this->assertDatabaseHas('customers', [
        'full_name' => 'Ana Torres',
        'state' => CustomerState::NuevoLeon->value,
    ]);
    $this->assertDatabaseHas('tickets', [
        'id' => $ticket->id,
        'purchase_id' => $purchase->id,
        'reservation_token' => null,
        'reserved_until' => null,
    ]);
});
