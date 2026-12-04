<div class="grid gap-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="grid gap-1">
            <flux:heading size="xl">Ventas y pagos</flux:heading>
            <flux:text>Consulta clientes, comprobantes de pago y boletos vendidos.</flux:text>
        </div>

        <a href="{{ route('admin.raffles') }}" wire:navigate class="rounded-lg border border-zinc-300 px-3 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">
            Administrar rifas
        </a>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <flux:card>
            <flux:text class="text-xs font-semibold uppercase tracking-wide text-zinc-500">Total recaudado</flux:text>
            <flux:heading size="xl" class="mt-2 tabular-nums">${{ number_format($totalAmount, 2) }} MXN</flux:heading>
            <flux:text class="mt-1">{{ $totalTickets }} boletos vendidos · {{ $totalReceipts }} comprobantes</flux:text>
        </flux:card>

        @foreach ($paymentMethods as $method)
            @php($methodTotals = $totalsByMethod[$method['value']])
            <flux:card>
                <flux:text class="text-xs font-semibold uppercase tracking-wide text-zinc-500">{{ $method['label'] }}</flux:text>
                <flux:heading size="xl" class="mt-2 tabular-nums">${{ number_format($methodTotals['amount'], 2) }} MXN</flux:heading>
                <flux:text class="mt-1">
                    {{ $methodTotals['purchases'] }} pagos · {{ $methodTotals['tickets'] }} boletos
                </flux:text>
            </flux:card>
        @endforeach
    </div>

    <flux:card>
        <div class="flex flex-wrap items-end gap-4">
            <flux:select wire:model.live="paymentMethodFilter" label="Tipo de pago" class="min-w-52">
                <option value="all" wire:key="filter-all">Todos los métodos</option>
                @foreach ($paymentMethods as $method)
                    <option value="{{ $method['value'] }}" wire:key="filter-{{ $method['value'] }}">{{ $method['label'] }}</option>
                @endforeach
            </flux:select>

            <flux:select wire:model.live="raffleFilter" label="Rifa" class="min-w-64">
                <option value="all" wire:key="raffle-filter-all">Todas las rifas</option>
                @foreach ($raffles as $raffle)
                    <option value="{{ $raffle->id }}" wire:key="raffle-filter-{{ $raffle->id }}">{{ $raffle->name }}</option>
                @endforeach
            </flux:select>
        </div>
    </flux:card>

    <flux:card>
        <flux:table :paginate="$purchases">
            <flux:table.columns>
                <flux:table.column>Cliente</flux:table.column>
                <flux:table.column>Dirección</flux:table.column>
                <flux:table.column>Rifa</flux:table.column>
                <flux:table.column>Método de pago</flux:table.column>
                <flux:table.column>Boletos</flux:table.column>
                <flux:table.column>Números</flux:table.column>
                <flux:table.column>Comprobante</flux:table.column>
                <flux:table.column>Monto</flux:table.column>
                <flux:table.column>Fecha de pago</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($purchases as $purchase)
                    <flux:table.row wire:key="purchase-{{ $purchase->id }}">
                        <flux:table.cell>
                            <span class="block font-semibold">{{ $purchase->customer->full_name }}</span>
                            <span class="block text-xs text-zinc-500">{{ $purchase->customer->phone }}</span>
                        </flux:table.cell>
                        <flux:table.cell>{{ $purchase->customer->address }}</flux:table.cell>
                        <flux:table.cell>{{ $purchase->raffle->name }}</flux:table.cell>
                        <flux:table.cell>
                            <flux:badge size="sm" :color="$purchase->payment_method->badgeColor()">
                                {{ $purchase->payment_method->label() }}
                            </flux:badge>
                        </flux:table.cell>
                        <flux:table.cell class="tabular-nums">{{ $purchase->tickets_count }}</flux:table.cell>
                        <flux:table.cell class="font-mono text-xs">
                            <div class="grid gap-1">
                                @foreach ($purchase->tickets->sortBy('number')->pluck('number')->chunk(10) as $ticketNumbers)
                                    <div class="whitespace-nowrap">{{ $ticketNumbers->join(', ') }}</div>
                                @endforeach
                            </div>
                        </flux:table.cell>
                        <flux:table.cell class="whitespace-nowrap">
                            @if ($purchase->payment_receipt_path !== null)
                                <a
                                    href="{{ route('admin.receipts.show', $purchase) }}"
                                    target="_blank"
                                    rel="noopener"
                                    class="font-medium text-red-600 underline-offset-4 hover:underline dark:text-red-400"
                                >
                                    Ver comprobante
                                </a>
                            @else
                                <span class="text-zinc-500 dark:text-zinc-400">Sin comprobante</span>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell class="whitespace-nowrap font-semibold tabular-nums">${{ number_format((float) $purchase->amount, 2) }}</flux:table.cell>
                        <flux:table.cell class="whitespace-nowrap">{{ $purchase->paid_at->format('d/m/Y H:i') }}</flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="9">No hay pagos registrados con los filtros seleccionados.</flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>
</div>
