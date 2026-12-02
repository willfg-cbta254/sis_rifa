<?php

use App\Http\Controllers\Admin\PurchaseReceiptController;
use App\Livewire\Admin\BankAccountManager;
use App\Livewire\Admin\RaffleManager;
use App\Livewire\Admin\SalesReport;
use App\Livewire\TicketShop;
use Illuminate\Support\Facades\Route;

Route::livewire('/', TicketShop::class)->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

Route::middleware(['auth', 'verified', 'can:access-admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::livewire('rifas', RaffleManager::class)->name('raffles');
        Route::livewire('ventas', SalesReport::class)->name('sales');
        Route::livewire('cuentas-bancarias', BankAccountManager::class)->name('bank-accounts');
        Route::get('comprobantes/{purchase}', [PurchaseReceiptController::class, 'show'])->name('receipts.show');
    });

    Route::get('aviso-privacidad', fn() => view('pages.aviso-privacidad'))->name('aviso-privacidad');
    Route::get('aviso-datos', fn() => view('pages.aviso-datos'))->name('aviso-datos');

require __DIR__.'/settings.php';
