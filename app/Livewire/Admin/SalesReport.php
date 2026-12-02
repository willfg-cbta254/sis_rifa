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

    public string $paymentMethodFilter = 'all';

    public string $raffleFilter = 'all';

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

    public function render(): View
    {
        $reportQuery = $this->applyFilters(Purchase::query()->withCount('tickets'));
        $purchasesInReport = $reportQuery->get(['id', 'payment_method', 'payment_receipt_path', 'amount']);

        $purchases = $this->applyFilters(Purchase::query())
            ->with([
                'customer:id,full_name,address,phone',
                'raffle:id,name',
                'tickets:id,purchase_id,number',
            ])
            ->withCount('tickets')
            ->latest('paid_at')
            ->latest('id')
            ->paginate(15);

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
