<?php

namespace App\Livewire\Admin;

use App\Models\Purchase;
use App\Models\Raffle;
use App\PaymentMethod;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;
use Livewire\WithPagination;

class SalesReport extends Component
{
    use WithPagination;

    private const TICKETS_PER_PAGE = 10;

    public string $paymentMethodFilter = 'all';

    public string $raffleFilter = 'all';

    public bool $showTicketsModal = false;

    public ?int $ticketsPurchaseId = null;

    public int $ticketPage = 1;

    public function mount(): void
    {
        Gate::authorize('access-admin');
    }

    public function updatedPaymentMethodFilter(): void
    {
        $this->resetPage();
    }

    public function updatedRaffleFilter(): void
    {
        $this->resetPage();
    }

    public function openTicketsModal(int $purchaseId): void
    {
        Gate::authorize('access-admin');

        Purchase::query()->findOrFail($purchaseId);

        $this->ticketsPurchaseId = $purchaseId;
        $this->ticketPage = 1;
        $this->showTicketsModal = true;
    }

    public function closeTicketsModal(): void
    {
        $this->showTicketsModal = false;
        $this->ticketsPurchaseId = null;
        $this->ticketPage = 1;
    }

    public function previousTicketPage(): void
    {
        $this->ticketPage = max(1, $this->ticketPage - 1);
    }

    public function nextTicketPage(): void
    {
        $this->ticketPage++;
    }

    public function render(): View
    {
        $reportQuery = $this->applyFilters(Purchase::query()->withCount('tickets'));
        $purchasesInReport = $reportQuery->get(['id', 'payment_method', 'payment_receipt_path', 'amount']);

        $purchases = $this->applyFilters(Purchase::query())
            ->with([
                'customer:id,full_name,address,phone',
                'raffle:id,name,theme_color',
            ])
            ->withCount('tickets')
            ->latest('paid_at')
            ->latest('id')
            ->paginate(15);

        $ticketsPurchase = null;
        $ticketNumbers = collect();
        $ticketPage = 1;
        $ticketPageCount = 1;
        $ticketTotal = 0;

        if ($this->showTicketsModal && $this->ticketsPurchaseId !== null) {
            $ticketsPurchase = Purchase::query()
                ->with(['customer:id,full_name', 'raffle:id,name'])
                ->find($this->ticketsPurchaseId);

            if ($ticketsPurchase !== null) {
                $allTicketNumbers = $ticketsPurchase->tickets()
                    ->orderBy('number')
                    ->pluck('number');

                $ticketTotal = $allTicketNumbers->count();
                $ticketPageCount = max(1, (int) ceil($ticketTotal / self::TICKETS_PER_PAGE));
                $this->ticketPage = $ticketPage = min(max(1, $this->ticketPage), $ticketPageCount);

                $ticketNumbers = $allTicketNumbers
                    ->slice(($ticketPage - 1) * self::TICKETS_PER_PAGE, self::TICKETS_PER_PAGE)
                    ->values();
            }
        }

        $totalsByMethod = collect(PaymentMethod::cases())
            ->mapWithKeys(function (PaymentMethod $method) use ($purchasesInReport): array {
                $methodPurchases = $purchasesInReport->filter(
                    fn (Purchase $purchase): bool => $purchase->payment_method === $method,
                );

                return [$method->value => [
                    'label' => $method->label(),
                    'purchases' => $methodPurchases->count(),
                    'tickets' => (int) $methodPurchases->sum(fn (Purchase $purchase): int => $purchase->tickets_count),
                    'amount' => (float) $methodPurchases->sum(fn (Purchase $purchase): float => (float) $purchase->amount),
                ]];
            });

        return view('livewire.admin.sales-report', [
            'purchases' => $purchases,
            'totalsByMethod' => $totalsByMethod,
            'totalAmount' => (float) $purchasesInReport->sum(fn (Purchase $purchase): float => (float) $purchase->amount),
            'totalTickets' => (int) $purchasesInReport->sum(fn (Purchase $purchase): int => $purchase->tickets_count),
            'totalReceipts' => $purchasesInReport->whereNotNull('payment_receipt_path')->count(),
            'paymentMethods' => PaymentMethod::options(),
            'raffles' => Raffle::query()->orderBy('draw_date')->get(['id', 'name']),
            'ticketsPurchase' => $ticketsPurchase,
            'ticketNumbers' => $ticketNumbers,
            'ticketPage' => $ticketPage,
            'ticketPageCount' => $ticketPageCount,
            'ticketTotal' => $ticketTotal,
        ]);
    }

    /**
     * @param  Builder<Purchase>  $query
     * @return Builder<Purchase>
     */
    private function applyFilters(Builder $query): Builder
    {
        $paymentMethod = PaymentMethod::tryFrom($this->paymentMethodFilter);

        if ($paymentMethod !== null) {
            $query->where('payment_method', $paymentMethod->value);
        }

        if (ctype_digit($this->raffleFilter)) {
            $query->where('raffle_id', (int) $this->raffleFilter);
        }

        return $query;
    }
}
