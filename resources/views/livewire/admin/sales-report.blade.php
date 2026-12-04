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
                        <flux:table.cell class="tabular-nums">
                            <button
                                type="button"
                                wire:click="openTicketsModal({{ $purchase->id }})"
                                class="inline-flex items-center justify-center whitespace-nowrap rounded-lg px-2.5 py-1.5 text-xs font-semibold ring-1 ring-inset transition {{ $purchase->raffle->theme()->softButton() }}"
                            >
                                Ver {{ $purchase->tickets_count }}
                            </button>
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
                        <flux:table.cell colspan="8">No hay pagos registrados con los filtros seleccionados.</flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>

    <flux:modal wire:model="showTicketsModal" class="max-w-xl">
        @if ($ticketsPurchase !== null)
            <div class="grid gap-6">
                <div class="grid gap-1">
                    <flux:heading size="lg">Números de boletos</flux:heading>
                    <flux:text>
                        {{ $ticketsPurchase->customer->full_name }} · {{ $ticketsPurchase->raffle->name }}
                    </flux:text>
                    <flux:text>
                        {{ $ticketTotal }} {{ $ticketTotal === 1 ? 'boleto comprado' : 'boletos comprados' }}
                    </flux:text>
                </div>

                @if ($ticketNumbers->isNotEmpty())
                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-5">
                        @foreach ($ticketNumbers as $ticketNumber)
                            <div
                                wire:key="ticket-number-{{ $ticketPage }}-{{ $loop->index }}-{{ $ticketNumber }}"
                                class="rounded-lg border border-zinc-200 px-3 py-2 text-center font-mono text-sm font-semibold tabular-nums dark:border-zinc-700"
                            >
                                {{ $ticketNumber }}
                            </div>
                        @endforeach
                    </div>
                @else
                    <flux:text>Esta compra no tiene boletos registrados.</flux:text>
                @endif

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <flux:text>Página {{ $ticketPage }} de {{ $ticketPageCount }}</flux:text>

                    <div class="flex gap-2">
                        <flux:button
                            type="button"
                            size="sm"
                            variant="outline"
                            wire:click="previousTicketPage"
                            :disabled="$ticketPage <= 1"
                        >
                            Anterior
                        </flux:button>

                        <flux:button
                            type="button"
                            size="sm"
                            variant="outline"
                            wire:click="nextTicketPage"
                            :disabled="$ticketPage >= $ticketPageCount"
                        >
                            Siguiente
                        </flux:button>
                    </div>
                </div>

                <div class="flex justify-end">
                    <flux:button type="button" wire:click="closeTicketsModal">Cerrar</flux:button>
                </div>
            </div>
        @endif
    </flux:modal>
</div>
