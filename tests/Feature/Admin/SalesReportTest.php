<?php

use App\Actions\PurchaseTicket;
use App\Actions\PurchaseTickets;
use App\Actions\SyncRaffleTickets;
use App\CustomerState;
use App\Livewire\Admin\SalesReport;
use App\Models\Raffle;
use App\Models\Ticket;
use App\Models\User;
use App\PaymentMethod;
use Livewire\Livewire;

it('shows paid customers, ticket numbers, and payment totals', function () {
    $raffle = Raffle::factory()->create([
        'name' => 'Sorteo Principal',
        'ticket_count' => 2,
        'ticket_price' => '100.00',
    ]);
    app(SyncRaffleTickets::class)->handle($raffle);

    [$firstTicket, $secondTicket] = $raffle->tickets()->orderBy('number')->get()->all();

    $firstPurchase = app(PurchaseTicket::class)->handle(
        $raffle,
        $firstTicket,
        [
            'full_name' => 'Ana Torres',
            'address' => 'Calle 12 #34, Centro',
            'phone' => '5512345678',
            'state' => CustomerState::Jalisco->value,
        ],
        PaymentMethod::CreditCard,
    );
    $secondPurchase = app(PurchaseTicket::class)->handle(
        $raffle,
        $secondTicket,
        [
            'full_name' => 'Carlos Ruiz',
            'address' => 'Av. Reforma #56, Roma',
            'phone' => '5587654321',
            'state' => CustomerState::MexicoCity->value,
        ],
        PaymentMethod::DebitCard,
    );

    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test(SalesReport::class)
        ->assertStatus(200)
        ->assertSee('Ana Torres')
        ->assertSee('Carlos Ruiz')
        ->assertSee('Ver 1')
        ->assertDontSee('00001')
        ->call('openTicketsModal', $firstPurchase->id)
        ->assertSee('00001')
        ->call('closeTicketsModal')
        ->assertDontSee('00001')
        ->call('openTicketsModal', $secondPurchase->id)
        ->assertSee('00002')
        ->assertDontSee('00001')
        ->assertSee('Tarjeta de crédito')
        ->assertSee('Tarjeta de débito')
        ->assertSee('$200.00 MXN')
        ->assertSee('2 boletos vendidos');
});

it('shows purchased ticket numbers in a paginated modal', function () {
    $raffle = Raffle::factory()->create([
        'ticket_count' => 12,
        'ticket_price' => '100.00',
        'is_active' => true,
    ]);
    app(SyncRaffleTickets::class)->handle($raffle);

    $purchase = app(PurchaseTickets::class)->handle(
        $raffle,
        $raffle->tickets()->orderBy('number')->pluck('id')->all(),
        [
            'full_name' => 'Cliente con doce boletos',
            'address' => 'Calle 1',
            'phone' => '5512345678',
            'state' => CustomerState::Jalisco->value,
        ],
        PaymentMethod::CreditCard,
    );

    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test(SalesReport::class)
        ->assertSee('Cliente con doce boletos')
        ->assertSee('Ver 12')
        ->assertDontSee('00001')
        ->call('openTicketsModal', $purchase->id)
        ->assertSet('showTicketsModal', true)
        ->assertSee('Página 1 de 2')
        ->assertSee('00001')
        ->assertSee('00010')
        ->assertDontSee('00011')
        ->assertDontSee('00012')
        ->call('nextTicketPage')
        ->assertSee('Página 2 de 2')
        ->assertSee('00011')
        ->assertSee('00012')
        ->assertDontSee('00001')
        ->call('previousTicketPage')
        ->assertSee('Página 1 de 2')
        ->assertSee('00001')
        ->call('closeTicketsModal')
        ->assertSet('showTicketsModal', false)
        ->assertDontSee('00011');
});

it('filters purchases by payment method', function () {
    $raffle = Raffle::factory()->create([
        'ticket_count' => 2,
        'ticket_price' => '100.00',
    ]);
    app(SyncRaffleTickets::class)->handle($raffle);

    [$firstTicket, $secondTicket] = $raffle->tickets()->orderBy('number')->get()->all();

    app(PurchaseTicket::class)->handle(
        $raffle,
        $firstTicket,
        [
            'full_name' => 'Ana Torres',
            'address' => 'Calle 12 #34, Centro',
            'phone' => '5512345678',
            'state' => CustomerState::Jalisco->value,
        ],
        PaymentMethod::CreditCard,
    );
    app(PurchaseTicket::class)->handle(
        $raffle,
        $secondTicket,
        [
            'full_name' => 'Carlos Ruiz',
            'address' => 'Av. Reforma #56, Roma',
            'phone' => '5587654321',
            'state' => CustomerState::MexicoCity->value,
        ],
        PaymentMethod::DebitCard,
    );

    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test(SalesReport::class)
        ->set('paymentMethodFilter', PaymentMethod::DebitCard->value)
        ->assertSee('Carlos Ruiz')
        ->assertDontSee('Ana Torres')
        ->assertViewHas('totalAmount', 100.0)
        ->assertViewHas('totalTickets', 1);
});

it('filters purchases by raffle', function () {
    $firstRaffle = Raffle::factory()->create([
        'name' => 'Sorteo Uno',
        'ticket_price' => '50.00',
    ]);
    $secondRaffle = Raffle::factory()->create([
        'name' => 'Sorteo Dos',
        'ticket_price' => '75.00',
    ]);

    $firstTicket = Ticket::factory()->for($firstRaffle)->create(['number' => '00001']);
    $secondTicket = Ticket::factory()->for($secondRaffle)->create(['number' => '00001']);

    app(PurchaseTicket::class)->handle(
        $firstRaffle,
        $firstTicket,
        [
            'full_name' => 'Cliente Uno',
            'address' => 'Calle Uno 1',
            'phone' => '5511111111',
            'state' => CustomerState::Puebla->value,
        ],
        PaymentMethod::CreditCard,
    );
    app(PurchaseTicket::class)->handle(
        $secondRaffle,
        $secondTicket,
        [
            'full_name' => 'Cliente Dos',
            'address' => 'Calle Dos 2',
            'phone' => '5522222222',
            'state' => CustomerState::Veracruz->value,
        ],
        PaymentMethod::DebitCard,
    );

    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test(SalesReport::class)
        ->set('raffleFilter', (string) $secondRaffle->id)
        ->assertSee('Cliente Dos')
        ->assertDontSee('Cliente Uno')
        ->assertViewHas('totalAmount', 75.0)
        ->assertViewHas('totalTickets', 1);
});

it('escapes dangerous customer input in the sales report', function () {
    $raffle = Raffle::factory()->create(['ticket_count' => 1]);
    app(SyncRaffleTickets::class)->handle($raffle);

    $ticket = $raffle->tickets()->firstOrFail();
    $maliciousInput = '<script>alert("xss")</script>';

    app(PurchaseTicket::class)->handle(
        $raffle,
        $ticket,
        [
            'full_name' => $maliciousInput,
            'address' => $maliciousInput,
            'phone' => $maliciousInput,
            'state' => CustomerState::Jalisco->value,
        ],
        PaymentMethod::CreditCard,
    );

    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test(SalesReport::class)
        ->assertSeeHtml('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;')
        ->assertDontSeeHtml($maliciousInput);
});
