<?php

use App\Actions\PurchaseTicket;
use App\Actions\SyncRaffleTickets;
use App\CustomerState;
use App\Livewire\TicketShop;
use App\Models\BankAccount;
use App\Models\Customer;
use App\Models\Purchase;
use App\Models\Raffle;
use App\Models\Ticket;
use App\Models\TicketPackage;
use App\PaymentMethod;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

it('shows available and sold ticket numbers for the active raffle', function () {
    $raffle = Raffle::factory()->create([
        'name' => 'Sorteo de prueba',
        'ticket_count' => 3,
        'ticket_price' => '100.00',
    ]);
    app(SyncRaffleTickets::class)->handle($raffle);

    $soldTicket = $raffle->tickets()->orderBy('number')->firstOrFail();

    app(PurchaseTicket::class)->handle(
        $raffle,
        $soldTicket,
        [
            'full_name' => 'Comprador Existente',
            'address' => 'Calle Uno 1',
            'phone' => '5511111111',
            'state' => CustomerState::Jalisco->value,
        ],
        PaymentMethod::CreditCard,
    );

    Livewire::test(TicketShop::class)
        ->assertStatus(200)
        ->assertSee('Sorteo de prueba')
        ->assertSee('00001')
        ->assertSee('00003');
});

it('searches a ticket by number and filters the ticket grid', function () {
    $raffle = Raffle::factory()->create(['ticket_count' => 20]);
    app(SyncRaffleTickets::class)->handle($raffle);

    Livewire::test(TicketShop::class)
        ->set('ticketSearch', '7')
        ->assertSee('00007')
        ->assertSee('1 resultado')
        ->assertDontSee('00008')
        ->call('clearTicketSearch')
        ->assertSet('ticketSearch', '')
        ->assertSee('00008');
});

it('searches a ticket using its full zero-padded number', function () {
    $raffle = Raffle::factory()->create(['ticket_count' => 20]);
    app(SyncRaffleTickets::class)->handle($raffle);

    Livewire::test(TicketShop::class)
        ->set('ticketSearch', '00007')
        ->assertSee('00007')
        ->assertDontSee('00008');
});

it('shows a modal when searching for a sold ticket number', function () {
    $raffle = Raffle::factory()->create(['ticket_count' => 20]);
    app(SyncRaffleTickets::class)->handle($raffle);

    $ticket = $raffle->tickets()->where('number', '00007')->firstOrFail();

    app(PurchaseTicket::class)->handle(
        $raffle,
        $ticket,
        [
            'full_name' => 'Comprador Existente',
            'address' => 'Calle Uno 1',
            'phone' => '5511111111',
            'state' => CustomerState::Jalisco->value,
        ],
        PaymentMethod::CreditCard,
    );

    Livewire::test(TicketShop::class)
        ->set('ticketSearch', '7')
        ->assertSet('showSoldTicketModal', true)
        ->assertSet('soldTicketNumber', '00007')
        ->assertSee('Este boleto ya fue vendido')
        ->assertSee('00007')
        ->call('closeSoldTicketModal')
        ->assertSet('showSoldTicketModal', false)
        ->assertSet('soldTicketNumber', '')
        ->assertRedirect(route('home'));
});

it('does not show the sold ticket modal when searching for an available ticket', function () {
    $raffle = Raffle::factory()->create(['ticket_count' => 20]);
    app(SyncRaffleTickets::class)->handle($raffle);

    Livewire::test(TicketShop::class)
        ->set('ticketSearch', '7')
        ->assertSet('showSoldTicketModal', false)
        ->assertSet('soldTicketNumber', '');
});

it('shows a message when no ticket matches the search', function () {
    $raffle = Raffle::factory()->create(['ticket_count' => 20]);
    app(SyncRaffleTickets::class)->handle($raffle);

    Livewire::test(TicketShop::class)
        ->set('ticketSearch', '99999')
        ->assertSee('No se encontró un boleto con el número "99999"', false)
        ->assertDontSee('00003');
});

it('registers one paid ticket with the customer and payment details', function () {
    Storage::fake('local');

    $raffle = Raffle::factory()->create([
        'ticket_count' => 2,
        'ticket_price' => '150.00',
    ]);
    app(SyncRaffleTickets::class)->handle($raffle);

    $ticket = $raffle->tickets()->orderBy('number')->firstOrFail();

    Livewire::test(TicketShop::class)
        ->call('toggleTicket', $ticket->id)
        ->set([
            'fullName' => 'Ana Torres',
            'address' => 'Calle 12 #34, Centro',
            'phone' => '5512345678',
            'state' => CustomerState::MexicoCity->value,
            'paymentReceipt' => UploadedFile::fake()->image('comprobante.jpg'),
        ])
        ->call('purchase')
        ->assertHasNoErrors('fullName')
        ->assertHasNoErrors('address')
        ->assertHasNoErrors('phone')
        ->assertHasNoErrors('state')
        ->assertSet('showCheckout', false)
        ->assertSet('showPurchaseSuccess', true)
        ->assertSee('Espera un mensaje de WhatsApp confirmando la recepción del pago en máximo 48 hrs.')
        ->assertSet('selectedTicketIds', []);

    $purchase = Purchase::query()->firstOrFail();

    expect($purchase->payment_method)->toBe(PaymentMethod::BankTransfer)
        ->and($purchase->amount)->toBe('150.00')
        ->and($purchase->payment_receipt_path)->toStartWith('receipts/');

    Storage::disk('local')->assertExists($purchase->payment_receipt_path);

    $this->assertModelExists($purchase);
    $this->assertDatabaseHas('customers', [
        'full_name' => 'Ana Torres',
        'address' => 'Calle 12 #34, Centro',
        'phone' => '5512345678',
        'state' => CustomerState::MexicoCity->value,
    ]);
    $this->assertDatabaseHas('purchases', [
        'id' => $purchase->id,
        'raffle_id' => $raffle->id,
        'payment_method' => PaymentMethod::BankTransfer->value,
        'amount' => '150.00',
    ]);
    $this->assertDatabaseHas('tickets', [
        'id' => $ticket->id,
        'purchase_id' => $purchase->id,
    ]);
});

it('shows required field messages and stores no purchase when checkout is empty', function () {
    $raffle = Raffle::factory()->create(['ticket_count' => 1]);
    app(SyncRaffleTickets::class)->handle($raffle);

    $ticket = $raffle->tickets()->firstOrFail();

    Livewire::test(TicketShop::class)
        ->call('toggleTicket', $ticket->id)
        ->set([
            'fullName' => '',
            'address' => '',
            'phone' => '',
            'state' => '',
        ])
        ->call('purchase')
        ->assertHasErrors([
            'fullName' => ['required'],
            'address' => ['required'],
            'phone' => ['required'],
            'state' => ['required'],
        ])
        ->assertSee('Ingresa tu nombre completo.')
        ->assertSee('Ingresa tu dirección.')
        ->assertSee('Ingresa tu número de teléfono.')
        ->assertSee('Selecciona el estado de donde eres.');

    $this->assertDatabaseCount('customers', 0);
    $this->assertDatabaseCount('purchases', 0);
});

it('rejects selecting a sold ticket', function () {
    $raffle = Raffle::factory()->create(['ticket_count' => 1]);
    app(SyncRaffleTickets::class)->handle($raffle);

    $ticket = $raffle->tickets()->firstOrFail();

    app(PurchaseTicket::class)->handle(
        $raffle,
        $ticket,
        [
            'full_name' => 'Comprador Existente',
            'address' => 'Calle Uno 1',
            'phone' => '5511111111',
            'state' => CustomerState::Jalisco->value,
        ],
        PaymentMethod::CreditCard,
    );

    Livewire::test(TicketShop::class)
        ->call('toggleTicket', $ticket->id)
        ->assertHasErrors('ticket')
        ->assertSet('selectedTicketIds', [])
        ->assertSet('showCheckout', false);
});

it('renders the active raffle when it has prize images configured', function () {
    $raffle = Raffle::factory()->create([
        'name' => 'Sorteo con premio',
        'prize' => 'Bono de $10,000',
        'prize_images' => ['prizes/premio-uno.jpg', 'prizes/premio-dos.jpg'],
        'ticket_count' => 2,
    ]);
    app(SyncRaffleTickets::class)->handle($raffle);

    Livewire::test(TicketShop::class)
        ->assertStatus(200)
        ->assertSee('Sorteo con premio')
        ->assertSee('Números de boletos')
        ->assertSee('00001')
        ->assertSee('00002');
});

it('renders the theme color selected for the raffle', function () {
    Raffle::factory()->create([
        'theme_color' => 'emerald',
        'is_active' => true,
    ]);

    Livewire::test(TicketShop::class)
        ->assertStatus(200)
        ->assertSee('from-emerald-700')
        ->assertSee('to-teal-600');
});

it('shows the sold ticket progress and countdown in the raffle hero', function () {
    $raffle = Raffle::factory()->create([
        'ticket_count' => 4,
        'ticket_price' => '100.00',
        'draw_date' => now()->addWeek(),
    ]);
    app(SyncRaffleTickets::class)->handle($raffle);

    $ticket = $raffle->tickets()->orderBy('number')->firstOrFail();

    app(PurchaseTicket::class)->handle(
        $raffle,
        $ticket,
        [
            'full_name' => 'Comprador Existente',
            'address' => 'Calle Uno 1',
            'phone' => '5511111111',
            'state' => CustomerState::Jalisco->value,
        ],
        PaymentMethod::CreditCard,
    );

    Livewire::test(TicketShop::class)
        ->assertStatus(200)
        ->assertSee('25% vendido')
        ->assertSee('1 vendido de 4 boletos.')
        ->assertSee('Cierra en')
        ->assertSee($raffle->draw_date->format('d/m/Y'));
});

it('shows the bank accounts published for the raffle', function () {
    $raffle = Raffle::factory()->create(['ticket_count' => 2]);
    app(SyncRaffleTickets::class)->handle($raffle);

    BankAccount::factory()->create([
        'bank_name' => 'BBVA',
        'account_holder' => 'Sorteos Pérez',
        'account_number' => '1234567890',
        'clabe' => '012345678901234567',
        'is_active' => true,
    ]);

    Livewire::test(TicketShop::class)
        ->assertStatus(200)
        ->assertSee('Cuentas bancarias')
        ->assertSee('BBVA')
        ->assertSee('012345678901234567')
        ->call('openBankAccounts')
        ->assertSet('showBankAccounts', true)
        ->assertSee('Deposita o transfiere el total de tu compra');
});

it('reserves typed ticket numbers for 15 minutes', function () {
    $raffle = Raffle::factory()->create(['ticket_count' => 20]);
    app(SyncRaffleTickets::class)->handle($raffle);

    Livewire::test(TicketShop::class)
        ->set('reservationNumbers', '1, 00002;3')
        ->call('reserveNumbers')
        ->assertHasNoErrors('reservationNumbers')
        ->assertSet('reservationNumbers', '');

    $reservedTickets = $raffle->tickets()
        ->whereIn('number', ['00001', '00002', '00003'])
        ->orderBy('number')
        ->get();

    expect($reservedTickets)->toHaveCount(3);

    foreach ($reservedTickets as $ticket) {
        expect($ticket->reservation_token)->not->toBeNull()
            ->and($ticket->reserved_until?->isFuture())->toBeTrue();
    }

    expect($raffle->tickets()->available()->whereIn('number', ['00001', '00002', '00003'])->count())->toBe(0);
});

it('rejects invalid reservation numbers', function () {
    $raffle = Raffle::factory()->create(['ticket_count' => 5]);
    app(SyncRaffleTickets::class)->handle($raffle);

    Livewire::test(TicketShop::class)
        ->set('reservationNumbers', '00001, 99999, abc')
        ->call('reserveNumbers')
        ->assertHasErrors('reservationNumbers');

    expect(Ticket::query()->whereNotNull('reservation_token')->count())->toBe(0);
});

it('prevents selecting a ticket reserved by another customer', function () {
    $raffle = Raffle::factory()->create(['ticket_count' => 1]);
    app(SyncRaffleTickets::class)->handle($raffle);

    $ticket = $raffle->tickets()->firstOrFail();
    $ticket->update([
        'reservation_token' => 'other-customer-token',
        'reserved_until' => now()->addMinutes(15),
    ]);

    Livewire::test(TicketShop::class)
        ->call('toggleTicket', $ticket->id)
        ->assertHasErrors('ticket')
        ->assertSet('selectedTicketIds', [])
        ->assertSet('showCheckout', false);
});

it('releases the current customer reservations', function () {
    $raffle = Raffle::factory()->create(['ticket_count' => 1]);
    app(SyncRaffleTickets::class)->handle($raffle);

    Livewire::test(TicketShop::class)
        ->set('reservationNumbers', '00001')
        ->call('reserveNumbers')
        ->call('releaseNumbers')
        ->assertHasNoErrors('reservationNumbers');

    $this->assertDatabaseHas('tickets', [
        'id' => $raffle->tickets()->firstOrFail()->id,
        'reservation_token' => null,
        'reserved_until' => null,
    ]);
});

it('releases expired reservations when rendering the shop', function () {
    $raffle = Raffle::factory()->create(['ticket_count' => 1]);
    app(SyncRaffleTickets::class)->handle($raffle);

    $ticket = $raffle->tickets()->firstOrFail();
    $ticket->update([
        'reservation_token' => 'expired-token',
        'reserved_until' => now()->subMinute(),
    ]);

    Livewire::test(TicketShop::class)
        ->call('toggleTicket', $ticket->id)
        ->assertHasNoErrors('ticket')
        ->assertSet('selectedTicketIds', [$ticket->id]);

    $this->assertDatabaseHas('tickets', [
        'id' => $ticket->id,
        'reservation_token' => null,
        'reserved_until' => null,
    ]);
});

it('lets the customer choose several numbers and shows them in the checkout form', function () {
    $raffle = Raffle::factory()->create(['ticket_count' => 5, 'ticket_price' => '50.00']);
    app(SyncRaffleTickets::class)->handle($raffle);

    $tickets = $raffle->tickets()->orderBy('number')->limit(3)->get();

    Livewire::test(TicketShop::class)
        ->call('toggleTicket', $tickets[0]->id)
        ->call('toggleTicket', $tickets[1]->id)
        ->call('toggleTicket', $tickets[2]->id)
        ->assertSet('selectedTicketIds', $tickets->pluck('id')->all())
        ->call('openCheckout')
        ->assertSet('showCheckout', true)
        ->assertSee('Datos para tu compra')
        ->assertSee('Comprobante de pago');
});

it('buys several selected numbers in a single purchase', function () {
    Storage::fake('local');

    $raffle = Raffle::factory()->create(['ticket_count' => 5, 'ticket_price' => '50.00']);
    app(SyncRaffleTickets::class)->handle($raffle);

    $tickets = $raffle->tickets()->orderBy('number')->limit(3)->get();

    Livewire::test(TicketShop::class)
        ->call('toggleTicket', $tickets[0]->id)
        ->call('toggleTicket', $tickets[1]->id)
        ->call('toggleTicket', $tickets[2]->id)
        ->set([
            'fullName' => 'Ana Torres',
            'address' => 'Calle 12 #34, Centro',
            'phone' => '5512345678',
            'state' => CustomerState::MexicoCity->value,
            'paymentReceipt' => UploadedFile::fake()->image('comprobante.jpg'),
        ])
        ->call('purchase')
        ->assertHasNoErrors()
        ->assertSet('selectedTicketIds', [])
        ->assertSet('showCheckout', false);

    $purchase = Purchase::query()->firstOrFail();

    expect((float) $purchase->amount)->toBe(150.0)
        ->and($purchase->tickets()->count())->toBe(3);

    $this->assertDatabaseCount('customers', 1);
    $this->assertDatabaseCount('purchases', 1);
});

it('applies the package price when the customer selects the package quantity', function () {
    Storage::fake('local');

    $raffle = Raffle::factory()->create(['ticket_count' => 5, 'ticket_price' => '100.00']);
    app(SyncRaffleTickets::class)->handle($raffle);

    TicketPackage::factory()->for($raffle)->create([
        'name' => 'Paquete 3 por 250',
        'min_quantity' => 3,
        'max_quantity' => 3,
        'quantity' => 3,
        'price' => '250.00',
    ]);

    $tickets = $raffle->tickets()->orderBy('number')->limit(3)->get();

    $component = Livewire::test(TicketShop::class)
        ->call('toggleTicket', $tickets[0]->id)
        ->call('toggleTicket', $tickets[1]->id)
        ->call('toggleTicket', $tickets[2]->id)
        ->call('openCheckout')
        ->assertSee('Paquete 3 por 250')
        ->assertSee('$250.00');

    $component->set([
        'fullName' => 'Ana Torres',
        'address' => 'Calle 12 #34, Centro',
        'phone' => '5512345678',
        'state' => CustomerState::MexicoCity->value,
        'paymentReceipt' => UploadedFile::fake()->image('comprobante.jpg'),
    ])
        ->call('purchase')
        ->assertHasNoErrors();

    expect((float) Purchase::query()->firstOrFail()->amount)->toBe(250.0);
});

it('allows buying a ticket reserved by the same customer and clears the reservation', function () {
    Storage::fake('local');

    $raffle = Raffle::factory()->create(['ticket_count' => 1]);
    app(SyncRaffleTickets::class)->handle($raffle);

    $component = Livewire::test(TicketShop::class)
        ->set('reservationNumbers', '00001')
        ->call('reserveNumbers');

    $ticket = $raffle->tickets()->firstOrFail();

    expect($ticket->reservation_token)->not->toBeNull();

    $component->set([
        'fullName' => 'Ana Torres',
        'address' => 'Calle 12 #34, Centro',
        'phone' => '5512345678',
        'state' => CustomerState::Queretaro->value,
        'paymentReceipt' => UploadedFile::fake()->image('comprobante.jpg'),
    ])
        ->call('purchase')
        ->assertHasNoErrors('state')
        ->assertSet('showCheckout', false);

    $this->assertDatabaseHas('tickets', [
        'id' => $ticket->id,
        'purchase_id' => Purchase::query()->firstOrFail()->id,
        'reservation_token' => null,
        'reserved_until' => null,
    ]);
});

it('shows the published winning number and customer name', function () {
    $raffle = Raffle::factory()->create([
        'name' => 'Sorteo con ganador',
        'ticket_count' => 3,
        'winning_number' => '00002',
        'winner_published_at' => now(),
        'is_active' => false,
    ]);
    app(SyncRaffleTickets::class)->handle($raffle);

    $customer = Customer::factory()->create(['full_name' => 'María López']);
    $purchase = Purchase::factory()->for($raffle)->create(['customer_id' => $customer->id]);

    $raffle->tickets()->where('number', '00002')->update([
        'purchase_id' => $purchase->id,
        'sold_at' => now(),
    ]);

    Livewire::test(TicketShop::class)
        ->assertStatus(200)
        ->assertSee('¡Ya tenemos número ganador!')
        ->assertSee('00002')
        ->assertSee('María López')
        ->assertSee('Sorteo finalizado')
        ->assertDontSee('Números de boletos');
});

it('does not show a winner banner when the winning ticket has not been published', function () {
    $raffle = Raffle::factory()->create(['ticket_count' => 2]);
    app(SyncRaffleTickets::class)->handle($raffle);

    Livewire::test(TicketShop::class)
        ->assertStatus(200)
        ->assertDontSee('¡Ya tenemos número ganador!');
});
