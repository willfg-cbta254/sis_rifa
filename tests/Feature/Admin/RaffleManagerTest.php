<?php

use App\Livewire\Admin\RaffleManager;
use App\Models\Raffle;
use App\Models\Ticket;
use App\Models\TicketPackage;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

it('creates a raffle with five-digit tickets', function () {
    $this->travelTo('2026-11-21 12:00:00');
    $this->freezeTime();

    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test(RaffleManager::class)
        ->set([
            'name' => 'Sorteo de prueba',
            'drawDate' => '2026-12-01',
            'prize' => 'Bono de $1,000',
            'ticketPrice' => '120.00',
            'ticketCount' => 5,
            'isActive' => true,
            'themeColor' => 'blue',
        ])
        ->call('save')
        ->assertSet('name', '');

    $raffle = Raffle::query()->firstOrFail();

    $this->assertDatabaseHas('raffles', [
        'id' => $raffle->id,
        'name' => 'Sorteo de prueba',
        'ticket_count' => 5,
        'is_active' => 1,
        'theme_color' => 'blue',
    ]);

    expect($raffle->draw_date->toDateString())->toBe('2026-12-01');
    expect($raffle->ticket_price)->toBe('120.00');
    $this->assertDatabaseCount('tickets', 5);
    $this->assertDatabaseHas('tickets', [
        'raffle_id' => $raffle->id,
        'number' => '00001',
    ]);
    $this->assertDatabaseHas('tickets', [
        'raffle_id' => $raffle->id,
        'number' => '00005',
    ]);
});

it('updates the theme color of a raffle', function () {
    $admin = User::factory()->admin()->create();
    $raffle = Raffle::factory()->create(['theme_color' => 'red']);

    Livewire::actingAs($admin)
        ->test(RaffleManager::class)
        ->call('edit', $raffle->id)
        ->assertSet('themeColor', 'red')
        ->set('themeColor', 'emerald')
        ->call('save')
        ->assertHasNoErrors();

    expect($raffle->fresh()->theme()->value)->toBe('emerald');
});

it('rejects an invalid theme color', function () {
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test(RaffleManager::class)
        ->set('themeColor', 'rainbow')
        ->call('save')
        ->assertHasErrors(['themeColor']);
});

it('activates an inactive raffle and prepares its tickets', function () {
    $this->travelTo('2026-11-21 12:00:00');
    $this->freezeTime();

    $admin = User::factory()->admin()->create();
    $raffle = Raffle::factory()->inactive()->create(['ticket_count' => 4]);

    Livewire::actingAs($admin)
        ->test(RaffleManager::class)
        ->call('toggleActive', $raffle->id);

    $this->assertDatabaseHas('raffles', [
        'id' => $raffle->id,
        'is_active' => 1,
    ]);
    $this->assertDatabaseCount('tickets', 4);
});

it('rejects draw dates before today', function () {
    $this->travelTo('2026-11-21 12:00:00');
    $this->freezeTime();

    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test(RaffleManager::class)
        ->set([
            'name' => 'Sorteo inválido',
            'drawDate' => '2026-11-20',
            'prize' => 'Bono',
            'ticketPrice' => '100.00',
            'ticketCount' => 2,
        ])
        ->call('save')
        ->assertHasErrors(['drawDate' => ['after_or_equal']])
        ->assertSee('La fecha del sorteo debe ser hoy o posterior.');

    $this->assertDatabaseCount('raffles', 0);
    $this->assertDatabaseCount('tickets', 0);
});

it('stores multiple prize images when creating a raffle', function () {
    Storage::fake('public');
    $this->travelTo('2026-11-21 12:00:00');
    $this->freezeTime();

    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test(RaffleManager::class)
        ->set([
            'name' => 'Sorteo con premios',
            'drawDate' => '2026-12-01',
            'prize' => 'Canasta de regalos',
            'prizeImages' => [
                UploadedFile::fake()->image('premio-uno.jpg'),
                UploadedFile::fake()->image('premio-dos.png'),
            ],
            'ticketPrice' => '120.00',
            'ticketCount' => 2,
            'isActive' => true,
        ])
        ->call('save')
        ->assertHasNoErrors();

    $raffle = Raffle::query()->firstOrFail();

    expect($raffle->prize_images)->toHaveCount(2);

    foreach ($raffle->prize_images as $path) {
        expect($path)->toStartWith('prizes/');
        Storage::disk('public')->assertExists($path);
    }

    $this->assertDatabaseHas('raffles', [
        'id' => $raffle->id,
        'name' => 'Sorteo con premios',
    ]);
});

it('rejects more than five new prize images', function () {
    Storage::fake('public');
    $this->travelTo('2026-11-21 12:00:00');
    $this->freezeTime();

    $admin = User::factory()->admin()->create();
    $prizeImages = [];

    foreach (range(1, 6) as $index) {
        $prizeImages[] = UploadedFile::fake()->image("premio-{$index}.jpg");
    }

    Livewire::actingAs($admin)
        ->test(RaffleManager::class)
        ->set([
            'name' => 'Sorteo con muchos premios',
            'drawDate' => '2026-12-01',
            'prize' => 'Canasta de regalos',
            'prizeImages' => $prizeImages,
            'ticketPrice' => '120.00',
            'ticketCount' => 2,
        ])
        ->call('save')
        ->assertHasErrors('prizeImages')
        ->assertSee('Puedes seleccionar hasta 5 imágenes nuevas por rifa.');

    $this->assertDatabaseCount('raffles', 0);
    expect(Storage::disk('public')->allFiles('prizes'))->toBeEmpty();
});

it('rejects prize files that are not images', function () {
    Storage::fake('public');

    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test(RaffleManager::class)
        ->set([
            'name' => 'Sorteo con archivo inválido',
            'drawDate' => '2026-12-01',
            'prize' => 'Canasta de regalos',
            'prizeImages' => [UploadedFile::fake()->create('premio.pdf', 100, 'application/pdf')],
            'ticketPrice' => '120.00',
            'ticketCount' => 2,
        ])
        ->call('save')
        ->assertHasErrors('prizeImages.0')
        ->assertSee('Cada archivo debe ser una imagen.');

    $this->assertDatabaseCount('raffles', 0);
    expect(Storage::disk('public')->allFiles('prizes'))->toBeEmpty();
});

it('creates a ticket package for a raffle', function () {
    $admin = User::factory()->admin()->create();
    $raffle = Raffle::factory()->create();

    Livewire::actingAs($admin)
        ->test(RaffleManager::class)
        ->call('managePackages', $raffle->id)
        ->assertSet('showPackagesModal', true)
        ->set([
            'packageName' => 'Paquete de 5 a 10 boletos',
            'packageMinQuantity' => 5,
            'packageMaxQuantity' => 10,
            'packagePrice' => '450.00',
            'packageIsActive' => true,
        ])
        ->call('savePackage')
        ->assertHasNoErrors()
        ->assertSet('packageName', '')
        ->assertSet('packageRaffleId', $raffle->id);

    $this->assertDatabaseHas('ticket_packages', [
        'raffle_id' => $raffle->id,
        'name' => 'Paquete de 5 a 10 boletos',
        'quantity' => 5,
        'min_quantity' => 5,
        'max_quantity' => 10,
        'price' => '450.00',
        'is_active' => 1,
    ]);
});

it('rejects package quantities outside the allowed range', function () {
    $admin = User::factory()->admin()->create();
    $raffle = Raffle::factory()->create();

    Livewire::actingAs($admin)
        ->test(RaffleManager::class)
        ->call('managePackages', $raffle->id)
        ->set([
            'packageName' => 'Paquete inválido',
            'packageMinQuantity' => 1,
            'packageMaxQuantity' => TicketPackage::DEFAULT_MAX_QUANTITY + 1,
            'packagePrice' => '400.00',
        ])
        ->call('savePackage')
        ->assertHasErrors(['packageMinQuantity', 'packageMaxQuantity']);

    $this->assertDatabaseCount('ticket_packages', 0);
});

it('updates and deletes a ticket package', function () {
    $admin = User::factory()->admin()->create();
    $package = TicketPackage::factory()->create([
        'name' => 'Paquete original',
        'quantity' => 4,
        'price' => '400.00',
    ]);

    Livewire::actingAs($admin)
        ->test(RaffleManager::class)
        ->call('managePackages', $package->raffle_id)
        ->call('editPackage', $package->id)
        ->set([
            'packageName' => 'Paquete actualizado',
            'packagePrice' => '350.00',
            'packageIsActive' => false,
        ])
        ->call('savePackage')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('ticket_packages', [
        'id' => $package->id,
        'name' => 'Paquete actualizado',
        'price' => '350.00',
        'is_active' => 0,
    ]);

    Livewire::actingAs($admin)
        ->test(RaffleManager::class)
        ->call('managePackages', $package->raffle_id)
        ->call('deletePackage', $package->id);

    $this->assertDatabaseMissing('ticket_packages', ['id' => $package->id]);
});

it('removes selected prize images when editing a raffle', function () {
    Storage::fake('public');
    $this->travelTo('2026-11-21 12:00:00');
    $this->freezeTime();

    $admin = User::factory()->admin()->create();
    $raffle = Raffle::factory()->create([
        'draw_date' => '2026-12-01',
        'prize_images' => ['prizes/premio-uno.jpg', 'prizes/premio-dos.jpg'],
    ]);
    Storage::disk('public')->put('prizes/premio-uno.jpg', 'uno');
    Storage::disk('public')->put('prizes/premio-dos.jpg', 'dos');

    Livewire::actingAs($admin)
        ->test(RaffleManager::class)
        ->call('edit', $raffle->id)
        ->assertSet('existingPrizeImages', ['prizes/premio-uno.jpg', 'prizes/premio-dos.jpg'])
        ->call('removeExistingPrizeImage', 0)
        ->call('save')
        ->assertHasNoErrors();

    $raffle->refresh();

    expect($raffle->prize_images)->toBe(['prizes/premio-dos.jpg']);
    Storage::disk('public')->assertMissing('prizes/premio-uno.jpg');
    Storage::disk('public')->assertExists('prizes/premio-dos.jpg');
});

it('publishes a sold ticket as the winning number and removes it', function () {
    $admin = User::factory()->admin()->create();
    $raffle = Raffle::factory()->create();
    $soldTicket = Ticket::factory()->for($raffle)->sold()->create(['number' => '00007']);

    Livewire::actingAs($admin)
        ->test(RaffleManager::class)
        ->call('openWinnerModal', $raffle->id)
        ->assertSet('showWinnerModal', true)
        ->set('winnerTicketSearch', '00007')
        ->call('publishWinner', $soldTicket->id)
        ->assertHasNoErrors()
        ->assertSee('Ganador publicado: 00007')
        ->assertSee('La rifa fue desactivada.');

    $raffle->refresh();

    expect($raffle->winning_number)->toBe('00007');
    expect($raffle->winner_published_at)->not->toBeNull();
    expect($raffle->is_active)->toBeFalse();
    expect($raffle->winningTicket()?->id)->toBe($soldTicket->id);

    Livewire::actingAs($admin)
        ->test(RaffleManager::class)
        ->call('unpublishWinner', $raffle->id);

    $raffle->refresh();

    expect($raffle->winning_number)->toBeNull();
    expect($raffle->winner_published_at)->toBeNull();
});

it('rejects publishing a ticket that was not sold', function () {
    $admin = User::factory()->admin()->create();
    $raffle = Raffle::factory()->create();
    $availableTicket = Ticket::factory()->for($raffle)->create(['number' => '00003']);

    Livewire::actingAs($admin)
        ->test(RaffleManager::class)
        ->call('openWinnerModal', $raffle->id)
        ->call('publishWinner', $availableTicket->id);

    $raffle->refresh();

    expect($raffle->winning_number)->toBeNull();
    expect($raffle->winner_published_at)->toBeNull();
});
