<?php

namespace App\Livewire\Admin;

use App\Actions\SyncRaffleTickets;
use App\Models\Raffle;
use App\Models\TicketPackage;
use App\RaffleTheme;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Throwable;

class RaffleManager extends Component
{
    use WithFileUploads;
    use WithPagination;

    public ?int $editingRaffleId = null;

    public string $name = '';

    public string $drawDate = '';

    public string $prize = '';

    public array $prizeImages = [];

    public array $existingPrizeImages = [];

    public array $removedPrizeImages = [];

    public string $ticketPrice = '100.00';

    public int $ticketCount = 100;

    public bool $isActive = false;

    public string $themeColor = 'red';

    public bool $showPackagesModal = false;

    public ?int $packageRaffleId = null;

    public ?int $editingPackageId = null;

    public string $packageName = '';

    public int $packageMinQuantity = TicketPackage::DEFAULT_MIN_QUANTITY;

    public int $packageMaxQuantity = TicketPackage::DEFAULT_MAX_QUANTITY;

    public string $packagePrice = '';

    public bool $packageIsActive = true;

    public bool $showWinnerModal = false;

    public ?int $winnerRaffleId = null;

    public string $winnerTicketSearch = '';

    public function mount(): void
    {
        Gate::authorize('access-admin');

        $this->resetForm();
    }

    public function save(): void
    {
        Gate::authorize('access-admin');

        $validated = $this->validate();
        $wasEditing = $this->editingRaffleId !== null;
        $newPrizeImages = $validated['prizeImages'] ?? [];

        if (count($this->existingPrizeImages) + count($newPrizeImages) > 5) {
            $this->addError('prizeImages', 'Puedes mostrar hasta 5 imágenes por rifa.');

            return;
        }

        $storedPrizeImages = [];

        try {
            foreach ($newPrizeImages as $prizeImage) {
                $storedPrizeImages[] = $prizeImage->store(path: 'prizes', options: 'public');
            }

            $data = [
                'name' => $validated['name'],
                'draw_date' => $validated['drawDate'],
                'prize' => $validated['prize'],
                'prize_images' => array_values(array_merge($this->existingPrizeImages, $storedPrizeImages)),
                'ticket_price' => $validated['ticketPrice'],
                'ticket_count' => $validated['ticketCount'],
                'is_active' => $validated['isActive'],
                'theme_color' => $validated['themeColor'],
            ];

            DB::transaction(function () use ($data): void {
                $raffle = $this->editingRaffleId === null
                    ? Raffle::query()->create($data)
                    : Raffle::query()->findOrFail($this->editingRaffleId);

                if ($this->editingRaffleId !== null) {
                    $raffle->update($data);
                }

                app(SyncRaffleTickets::class)->handle($raffle);
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($storedPrizeImages);

            throw $exception;
        }

        Storage::disk('public')->delete($this->removedPrizeImages);

        session()->flash('status', $wasEditing
            ? 'La rifa fue actualizada.'
            : 'La rifa fue creada y sus boletos están listos.');

        $this->resetForm();
    }

    public function edit(int $raffleId): void
    {
        Gate::authorize('access-admin');

        $raffle = Raffle::query()->findOrFail($raffleId);

        $this->editingRaffleId = $raffle->id;
        $this->name = $raffle->name;
        $this->drawDate = $raffle->draw_date->toDateString();
        $this->prize = $raffle->prize;
        $this->ticketPrice = (string) $raffle->ticket_price;
        $this->ticketCount = $raffle->ticket_count;
        $this->isActive = $raffle->is_active;
        $this->themeColor = $raffle->theme()->value;
        $this->prizeImages = [];
        $this->existingPrizeImages = $raffle->prize_images ?? [];
        $this->removedPrizeImages = [];
        $this->resetErrorBag();
    }

    public function removeExistingPrizeImage(int $index): void
    {
        Gate::authorize('access-admin');

        if (! array_key_exists($index, $this->existingPrizeImages)) {
            return;
        }

        $this->removedPrizeImages[] = $this->existingPrizeImages[$index];
        unset($this->existingPrizeImages[$index]);
        $this->existingPrizeImages = array_values($this->existingPrizeImages);
    }

    public function removeUploadedPrizeImage(int $index): void
    {
        Gate::authorize('access-admin');

        if (! array_key_exists($index, $this->prizeImages)) {
            return;
        }

        unset($this->prizeImages[$index]);
        $this->prizeImages = array_values($this->prizeImages);
        $this->resetErrorBag('prizeImages');
    }

    public function toggleActive(int $raffleId): void
    {
        Gate::authorize('access-admin');

        $raffle = Raffle::query()->findOrFail($raffleId);

        if (! $raffle->is_active) {
            app(SyncRaffleTickets::class)->handle($raffle);
        }

        $raffle->update(['is_active' => ! $raffle->is_active]);

        session()->flash('status', $raffle->is_active
            ? 'La rifa ya está activa y disponible para el público.'
            : 'La rifa fue desactivada.');
    }

    public function cancelEdit(): void
    {
        $this->resetForm();
    }

    public function managePackages(int $raffleId): void
    {
        Gate::authorize('access-admin');

        Raffle::query()->findOrFail($raffleId);

        $this->packageRaffleId = $raffleId;
        $this->showPackagesModal = true;
        $this->resetPackageForm();
    }

    public function closePackagesModal(): void
    {
        $this->showPackagesModal = false;
        $this->packageRaffleId = null;
        $this->resetPackageForm();
    }

    public function openWinnerModal(int $raffleId): void
    {
        Gate::authorize('access-admin');

        Raffle::query()->findOrFail($raffleId);

        $this->winnerRaffleId = $raffleId;
        $this->winnerTicketSearch = '';
        $this->showWinnerModal = true;
        $this->resetPage();
        $this->resetErrorBag();
    }

    public function closeWinnerModal(): void
    {
        $this->showWinnerModal = false;
        $this->winnerRaffleId = null;
        $this->winnerTicketSearch = '';
        $this->resetPage();
        $this->resetErrorBag();
    }

    public function updatedWinnerTicketSearch(): void
    {
        $this->resetPage();
    }

    public function clearWinnerTicketSearch(): void
    {
        $this->winnerTicketSearch = '';
        $this->resetPage();
    }

    public function publishWinner(int $ticketId): void
    {
        Gate::authorize('access-admin');

        if ($this->winnerRaffleId === null) {
            return;
        }

        $raffle = Raffle::query()->findOrFail($this->winnerRaffleId);
        $ticket = $raffle->soldTickets()->findOrFail($ticketId);

        $raffle->update([
            'winning_number' => $ticket->number,
            'winner_published_at' => now(),
            'is_active' => false,
        ]);

        session()->flash('status', 'El número '.$ticket->number.' fue publicado como ganador de '.$raffle->name.'. La rifa fue desactivada.');
    }

    public function unpublishWinner(int $raffleId): void
    {
        Gate::authorize('access-admin');

        $raffle = Raffle::query()->findOrFail($raffleId);

        $raffle->update([
            'winning_number' => null,
            'winner_published_at' => null,
        ]);

        session()->flash('status', 'La publicación del número ganador fue retirada.');
    }

    public function savePackage(): void
    {
        Gate::authorize('access-admin');

        $validated = $this->validate([
            'packageRaffleId' => ['required', 'integer', Rule::exists('raffles', 'id')],
            'packageName' => ['required', 'string', 'max:255'],
            'packageMinQuantity' => [
                'required',
                'integer',
                'min:'.TicketPackage::DEFAULT_MIN_QUANTITY,
            ],
            'packageMaxQuantity' => [
                'required',
                'integer',
                'min:'.TicketPackage::DEFAULT_MIN_QUANTITY,
                'max:'.TicketPackage::DEFAULT_MAX_QUANTITY,
            ],
            'packagePrice' => ['required', 'numeric', 'min:0.01', 'max:999999.99'],
            'packageIsActive' => ['boolean'],
        ], [
            'packageRaffleId.required' => 'Selecciona la rifa del paquete.',
            'packageRaffleId.exists' => 'La rifa seleccionada ya no existe.',
            'packageName.required' => 'Ingresa el nombre del paquete.',
            'packageMinQuantity.required' => 'Ingresa la cantidad mínima de boletos del paquete.',
            'packageMinQuantity.integer' => 'La cantidad mínima debe ser un número entero.',
            'packageMinQuantity.min' => 'El paquete debe incluir al menos '.TicketPackage::DEFAULT_MIN_QUANTITY.' boletos.',
            'packageMaxQuantity.required' => 'Ingresa la cantidad máxima de boletos del paquete.',
            'packageMaxQuantity.integer' => 'La cantidad máxima debe ser un número entero.',
            'packageMaxQuantity.min' => 'El paquete debe incluir al menos '.TicketPackage::DEFAULT_MIN_QUANTITY.' boletos.',
            'packageMaxQuantity.max' => 'El paquete puede incluir hasta '.TicketPackage::DEFAULT_MAX_QUANTITY.' boletos.',
            'packagePrice.required' => 'Ingresa el precio del paquete.',
            'packagePrice.numeric' => 'El precio del paquete debe ser un número.',
            'packagePrice.min' => 'El precio del paquete debe ser mayor a cero.',
        ]);

        $wasEditing = $this->editingPackageId !== null;

        $data = [
            'raffle_id' => $validated['packageRaffleId'],
            'name' => $validated['packageName'],
            'min_quantity' => $validated['packageMinQuantity'],
            'max_quantity' => $validated['packageMaxQuantity'],
            'quantity' => $validated['packageMinQuantity'],  // Use min as default quantity
            'price' => $validated['packagePrice'],
            'is_active' => $validated['packageIsActive'],
        ];

        if ($wasEditing) {
            TicketPackage::query()->findOrFail($this->editingPackageId)->update($data);
        } else {
            TicketPackage::query()->create($data);
        }

        session()->flash('status', $wasEditing
            ? 'El paquete fue actualizado.'
            : 'El paquete fue creado y ya está disponible para los clientes.');

        $this->resetPackageForm();
    }

    public function editPackage(int $packageId): void
    {
        Gate::authorize('access-admin');

        $package = TicketPackage::query()->findOrFail($packageId);

        $this->packageRaffleId = $package->raffle_id;
        $this->editingPackageId = $package->id;
        $this->packageName = $package->name;
        $this->packageMinQuantity = $package->min_quantity ?? TicketPackage::DEFAULT_MIN_QUANTITY;
        $this->packageMaxQuantity = $package->max_quantity ?? TicketPackage::DEFAULT_MAX_QUANTITY;
        $this->packagePrice = (string) $package->price;
        $this->packageIsActive = $package->is_active;
        $this->resetErrorBag();
    }

    public function deletePackage(int $packageId): void
    {
        Gate::authorize('access-admin');

        $package = TicketPackage::query()->findOrFail($packageId);
        $package->delete();

        if ($this->editingPackageId === $packageId) {
            $this->resetPackageForm();
        }

        session()->flash('status', 'El paquete fue eliminado.');
    }

    public function cancelPackageEdit(): void
    {
        $this->resetPackageForm();
    }

    public function render(): View
    {
        $raffles = Raffle::query()
            ->withCount([
                'tickets as available_tickets_count' => fn (Builder $query): Builder => $query->whereNull('purchase_id'),
                'tickets as sold_tickets_count' => fn (Builder $query): Builder => $query->whereNotNull('purchase_id'),
                'ticketPackages as active_packages_count' => fn (Builder $query): Builder => $query->where('is_active', true),
            ])
            ->orderByDesc('draw_date')
            ->orderByDesc('id')
            ->get();

        $packageRaffle = $this->packageRaffleId === null
            ? null
            : Raffle::query()->find($this->packageRaffleId);

        $packages = $packageRaffle === null
            ? collect()
            : $packageRaffle->ticketPackages()->orderBy('quantity')->get();

        $winnerRaffle = $this->winnerRaffleId === null
            ? null
            : Raffle::query()->find($this->winnerRaffleId);

        $winnerTicketSearch = trim($this->winnerTicketSearch);

        $winnerTickets = $winnerRaffle === null
            ? null
            : $winnerRaffle->soldTickets()
                ->with('purchase.customer')
                ->when($winnerTicketSearch !== '', function (Builder $query) use ($winnerTicketSearch): void {
                    $query->where(function (Builder $query) use ($winnerTicketSearch): void {
                        $query->where('number', 'like', '%'.$winnerTicketSearch.'%')
                            ->orWhereHas('purchase.customer', function (Builder $query) use ($winnerTicketSearch): void {
                                $query->where('full_name', 'like', '%'.$winnerTicketSearch.'%')
                                    ->orWhere('phone', 'like', '%'.$winnerTicketSearch.'%');
                            });
                    });
                })
                ->orderBy('number')
                ->paginate(15);

        $winnerTicket = $winnerRaffle?->winningTicket();

        $existingPrizeImagePreviews = [];
        foreach ($this->existingPrizeImages as $index => $path) {
            $existingPrizeImagePreviews[] = [
                'index' => $index,
                'url' => Storage::disk('public')->url($path),
            ];
        }

        $uploadedPrizeImagePreviews = [];
        foreach ($this->prizeImages as $index => $prizeImage) {
            $uploadedPrizeImagePreviews[] = [
                'index' => $index,
                'name' => $prizeImage->getClientOriginalName(),
            ];
        }

        return view('livewire.admin.raffle-manager', [
            'raffles' => $raffles,
            'packageRaffle' => $packageRaffle,
            'packages' => $packages,
            'winnerRaffle' => $winnerRaffle,
            'winnerTickets' => $winnerTickets,
            'winnerTicket' => $winnerTicket,
            'existingPrizeImagePreviews' => $existingPrizeImagePreviews,
            'uploadedPrizeImagePreviews' => $uploadedPrizeImagePreviews,
            'themes' => RaffleTheme::cases(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'drawDate' => ['required', 'date', 'after_or_equal:today'],
            'prize' => ['required', 'string', 'max:255'],
            'prizeImages' => ['array', 'max:5'],
            'prizeImages.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
            'ticketPrice' => ['required', 'numeric', 'min:1', 'max:999999.99'],
            'ticketCount' => ['required', 'integer', 'min:1', 'max:99999'],
            'isActive' => ['boolean'],
            'themeColor' => ['required', Rule::enum(RaffleTheme::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'name.required' => 'Ingresa el nombre de la rifa.',
            'drawDate.required' => 'Selecciona la fecha del sorteo.',
            'drawDate.after_or_equal' => 'La fecha del sorteo debe ser hoy o posterior.',
            'prize.required' => 'Ingresa el premio que se rifará.',
            'prizeImages.max' => 'Puedes seleccionar hasta 5 imágenes nuevas por rifa.',
            'prizeImages.*.image' => 'Cada archivo debe ser una imagen.',
            'prizeImages.*.mimes' => 'Usa imágenes JPG, PNG o WebP.',
            'prizeImages.*.extensions' => 'Usa imágenes JPG, PNG o WebP.',
            'prizeImages.*.max' => 'Cada imagen debe pesar menos de 2 MB.',
            'ticketPrice.required' => 'Ingresa el costo del boleto.',
            'ticketCount.required' => 'Ingresa cuántos boletos se venderán.',
            'themeColor.required' => 'Selecciona el color de la publicación.',
            'themeColor.enum' => 'Selecciona un color de publicación válido.',
        ];
    }

    private function resetPackageForm(): void
    {
        $this->editingPackageId = null;
        $this->packageName = '';
        $this->packageMinQuantity = TicketPackage::DEFAULT_MIN_QUANTITY;
        $this->packageMaxQuantity = TicketPackage::DEFAULT_MAX_QUANTITY;
        $this->packagePrice = '';
        $this->packageIsActive = true;
        $this->resetErrorBag();
    }

    private function resetForm(): void
    {
        $this->editingRaffleId = null;
        $this->name = '';
        $this->drawDate = now()->addWeek()->toDateString();
        $this->prize = '';
        $this->prizeImages = [];
        $this->existingPrizeImages = [];
        $this->removedPrizeImages = [];
        $this->ticketPrice = '100.00';
        $this->ticketCount = 100;
        $this->isActive = false;
        $this->themeColor = RaffleTheme::Red->value;
        $this->resetErrorBag();
    }
}
