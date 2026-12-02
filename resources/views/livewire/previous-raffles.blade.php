<x-slot:header>
    <flux:heading size="xl">{{ $selectedRaffle->name }}</flux:heading>
    <flux:text>Sorteo del {{ $selectedRaffle->draw_date->format('d/m/Y') }}</flux:text>
</x-slot:header>

@if ($selectedCount > 0)
    <div class="grid grid-cols-5 gap-2 sm:grid-cols-8 lg:grid-cols-10" wire:loading.class="opacity-60">
        @foreach ($tickets as $ticket)
            @php($isSelected = in_array($ticket->id, $selectedTicketIds, true))
            @php($isReservedByMe = in_array($ticket->id, $reservedByMe, true))
            <button
                type="button"
                wire:key="ticket-{{ $ticket->id }}"
                wire:click="toggleTicket({{ $ticket->id }})"
                @disabled($ticket->isSold())
                @class([
                    'flex h-14 items-center justify-center rounded-xl border font-mono text-sm font-bold transition',
                    'border-red-400 bg-red-50 text-red-700 ring-2 ring-red-500 ring-offset-1 hover:border-red-500 hover:bg-red-100 dark:border-red-700 dark:bg-red-950 dark:text-red-200 dark:ring-offset-zinc-900' => $isSelected,
                    'border-emerald-200 bg-white text-emerald-700 hover:border-emerald-500 hover:bg-emerald-50 dark:border-emerald-800 dark:bg-zinc-950 dark:text-emerald-300 dark:hover:bg-emerald-950' => ! $isSelected && ! $ticket->isSold(),
                    'border-amber-300 bg-amber-50 text-amber-700 hover:border-amber-500 hover:bg-amber-500 hover:bg-amber-100 dark:border-amber-800 dark:bg-zinc-950 dark:text-amber-300' => ! $isSelected && $isReservedByMe,
                    'cursor-not-allowed border-zinc-200 bg-zinc-100 text-zinc-400 line-through opacity-60 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-600' => ! $isSelected && ($ticket->isSold() || ($ticket->isReserved() && ! $isReservedByMe)),
                ])
                >
                    {{ $ticket->number }}
                </button>
        @endforeach
    </div>
@else
    <flux:callout variant="info" icon="exclamation-circle">
        <flux:callout.text>No hay boletos disponibles para este sorteo.</flux:callout.text>
    </flux:callout>
@endif

<div class="mt-4">
    {{ $tickets->links() }}
</div>
</x-slot:content>

<x-slot:name>
    <flux:heading size="2xl">{{ $selectedRaffle->name }}</flux:heading>
</x-slot:name>

<x-slot:text>
    <flux:text>Elige todos los números que quieras.</flux:text>
</x-slot:text>

@if (! empty($prizeImages))
    <div class="grid gap-3 rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 sm:p-8">
        <flux:heading size="lg">Imágenes del premio</flux:heading>
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($prizeImages as $index => $prizeImageUrl)
                <img
                    wire:key="prize-image-{{ $index }}"
                    src="{{ $prizeImageUrl }}"
                    alt="Premio: {{ $selectedRaffle->prize }}"
                    loading="lazy"
                    class="h-48 w-full rounded-xl border border-zinc-200 object-cover dark:border-zinc-800"
                >
            @endforeach
        </div>
    </div>
@endif
</div>

@section:name>
    <flux:heading size="2xl">{{ $selectedRaffle->name }}</flux:heading>
</x-slot:name>

@section:text>
    <flux:text>Elige todos los números que quieras.</flux:text>
</x-slot:text>

@if (! empty($prizeImages))
    <div class="grid gap-3 rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 sm:p-8">
        <flux:heading size="lg">Imágenes del premio</flux:heading>
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($prizeImages as $index => $prizeImageUrl)
                <img
                    wire:key="prize-image-{{ $index }}"
                    src="{{ $prizeImageUrl }}"
                    alt="Premio: {{ $selectedRaffle->prize }}"
                    loading="lazy"
                    class="h-48 w-full rounded-xl border border-zinc-200 object-cover dark:border-zinc-800"
                >
            @endforeach
        </div>
    </div>
@endif
</div>

@if ($raffles->isEmpty())
    <flux:callout variant="warning" icon="exclamation-triangle">
        <flux:callout.heading>Sin sorteos anteriores</flux:callout.heading>
        <flux:callout.text>Aún no hay sorteos realizados. Vuelve pronto para ver los resultados.</flux:callout.text>
    </flux:callout>
@else
    <section class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_340px]">
        <div class="grid gap-6">
            <div class="grid gap-6 rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 sm:p-8">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="grid gap-2">
                        <flux:heading size="2xl">{{ $raffles->first()->name }}</flux:heading>
                        <flux:text>Rifas realizadas previamente</flux:text>
                    </div>

                    @if ($raffles->count() > 1)
                        <flux:select wire:model.live="selectedRaffleId" label="Sorteo" class="min-w-56">
                            @foreach ($raffles as $raffle)
                                <option value="{{ $raffle->id }}" wire:key="raffle-option-{{ $raffle->id }}">
                                    {{ $raffle->name }} · {{ $raffle->draw_date->format('d/m/Y') }}
                                </option>
                            @endforeach
                        </flux:select>
                    @endif
                </div>
            </div>

            <div class="grid gap-4 rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="grid gap-1">
                        <flux:heading size="lg" class="text-zinc-700 dark:text-zinc-300">Números de boletos</flux:heading>
                        <flux:text class="text-zinc-500 dark:text-zinc-400">Busca el número que quieres y haz clic para seleccionarlo.</flux:text>
                    </div>

                    <div class="flex flex-wrap items-center gap-4 text-xs font-medium">
                        <span class="flex items-center gap-2">
                            <span class="size-3 rounded border border-emerald-500 bg-emerald-50 dark:bg-emerald-950"></span>
                            Disponible
                        </span>
                        <span class="flex items-center gap-2">
                            <span class="size-3 rounded border border-red-500 bg-red-50 dark:bg-red-950"></span>
                            Seleccionado
                        </span>
                    </div>
                </div>

                <div class="flex flex-wrap items-end gap-3">
                    <flux:field class="min-w-64 flex-1 sm:max-w-xs">
                        <flux:label class="text-zinc-600 dark:text-zinc-300">Buscar número</flux:label>
                        <flux:input
                            wire:model.live.debounce.300ms="ticketSearch"
                            icon="magnifying-glass"
                            placeholder="Ej. 00007"
                            inputmode="numeric"
                        />
                        <flux:text class="text-xs text-zinc-500 dark:text-zinc-400">Puedes escribir el número con o sin ceros iniciales.</flux:text>
                    </flux:field>

                    @if (trim($ticketSearch) !== '')
                        <flux:button wire:click="clearTicketSearch" class="px-3 py-1.5 text-sm font-medium text-zinc-600 hover:bg-zinc-100 dark:hover:bg-zinc-800 dark:text-zinc-300 rounded">
                            Limpiar búsqueda
                        </flux:button>
                        <flux:text class="pb-2">
                            {{ $tickets->total() }} {{ $tickets->total() === 1 ? 'resultado' : 'resultados' }}
                        </flux:text>
                    @endif
                </div>

                <flux:error name="ticket" />

                @if ($tickets->isEmpty())
                    <flux:callout variant="warning" icon="exclamation-triangle">
                        <flux:callout.text>
                            @if (trim($ticketSearch) !== '')
                                No se encontró un boleto con el número "{{ $ticketSearch }}". Revisa el número o limpia la búsqueda.
                            @else
                                Esta rifa aún no tiene boletos disponibles.
                            @endif
                        </flux:callout.text>
                    </flux:callout>
                @else
                    <div class="grid grid-cols-5 gap-2 sm:grid-cols-8 lg:grid-cols-10" wire:loading.class="opacity-60">
                        @foreach ($tickets as $ticket)
                            @php($isSelected = in_array($ticket->id, $selectedTicketIds, true))
                            @php($isReservedByMe = in_array($ticket->id, $reservedByMe, true))
                            <button
                                type="button"
                                wire:key="ticket-{{ $ticket->id }}"
                                wire:click="toggleTicket({{ $ticket->id }})"
                                @disabled($ticket->isSold())
                                @class([
                                    'flex h-14 items-center justify-center rounded-xl border font-mono text-sm font-bold transition',
                                    'border-red-400 bg-red-50 text-red-700 ring-2 ring-red-500 ring-offset-1 hover:border-red-500 hover:bg-red-100 dark:border-red-700 dark:bg-red-950 dark:text-red-200 dark:ring-offset-zinc-900' => $isSelected,
                                    'border-emerald-200 bg-white text-emerald-700 hover:border-emerald-500 hover:bg-emerald-50 dark:border-emerald-800 dark:bg-zinc-950 dark:text-emerald-300 dark:hover:bg-emerald-950' => ! $isSelected && ! $ticket->isSold(),
                                    'border-amber-300 bg-amber-50 text-amber-700 hover:border-amber-500 hover:bg-amber-500 hover:bg-amber-100 dark:border-amber-800 dark:bg-zinc-950 dark:text-amber-300' => ! $isSelected && $isReservedByMe,
                                ])
                                >
                                    {{ $ticket->number }}
                                </button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <aside class="lg:col-span-2 grid content-start gap-4">
            <flux:card class="bg-white dark:bg-stone-950 rounded-2xl p-6 shadow-sm dark:border-zinc-700">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <flux:heading size="lg" class="text-zinc-800 dark:text-zinc-100">Tu compra</flux:heading>

                    @if ($selectedCount > 0)
                        <flux:button size="xs" variant="ghost" wire:click="clearSelection" class="px-2 py-1 text-xs text-zinc-500 dark:text-zinc-400 rounded">
                            Limpiar
                        </flux:button>
                    @endif
                </div>

                @if ($selectedCount === 0)
                    <p class="text-zinc-500 dark:text-zinc-400 text-sm mb-3">Todavía no has elegido números. Haz clic en los que quieras comprar.</p>
                @else
                    <div class="mt-3 flex flex-wrap gap-1">
                        @foreach ($selectedNumbers as $number)
                            <flux:badge wire:key="selected-number-{{ $number }}" color="red" class="font-mono text-xs"> {{ $number }} </flux:badge>
                        @endforeach
                    </div>
                @endif

                <dl class="mt-4 grid gap-3 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-zinc-500 dark:text-zinc-400">Boletos seleccionados</dt>
                        <dd class="font-semibold text-zinc-800 dark:text-zinc-200">{{ $selectedCount }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-zinc-500 dark:text-zinc-400">Precio unitario</dt>
                        <dd class="font-semibold text-zinc-800 dark:text-zinc-200">$0.00 MXN</dd>
                    </div>

                    @if ($appliedPackage !== null)
                        <div class="flex justify-between gap-4">
                            <dt class="text-zinc-500 dark:text-zinc-400">{{ $appliedPackage->name }}</dt>
                            <dd class="font-semibold text-emerald-600 dark:text-emerald-400">-${{ number_format($savings, 2) }}</dd>
                        </div>
                    @endif

                    <div class="flex justify-between gap-4 border-t border-zinc-200 pt-3 dark:border-zinc-700">
                        <dt class="font-semibold text-zinc-600 dark:text-zinc-400">Total a pagar</dt>
                        <dd class="font-bold text-red-600 dark:text-red-500">$0.00 MXN</dd>
                    </div>
                </dl>
            </flux:card>

            @if ($packages->isNotEmpty())
                <flux:card class="bg-white dark:bg-stone-950 rounded-2xl p-6 shadow-sm dark:border-zinc-700">
                    <flux:heading size="lg" class="text-zinc-800 dark:text-zinc-100 mb-2">Paquetes con precio especial</flux:heading>
                    <flux:text class="text-zinc-500 dark:text-zinc-400 mb-4">Elige exactamente la cantidad de números del paquete y el precio se aplica automáticamente.</flux:text>

                    <div class="mt-4 grid gap-2">
                        @foreach ($packages as $package)
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-zinc-200 px-3 py-2 dark:border-zinc-700" wire:key="package-{{ $package->id }}">
                                <div>
                                    <span class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">{{ $package->name }}</span>
                                    <span class="block text-xs text-zinc-500 dark:text-zinc-400">{{ $package->quantity }} boletos</span>
                                </div>
                                <span class="font-bold tabular-nums text-zinc-800 dark:text-zinc-200">$0.00</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <flux:card class="bg-white dark:bg-stone-950 rounded-2xl p-6 shadow-sm dark:border-zinc-700">
                    <flux:heading size="lg" class="text-zinc-800 dark:text-zinc-100 mb-4">¿Cómo participar?</flux:heading>
                    <ol class="mt-4 grid gap-3 text-sm text-zinc-600 dark:text-zinc-400">
                        <li class="flex gap-3"><span class="font-bold text-red-600">1.</span> Selecciona uno o varios números disponibles.</li>
                        <li class="flex gap-3"><span class="font-bold text-red-600">2.</span> Captura tu nombre, dirección, teléfono y estado.</li>
                        <li class="flex gap-3"><span class="font-bold text-red-600">3.</span> Deposita el total en una de nuestras cuentas bancarias.</li>
                        <li class="flex gap-3"><span class="font-bold text-red-600">4.</span> Sube la imagen de tu comprobante y confirma.</li>
                    </ol>

                    <flux:button class="mt-4 w-full px-4 py-2 text-sm font-medium text-zinc-600 hover:bg-zinc-100 dark:hover:bg-zinc-800 dark:text-zinc-300 rounded">
                        <span class="inline-flex items-center gap-2">
                            <svg class="size-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Ver cuentas bancarias
                        </span>
                    </flux:button>

                    <flux:button wire:click="closeWindow" variant="outline" class="mt-4 w-full px-4 py-2 text-sm font-medium text-zinc-600 hover:bg-zinc-100 dark:hover:bg-zinc-800 dark:text-zinc-300 rounded">
                        Cerrar
                    </flux:button>
                </flux:card>
            </aside>
        </section>
    @endif
</x-slot:description>
</x-slot:content>