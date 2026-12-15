<?php

namespace App\Livewire;

use App\Actions\PurchaseTickets;
use App\Actions\ReleaseTicketReservations;
use App\Actions\ReserveTickets;
use App\CustomerState;
use App\Models\BankAccount;
use App\Models\Raffle;
use App\Models\Ticket;
use App\Models\TicketPackage;
use App\PaymentMethod;
use App\RaffleTheme;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Throwable;

#[Layout('layouts::public')]
#[Title('La Cuarta Rifa')]
class TicketShop extends Component
{
    use WithFileUploads;
    use WithPagination;

    public ?int $selectedRaffleId = null;

    /**
     * @var array<int, int>
     */
    public array $selectedTicketIds = [];

    public bool $showCheckout = false;

    public bool $showBankAccounts = false;

    public bool $showPurchaseSuccess = false;

    public string $purchaseSuccessMessage = '';

    public bool $showSoldTicketModal = false;

    public string $soldTicketNumber = '';

    public string $ticketSearch = '';

    public int $randomTicketQuantity = 1;

    public string $reservationNumbers = '';

    public string $state = '';

    public string $fullName = '';

    public string $address = '';

    public string $phone = '';

    /** @var TemporaryUploadedFile|null */
    public $paymentReceipt = null;

    public function mount(): void
    {
        $this->selectedRaffleId = Raffle::active()
            ->orderBy('draw_date')
            ->value('id');

        $this->reservationToken();

        $selectedRaffle = Raffle::query()->find($this->selectedRaffleId);

        if ($selectedRaffle !== null) {
            app(ReleaseTicketReservations::class)->releaseExpired($selectedRaffle);
        }

        $this->cookieAccepted = session()->get('cookie_accepted', false);
        $this->cookieConsentShow = ! $this->cookieAccepted;
    }

    public function updatedSelectedRaffleId(): void
    {
        $selectedRaffle = Raffle::query()->find($this->selectedRaffleId);

        if ($selectedRaffle !== null) {
            app(ReleaseTicketReservations::class)->releaseExpired($selectedRaffle);
        }

        $this->selectedTicketIds = [];
        $this->ticketSearch = '';
        $this->resetSoldTicketModal();
        $this->resetPage();
        $this->paymentReceipt = null;
        $this->closeCheckout();
    }

    public function updatedTicketSearch(): void
    {
        $this->resetPage();
        $this->resetSoldTicketModal();

        $digits = (string) preg_replace('/\D+/', '', trim($this->ticketSearch));

        if ($digits === '' || strlen($digits) > 5) {
            return;
        }

        $ticket = Ticket::query()
            ->where('raffle_id', $this->selectedRaffleId)
            ->where('number', $this->normalizeTicketNumber($digits))
            ->first();

        if ($ticket !== null && $ticket->isSold()) {
            $this->soldTicketNumber = $ticket->number;
            $this->showSoldTicketModal = true;
        }
    }

    public function clearTicketSearch(): void
    {
        $this->ticketSearch = '';
        $this->resetSoldTicketModal();
        $this->resetPage();
    }

    public function reserveNumbers(): void
    {
        $raffle = Raffle::active()->find($this->selectedRaffleId);

        if ($raffle === null) {
            $this->addError('reservationNumbers', 'No hay una rifa activa para apartar números.');

            return;
        }

        $numbers = $this->parseReservationNumbers($raffle->ticket_count);

        if ($numbers === null) {
            return;
        }

        $reservedTicketIds = Ticket::query()
            ->where('raffle_id', $raffle->id)
            ->whereIn('number', $numbers)
            ->pluck('id')
            ->map(fn (mixed $ticketId): int => (int) $ticketId)
            ->all();

        $selectedTicketIds = array_values(array_unique([
            ...array_map('intval', $this->selectedTicketIds),
            ...$reservedTicketIds,
        ]));

        if (count($selectedTicketIds) > TicketPackage::DEFAULT_MAX_QUANTITY) {
            $this->addError('reservationNumbers', 'Puedes comprar hasta '.TicketPackage::DEFAULT_MAX_QUANTITY.' números a la vez. Libera algunos antes de apartar más.');

            return;
        }

        $reservedTickets = app(ReserveTickets::class)->handle($raffle, $numbers, $this->reservationToken());

        $this->selectedTicketIds = array_values(array_unique([
            ...$selectedTicketIds,
            ...array_map('intval', $reservedTickets->modelKeys()),
        ]));

        session()->flash('status', 'Números apartados por 15 minutos: '.implode(', ', $numbers).'. Ya están listos en tu compra.');

        $this->reset('reservationNumbers');
        $this->resetErrorBag('reservationNumbers');
    }

    public function releaseNumbers(): void
    {
        $raffle = Raffle::active()->find($this->selectedRaffleId);

        if ($raffle === null) {
            return;
        }

        $releasedTicketIds = Ticket::query()
            ->where('raffle_id', $raffle->id)
            ->where('reservation_token', $this->reservationToken())
            ->pluck('id')
            ->map(fn (mixed $ticketId): int => (int) $ticketId)
            ->all();

        $released = app(ReleaseTicketReservations::class)
            ->releaseForCustomer($raffle, $this->reservationToken());

        $this->selectedTicketIds = array_values(array_diff(
            array_map('intval', $this->selectedTicketIds),
            $releasedTicketIds,
        ));

        session()->flash('status', $released > 0
            ? 'Tus números apartados fueron liberados.'
            : 'No tenías números apartados en esta rifa.');
    }

    public function toggleTicket(int $ticketId): void
    {
        $selectedTicketIds = array_map('intval', $this->selectedTicketIds);

        if (in_array($ticketId, $selectedTicketIds, true)) {
            $ticket = Ticket::query()->find($ticketId);

            $this->selectedTicketIds = array_values(array_diff($selectedTicketIds, [$ticketId]));

            if ($ticket !== null && $ticket->isReservedBy($this->reservationToken())) {
                app(ReleaseTicketReservations::class)->releaseTicket($ticket, $this->reservationToken());
            }

            $this->resetErrorBag(['ticket', 'tickets']);

            return;
        }

        $ticket = Ticket::query()->find($ticketId);

        if ($ticket === null || $ticket->raffle_id !== $this->selectedRaffleId || $ticket->isSold()) {
            $this->addError('ticket', 'Este boleto ya no está disponible.');

            return;
        }

        if ($ticket->isReservedByOther($this->reservationToken())) {
            $this->addError('ticket', 'Este número está apartado por otra persona. Elige otro número.');

            return;
        }

        if (count($selectedTicketIds) >= TicketPackage::DEFAULT_MAX_QUANTITY) {
            $this->addError('ticket', 'Puedes comprar hasta '.TicketPackage::DEFAULT_MAX_QUANTITY.' números a la vez.');

            return;
        }

        $this->selectedTicketIds = [...$selectedTicketIds, $ticket->id];
        $this->resetErrorBag(['ticket', 'tickets']);
    }

    public function clearSelection(): void
    {
        $this->selectedTicketIds = [];
        $this->closeCheckout();
    }

    public function selectRandomTickets(): void
    {
        $quantity = max(1, min($this->randomTicketQuantity, TicketPackage::DEFAULT_MAX_QUANTITY));

        $token = $this->reservationToken();

        $randomTicketIds = Ticket::query()
            ->where('raffle_id', $this->selectedRaffleId)
            ->whereNull('purchase_id')
            ->where(function (Builder $query) use ($token): void {
                $query->whereNull('reservation_token')
                    ->orWhere('reservation_token', $token)
                    ->orWhere('reserved_until', '<=', now());
            })
            ->inRandomOrder()
            ->limit($quantity)
            ->pluck('id')
            ->map(fn (mixed $id): int => (int) $id)
            ->all();

        if ($randomTicketIds === []) {
            $this->addError('ticket', 'No hay boletos disponibles para la selección aleatoria.');

            return;
        }

        $this->selectedTicketIds = array_values(array_unique([
            ...$this->selectedTicketIds,
            ...$randomTicketIds,
        ]));

        $this->resetErrorBag(['ticket', 'tickets']);
    }

    public function openCheckout(): void
    {
        if ($this->selectedTicketIds === []) {
            $this->addError('tickets', 'Selecciona al menos un número para comprar.');

            return;
        }

        $this->resetErrorBag();
        $this->showCheckout = true;
    }

    public function closeCheckout(): void
    {
        $this->showCheckout = false;
        $this->showBankAccounts = false;
        $this->resetErrorBag();
    }

    public function closeWindow(): void
    {
        $this->closeCheckout();
    }

    public function closePurchaseSuccess(): void
    {
        $this->showPurchaseSuccess = false;
        $this->purchaseSuccessMessage = '';
    }

    public function closeSoldTicketModal(): void
    {
        $this->resetSoldTicketModal();
        $this->redirectRoute('home');
    }

    public function openBankAccounts(): void
    {
        $this->showBankAccounts = true;
    }

    public function closeBankAccounts(): void
    {
        $this->showBankAccounts = false;
    }

    public $cookieAccepted = false;

    public $cookieConsentShow = true;

    public function acceptCookies(): void
    {
        $this->cookieAccepted = true;
        session()->put('cookie_accepted', true);
        session()->flash('status', 'Has aceptado los términos y condiciones de privacidad.');
        $this->cookieConsentShow = false;
    }

    public function removePaymentReceipt(): void
    {
        $this->paymentReceipt = null;
        $this->resetErrorBag('paymentReceipt');
    }

    public function purchase(): void
    {
        if ($this->selectedTicketIds === []) {
            $this->addError('tickets', 'Selecciona al menos un número para comprar.');

            return;
        }

        $validated = $this->validate();

        $raffle = Raffle::active()->find($this->selectedRaffleId);

        if ($raffle === null) {
            $this->addError('tickets', 'La rifa ya no está activa.');

            return;
        }

        $paymentReceiptPath = $this->paymentReceipt->store(path: 'receipts', options: 'local');

        if (! is_string($paymentReceiptPath) || $paymentReceiptPath === '') {
            $this->addError('paymentReceipt', 'No pudimos guardar tu comprobante. Inténtalo de nuevo.');

            return;
        }

        try {
            $purchase = app(PurchaseTickets::class)->handle(
                $raffle,
                $this->selectedTicketIds,
                [
                    'full_name' => $validated['fullName'],
                    'address' => $validated['address'],
                    'phone' => $validated['phone'],
                    'state' => $validated['state'],
                ],
                PaymentMethod::BankTransfer,
                $this->reservationToken(),
                $paymentReceiptPath,
            );
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($paymentReceiptPath);

            throw $exception;
        }

        $purchase->load('tickets');

        $ticketNumbers = $purchase->tickets->sortBy('number')->pluck('number')->implode(', ');

        $this->purchaseSuccessMessage = $purchase->tickets->count() === 1
            ? 'Compra registrada. Recibimos tu comprobante y tu boleto es el '.$ticketNumbers.'.'
            : 'Compra registrada. Recibimos tu comprobante y tus boletos son: '.$ticketNumbers.'.';
        $this->showPurchaseSuccess = true;

        $this->showCheckout = false;
        $this->showBankAccounts = false;
        $this->reset(['fullName', 'address', 'phone', 'paymentReceipt', 'selectedTicketIds']);
        $this->resetErrorBag();
    }

    public function openPreviousRaffles(): void
    {
        $this->redirectRoute('previous-raffles', ['ref' => 'home']);
    }

    public function openGallery(): void
    {
        $this->showModal('gallery');
    }

    public function openTerms(): void
    {
        $this->showModal('terms');
    }

    public function render(): View
    {
        $raffles = Raffle::query()
            ->where(function (Builder $query): void {
                $query->where('is_active', true)
                    ->orWhereNotNull('winner_published_at');
            })
            ->orderByDesc('is_active')
            ->orderBy('draw_date')
            ->orderBy('id')
            ->get();

        $selectedRaffle = $raffles->firstWhere('id', $this->selectedRaffleId) ?? $raffles->first();
        $selectedRaffleId = $selectedRaffle === null ? -1 : $selectedRaffle->id;

        $ticketSearch = trim($this->ticketSearch);

        $tickets = Ticket::query()
            ->where('raffle_id', $selectedRaffleId)
            ->when($ticketSearch !== '', function (Builder $query) use ($ticketSearch): void {
                $digits = (string) preg_replace('/\D+/', '', $ticketSearch);

                if ($digits !== '' && strlen($digits) <= 5) {
                    $query->where('number', 'like', $this->normalizeTicketNumber($digits).'%');

                    return;
                }

                $query->where('number', 'like', '%'.$ticketSearch.'%');
            })
            ->orderBy('number')
            ->paginate(100);

        $selectedTicketIds = array_map('intval', $this->selectedTicketIds);

        $selectedTickets = Ticket::query()
            ->where('raffle_id', $selectedRaffleId)
            ->whereIn('id', $selectedTicketIds === [] ? [-1] : $selectedTicketIds)
            ->orderBy('number')
            ->get();

        $selectedNumbers = $selectedTickets->pluck('number')->all();
        $selectedCount = $selectedTickets->count();

        $packages = $selectedRaffle === null
            ? collect()
            : $selectedRaffle->activeTicketPackages()
                ->where('min_quantity', '<=', $selectedRaffle->ticket_count)
                ->where('max_quantity', '>=', 1)
                ->orderBy('min_quantity')
                ->get();

        $appliedPackage = $packages->firstWhere(function ($package) use ($selectedCount) {
            return $package->min_quantity <= $selectedCount && $package->max_quantity >= $selectedCount;
        });
        $unitPrice = $selectedRaffle === null ? 0.0 : (float) $selectedRaffle->ticket_price;
        $subtotal = $unitPrice * $selectedCount;
        $total = $appliedPackage !== null ? (float) $appliedPackage->price : $subtotal;
        $savings = $appliedPackage !== null ? max(0, $subtotal - $total) : 0;

        $prizeImages = [];
        $prizeImagePaths = $selectedRaffle === null ? [] : ($selectedRaffle->prize_images ?? []);

        foreach ($prizeImagePaths as $prizeImage) {
            $prizeImages[] = Storage::disk('public')->url($prizeImage);
        }

        $winner = null;
        $winningTicket = $selectedRaffle?->winningTicket();

        if ($winningTicket !== null) {
            $winner = [
                'number' => $winningTicket->number,
                'customer_name' => $winningTicket->purchase?->customer?->full_name,
                'published_at' => $selectedRaffle->winner_published_at,
            ];
        }

        $reservationToken = $this->reservationToken();
        $isReservedByMe = $tickets->getCollection()
            ->filter(fn (Ticket $ticket): bool => $ticket->isReservedBy($reservationToken))
            ->pluck('id')
            ->map(fn (mixed $ticketId): int => (int) $ticketId)
            ->all();

        $isReservedByMeCount = Ticket::query()
            ->where('raffle_id', $selectedRaffleId)
            ->where('reservation_token', $reservationToken)
            ->where('reserved_until', '>', now())
            ->count();

        $canBuyTickets = $selectedRaffle !== null
            && $selectedRaffle->is_active
            && $selectedRaffle->winning_number === null;

        $soldTicketCount = 0;
        $soldPercentage = 0.0;
        $availableTicketCount = 0;
        $countdownTargetIso = null;

        if ($selectedRaffle !== null) {
            $soldTicketCount = $selectedRaffle->tickets()
                ->whereNotNull('purchase_id')
                ->count();

            $availableTicketCount = max(0, $selectedRaffle->ticket_count - $soldTicketCount);

            $soldPercentage = $selectedRaffle->ticket_count > 0
                ? round(min(100, $soldTicketCount / $selectedRaffle->ticket_count * 100), 1)
                : 0.0;

            $drawDeadline = $selectedRaffle->draw_date->copy()->endOfDay();

            if ($drawDeadline->isFuture()) {
                $countdownTargetIso = $drawDeadline->toIso8601String();
            }
        }

        return view('livewire.ticket-shop', [
            'raffles' => $raffles,
            'selectedRaffle' => $selectedRaffle,
            'theme' => $selectedRaffle?->theme() ?? RaffleTheme::Red,
            'prizeImages' => $prizeImages,
            'winner' => $winner,
            'canBuyTickets' => $canBuyTickets,
            'soldTicketCount' => $soldTicketCount,
            'soldPercentage' => $soldPercentage,
            'availableTicketCount' => $availableTicketCount,
            'countdownTargetIso' => $countdownTargetIso,
            'tickets' => $tickets,
            'selectedTicketIds' => $selectedTicketIds,
            'selectedNumbers' => $selectedNumbers,
            'selectedCount' => $selectedCount,
            'packages' => $packages,
            'appliedPackage' => $appliedPackage,
            'unitPrice' => $unitPrice,
            'subtotal' => $subtotal,
            'total' => $total,
            'savings' => $savings,
            'isReservedByMe' => $isReservedByMe,
            'isReservedByMeCount' => $isReservedByMeCount,
            'maxTickets' => TicketPackage::DEFAULT_MAX_QUANTITY,
            'states' => CustomerState::options(),
            'bankAccounts' => BankAccount::query()
                ->active()
                ->orderBy('bank_name')
                ->orderBy('id')
                ->get(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'fullName' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:32'],
            'state' => ['required', Rule::enum(CustomerState::class)],
            'paymentReceipt' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'fullName.required' => 'Ingresa tu nombre completo.',
            'address.required' => 'Ingresa tu dirección.',
            'phone.required' => 'Ingresa tu número de teléfono.',
            'state.required' => 'Selecciona el estado de donde eres.',
            'paymentReceipt.required' => 'Sube la imagen de tu comprobante de pago.',
            'paymentReceipt.image' => 'El comprobante debe ser una imagen.',
            'paymentReceipt.mimes' => 'Usa una imagen JPG, PNG o WebP.',
            'paymentReceipt.extensions' => 'Usa una imagen JPG, PNG o WebP.',
            'paymentReceipt.max' => 'El comprobante debe pesar menos de 5 MB.',
        ];
    }

    /**
     * @return array<int, string>|null
     */
    private function parseReservationNumbers(int $ticketCount): ?array
    {
        $raw = trim($this->reservationNumbers);

        if ($raw === '') {
            $this->addError('reservationNumbers', 'Escribe al menos un número para apartar.');

            return null;
        }

        $parts = preg_split('/[\s,;]+/', $raw, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $maxNumber = str_pad((string) $ticketCount, 5, '0', STR_PAD_LEFT);
        $numbers = [];
        $invalidNumbers = [];

        foreach ($parts as $part) {
            if (! preg_match('/^\d{1,5}$/', $part)) {
                $invalidNumbers[] = $part;

                continue;
            }

            $number = $this->normalizeTicketNumber($part);

            if ($number === '00000' || strcmp($number, $maxNumber) > 0) {
                $invalidNumbers[] = $part;

                continue;
            }

            $numbers[$number] = $number;
        }

        if ($invalidNumbers !== []) {
            $this->addError('reservationNumbers', 'Estos números no son válidos para la rifa: '.implode(', ', $invalidNumbers).'.');
        }

        if (count($numbers) > TicketPackage::DEFAULT_MAX_QUANTITY) {
            $this->addError('reservationNumbers', 'Puedes apartar hasta '.TicketPackage::DEFAULT_MAX_QUANTITY.' números a la vez.');
        }

        if ($invalidNumbers !== [] || count($numbers) > TicketPackage::DEFAULT_MAX_QUANTITY) {
            return null;
        }

        return array_values($numbers);
    }

    private function normalizeTicketNumber(string $digits): string
    {
        return str_pad(ltrim($digits, '0') ?: '0', 5, '0', STR_PAD_LEFT);
    }

    private function resetSoldTicketModal(): void
    {
        $this->showSoldTicketModal = false;
        $this->soldTicketNumber = '';
    }

    private function reservationToken(): string
    {
        $token = session()->get('ticket_reservation_token');

        if (! is_string($token) || $token === '') {
            $token = Str::random(40);
            session()->put('ticket_reservation_token', $token);
        }

        return $token;
    }
}
