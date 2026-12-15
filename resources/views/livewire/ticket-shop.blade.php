<div class="grid gap-6">

    @if (session('status'))
        <flux:callout variant="success" icon="check-circle" heading="{{ session('status') }}" />
    @endif

    @if (! $cookieAccepted)
        <div class="fixed inset-x-0 bottom-0 z-50 px-4 pb-4">
            <div class="mx-auto flex w-full max-w-3xl flex-col items-start gap-3 rounded-2xl border border-zinc-200 bg-white/95 p-4 text-sm font-medium text-zinc-700 shadow-xl backdrop-blur dark:border-zinc-800 dark:bg-zinc-900/95 dark:text-zinc-300 sm:flex-row sm:items-center sm:justify-between">
                <span class="flex items-start gap-2">
                    <svg class="mt-0.5 size-4 shrink-0 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3 4.5 6v6c0 4.4 3.1 7.9 7.5 9 4.4-1.1 7.5-4.6 7.5-9V6L12 3Z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m9 12 2.2 2.2L15.5 10"/></svg>
                    <span>
                        Por favor, <a href="{{ route('aviso-privacidad') }}" class="font-semibold {{ $theme->accent() }} underline-offset-2 hover:underline" target="_blank">revisa nuestro aviso de privacidad</a> y el <a href="{{ route('aviso-datos') }}" class="font-semibold {{ $theme->accent() }} underline-offset-2 hover:underline" target="_blank">manejo de tus datos</a>.
                    </span>
                </span>

                <button
                    type="button"
                    wire:click="acceptCookies"
                    class="shrink-0 rounded-full bg-zinc-900 px-4 py-2 text-xs font-bold text-white transition hover:bg-zinc-700 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200"
                >
                    Entendido
                </button>
            </div>
        </div>
    @endif

    @if ($raffles->isEmpty())
        <flux:callout variant="warning" icon="exclamation-triangle">
            <flux:callout.heading>Sin rifas activas</flux:callout.heading>
            <flux:callout.text>El administrador aún no ha activado ningún sorteo. Vuelve pronto para elegir tus números.</flux:callout.text>
        </flux:callout>
    @else
        <section id="inicio" class="relative overflow-hidden rounded-3xl bg-gradient-to-br {{ $theme->heroGradient() }} text-white shadow-xl {{ $theme->heroShadow() }}">
            <div class="pointer-events-none absolute -right-24 -top-24 size-72 rounded-full bg-white/10 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-16 size-80 rounded-full bg-black/10 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(255,255,255,0.16),transparent_45%)]" aria-hidden="true"></div>

            <div class="relative grid gap-8 p-6 sm:p-10 lg:grid-cols-[minmax(0,1.1fr)_minmax(0,0.9fr)] lg:items-center">
                <div class="grid gap-6">
                    <div class="flex flex-wrap items-center gap-3">
                        @if ($canBuyTickets)
                            <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-xs font-bold uppercase tracking-[0.16em] ring-1 ring-inset ring-white/25">
                                <span class="relative flex size-2">
                                    <span class="absolute inline-flex size-full animate-ping rounded-full bg-emerald-300 opacity-75"></span>
                                    <span class="relative inline-flex size-2 rounded-full bg-emerald-300"></span>
                                </span>
                                Rifa activa
                            </span>
                        @else
                            <span class="inline-flex items-center gap-2 rounded-full bg-amber-300/20 px-3 py-1 text-xs font-bold uppercase tracking-[0.16em] text-amber-100 ring-1 ring-inset ring-amber-200/40">
                                <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0"/></svg>
                                Sorteo finalizado
                            </span>
                        @endif

                        @if ($raffles->count() > 1)
                            <label for="raffle-selector" class="sr-only">Elegir sorteo</label>
                            <select
                                id="raffle-selector"
                                wire:model.live="selectedRaffleId"
                                class="rounded-full border-0 bg-white/15 px-4 py-2 text-xs font-bold text-white ring-1 ring-inset ring-white/25 focus:ring-2 focus:ring-white focus:outline-none"
                            >
                                @foreach ($raffles as $raffle)
                                    <option value="{{ $raffle->id }}" wire:key="raffle-option-{{ $raffle->id }}" class="text-zinc-900">
                                        {{ $raffle->name }} · {{ $raffle->draw_date->format('d/m/Y') }}@if ($raffle->winner_published_at !== null) · Finalizado @endif
                                    </option>
                                @endforeach
                            </select>
                        @endif
                    </div>

                    <div class="grid gap-3">
                        <p class="text-[11px] font-bold uppercase tracking-[0.3em] text-white/70">Sorteos Pérez · Boletos en línea</p>
                        <h1 class="text-3xl font-black leading-tight tracking-tight sm:text-4xl lg:text-5xl">{{ $selectedRaffle->name }}</h1>
                        <p class="max-w-2xl text-base leading-relaxed text-white/85 sm:text-lg">{{ $selectedRaffle->prize }}</p>
                    </div>

                    <dl class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                        <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-inset ring-white/15">
                            <dt class="text-[11px] font-bold uppercase tracking-[0.14em] text-white/65">Precio por boleto</dt>
                            <dd class="mt-1 text-xl font-extrabold tabular-nums">${{ number_format($unitPrice, 2) }} <span class="text-xs font-semibold text-white/70">MXN</span></dd>
                        </div>
                        <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-inset ring-white/15">
                            <dt class="text-[11px] font-bold uppercase tracking-[0.14em] text-white/65">Fecha del sorteo</dt>
                            <dd class="mt-1 text-xl font-extrabold">{{ $selectedRaffle->draw_date->format('d/m/Y') }}</dd>
                        </div>
                        <div class="col-span-2 rounded-2xl bg-white/10 p-4 ring-1 ring-inset ring-white/15 sm:col-span-1">
                            <dt class="text-[11px] font-bold uppercase tracking-[0.14em] text-white/65">Boletos disponibles</dt>
                            <dd class="mt-1 text-xl font-extrabold tabular-nums">{{ number_format($availableTicketCount) }}</dd>
                        </div>
                    </dl>

                    <div class="grid gap-2">
                        <div class="flex items-center justify-between gap-3 text-sm">
                            <span class="font-bold">Venta de boletos</span>
                            <span class="font-semibold text-white/80">{{ $soldPercentage }}% vendido</span>
                        </div>
                        <div class="h-3 overflow-hidden rounded-full bg-black/20 ring-1 ring-inset ring-white/10" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $soldPercentage }}" aria-label="Porcentaje de boletos vendidos">
                            <div class="h-full rounded-full bg-gradient-to-r from-white {{ $theme->progress() }} transition-all" style="width: {{ min(100, $soldPercentage) }}%"></div>
                        </div>
                        <p class="text-xs font-medium text-white/70">
                            {{ number_format($soldTicketCount) }} {{ $soldTicketCount === 1 ? 'vendido' : 'vendidos' }} de {{ number_format($selectedRaffle->ticket_count) }} boletos.
                        </p>
                    </div>

                    @if ($countdownTargetIso !== null && $canBuyTickets)
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="text-[11px] font-bold uppercase tracking-[0.18em] text-white/65">Cierra en</span>
                            <div
                                class="flex gap-2"
                                x-data="{
                                    target: new Date('{{ $countdownTargetIso }}').getTime(),
                                    now: Date.now(),
                                    init() { setInterval(() => this.now = Date.now(), 1000) },
                                    get remaining() { return Math.max(0, this.target - this.now) },
                                    get days() { return Math.floor(this.remaining / 86400000) },
                                    get hours() { return Math.floor(this.remaining / 3600000) % 24 },
                                    get minutes() { return Math.floor(this.remaining / 60000) % 60 },
                                    get seconds() { return Math.floor(this.remaining / 1000) % 60 }
                                }"
                            >
                                <div class="grid w-14 justify-items-center rounded-xl bg-white/10 px-2 py-2 ring-1 ring-inset ring-white/15">
                                    <span class="text-lg font-extrabold tabular-nums" x-text="String(days).padStart(2, '0')">00</span>
                                    <span class="text-[9px] font-bold uppercase tracking-[0.14em] text-white/60">Días</span>
                                </div>
                                <div class="grid w-14 justify-items-center rounded-xl bg-white/10 px-2 py-2 ring-1 ring-inset ring-white/15">
                                    <span class="text-lg font-extrabold tabular-nums" x-text="String(hours).padStart(2, '0')">00</span>
                                    <span class="text-[9px] font-bold uppercase tracking-[0.14em] text-white/60">Horas</span>
                                </div>
                                <div class="grid w-14 justify-items-center rounded-xl bg-white/10 px-2 py-2 ring-1 ring-inset ring-white/15">
                                    <span class="text-lg font-extrabold tabular-nums" x-text="String(minutes).padStart(2, '0')">00</span>
                                    <span class="text-[9px] font-bold uppercase tracking-[0.14em] text-white/60">Min</span>
                                </div>
                                <div class="grid w-14 justify-items-center rounded-xl bg-white/10 px-2 py-2 ring-1 ring-inset ring-white/15">
                                    <span class="text-lg font-extrabold tabular-nums" x-text="String(seconds).padStart(2, '0')">00</span>
                                    <span class="text-[9px] font-bold uppercase tracking-[0.14em] text-white/60">Seg</span>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="flex flex-wrap gap-3">
                        @if ($canBuyTickets)
                            <a href="#boletos" class="inline-flex items-center gap-2 rounded-full bg-white px-5 py-3 text-sm font-extrabold {{ $theme->heroButton() }} shadow-lg transition hover:-translate-y-0.5">
                                Elegir mis números
                                <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                            </a>
                        @elseif ($winner !== null)
                            <a href="#resultado" class="inline-flex items-center gap-2 rounded-full bg-white px-5 py-3 text-sm font-extrabold {{ $theme->heroButton() }} shadow-lg transition hover:-translate-y-0.5">
                                Ver número ganador
                                <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                            </a>
                        @endif

                        <a href="#como-participar" class="inline-flex items-center gap-2 rounded-full px-5 py-3 text-sm font-bold text-white ring-1 ring-inset ring-white/30 transition hover:bg-white/10">
                            Cómo participar
                        </a>
                    </div>
                </div>

                <div class="grid gap-3">
                    @if (! empty($prizeImages))
                        <div class="overflow-hidden rounded-2xl border border-white/20 bg-white/10 shadow-2xl {{ $theme->heroCardShadowStrong() }}">
                            <img
                                src="{{ $prizeImages[0] }}"
                                alt="Premio: {{ $selectedRaffle->prize }}"
                                class="h-64 w-full object-cover sm:h-80 lg:h-[22rem]"
                            >
                        </div>

                        @if (count($prizeImages) > 1)
                            <div class="grid grid-cols-3 gap-2">
                                @foreach (array_slice($prizeImages, 1, 3) as $index => $prizeImageUrl)
                                    <img
                                        wire:key="hero-prize-{{ $index }}"
                                        src="{{ $prizeImageUrl }}"
                                        alt="Premio: {{ $selectedRaffle->prize }}"
                                        loading="lazy"
                                        class="h-20 w-full rounded-xl border border-white/20 object-cover"
                                    >
                                @endforeach
                            </div>
                        @endif
                    @else
                        <div class="grid min-h-64 place-items-center rounded-2xl border border-white/20 bg-white/10 p-8 text-center shadow-2xl {{ $theme->heroCardShadow() }}">
                            <div class="grid justify-items-center gap-3">
                                <span class="grid size-16 place-items-center rounded-full bg-white/15 ring-1 ring-inset ring-white/25">
                                    <svg class="size-8" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0"/></svg>
                                </span>
                                <p class="text-[11px] font-bold uppercase tracking-[0.25em] text-white/60">Premio principal</p>
                                <p class="text-xl font-extrabold leading-tight">{{ $selectedRaffle->prize }}</p>
                                <p class="text-sm text-white/70">Sorteo del {{ $selectedRaffle->draw_date->format('d/m/Y') }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        @if ($winner !== null)
            <section id="resultado" class="grid gap-4 rounded-3xl border-2 border-amber-300 bg-gradient-to-r from-amber-50 to-yellow-50 p-6 shadow-sm dark:border-amber-600 dark:from-amber-950 dark:to-yellow-950 sm:p-8">
                <div class="flex items-center gap-4">
                    <span class="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-400 to-yellow-500 text-white shadow-lg shadow-amber-500/30">
                        <svg class="size-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0"/>
                        </svg>
                    </span>

                    <div class="grid gap-1">
                        <flux:heading size="lg" class="text-amber-900 dark:text-amber-100">
                            ¡Ya tenemos número ganador!
                        </flux:heading>
                        <p class="text-sm text-amber-800 dark:text-amber-200">
                            El boleto ganador de {{ $selectedRaffle->name }} es
                            <strong class="ml-1 font-mono text-2xl font-extrabold text-amber-900 dark:text-amber-50">{{ $winner['number'] }}</strong>
                        </p>
                    </div>
                </div>

                @if ($winner['customer_name'])
                    <flux:text class="text-amber-800 dark:text-amber-200">
                        ¡Felicidades a <strong>{{ $winner['customer_name'] }}</strong>!
                        @if ($winner['published_at'] !== null)
                            Resultado publicado el {{ $winner['published_at']->format('d/m/Y') }}.
                        @endif
                    </flux:text>
                @endif
            </section>
        @endif

        @if ($canBuyTickets)
            <section id="boletos" class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_340px]">
                <div class="grid gap-6">
                    <div class="grid gap-5 rounded-3xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 sm:p-7">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="grid gap-1">
                                <flux:heading size="lg" class="text-zinc-800 dark:text-zinc-100">Números de boletos</flux:heading>
                                <flux:text class="text-zinc-500 dark:text-zinc-400">Busca el número que quieres y haz clic para seleccionarlo.</flux:text>
                            </div>

                            <div class="flex flex-wrap items-center gap-3 text-xs font-medium">
                                <span class="flex items-center gap-1.5">
                                    <span class="size-3 rounded border border-blue-500 bg-blue-50 dark:bg-blue-950"></span>
                                    Disponible
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <span class="size-3 rounded border {{ $theme->legend() }}"></span>
                                    Seleccionado
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <span class="size-3 rounded border border-amber-500 bg-amber-50 dark:bg-amber-950"></span>
                                    Apartado
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <span class="size-3 rounded border border-green-500 bg-green-50 dark:bg-green-950"></span>
                                    Vendido
                                </span>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-end gap-3">
                            <flux:field class="min-w-56 flex-1 sm:max-w-xs">
                                <flux:label class="text-zinc-600 dark:text-zinc-300">Buscar número</flux:label>
                                <flux:input
                                    wire:model.live.debounce.300ms="ticketSearch"
                                    icon="magnifying-glass"
                                    placeholder="Ej. 00007"
                                    inputmode="numeric"
                                />
                                <flux:text class="text-xs text-zinc-500 dark:text-zinc-400">Puedes escribir el número con o sin ceros iniciales.</flux:text>
                            </flux:field>

                            <flux:field class="w-28">
                                <flux:label class="text-zinc-600 dark:text-zinc-300">Cantidad</flux:label>
                                <flux:input wire:model.number="randomTicketQuantity" type="number" min="1" max="{{ $maxTickets }}" />
                            </flux:field>

                            <button
                                type="button"
                                wire:click="selectRandomTickets"
                                class="inline-flex h-10 items-center gap-2 rounded-full bg-zinc-900 px-4 text-sm font-bold text-white transition hover:bg-zinc-700 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200"
                            >
                                <svg class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
                                Elegir al azar
                            </button>

                            @if (trim($ticketSearch) !== '')
                                <button
                                    type="button"
                                    wire:click="clearTicketSearch"
                                    class="inline-flex h-10 items-center rounded-full px-3 text-sm font-semibold text-zinc-500 transition hover:bg-zinc-100 hover:text-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-white"
                                >
                                    Limpiar búsqueda
                                </button>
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
                            <div class="grid grid-cols-4 gap-2 sm:grid-cols-6 sm:gap-3 lg:grid-cols-8 xl:grid-cols-10" wire:loading.class="opacity-60">
                                @foreach ($tickets as $ticket)
                                    @php
                                        $ticketClasses = ['flex h-14 items-center justify-center rounded-xl border font-mono text-sm font-bold transition sm:h-16 sm:text-base'];
                                        if (in_array($ticket->id, $selectedTicketIds, true)) {
                                            $ticketClasses[] = $theme->selectedTicket();
                                        } elseif (! $ticket->isSold()) {
                                            if (in_array($ticket->id, $isReservedByMe, true)) {
                                                $ticketClasses[] = 'border-amber-300 bg-amber-50 text-amber-700 hover:border-amber-500 hover:bg-amber-100 dark:border-amber-800 dark:bg-zinc-950 dark:text-amber-300';
                                            } else {
                                                $ticketClasses[] = 'border-blue-200 bg-white text-blue-700 hover:border-blue-500 hover:bg-blue-50 dark:border-blue-800 dark:bg-zinc-950 dark:text-blue-300 dark:hover:bg-blue-950';
                                            }
                                        } else {
                                            $ticketClasses[] = 'cursor-not-allowed border-green-200 bg-green-50 text-green-700 opacity-70 dark:border-green-800 dark:bg-green-950 dark:text-green-300';
                                        }
                                    @endphp
                                    <button
                                        type="button"
                                        wire:key="ticket-{{ $ticket->id }}"
                                        wire:click="toggleTicket({{ $ticket->id }})"
                                        @disabled($ticket->isSold())
                                        class="{{ implode(' ', $ticketClasses) }}"
                                    >
                                        {{ $ticket->number }}
                                    </button>
                                @endforeach
                            </div>
                        @endif

                        <div class="mt-1">
                            {{ $tickets->links() }}
                        </div>
                    </div>
                </div>

                <aside class="grid content-start gap-4 lg:sticky lg:top-24">
                    <div class="grid gap-4 rounded-3xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                        <div class="flex items-center justify-between gap-2">
                            <flux:heading size="lg" class="text-zinc-800 dark:text-zinc-100">Tu compra</flux:heading>

                            @if ($selectedCount > 0)
                                <button
                                    type="button"
                                    wire:click="clearSelection"
                                    class="rounded-full px-3 py-1 text-xs font-bold text-zinc-500 transition hover:bg-zinc-100 hover:text-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-white"
                                >
                                    Limpiar
                                </button>
                            @endif
                        </div>

                        @if ($selectedCount === 0)
                            <p class="text-sm text-zinc-500 dark:text-zinc-400">Todavía no has elegido números. Haz clic en los que quieras comprar.</p>
                        @else
                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($selectedNumbers as $number)
                                    <span wire:key="selected-number-{{ $number }}" class="rounded-lg {{ $theme->softBadge() }} px-2 py-1 font-mono text-xs font-bold ring-1 ring-inset">{{ $number }}</span>
                                @endforeach
                            </div>

                            <dl class="grid gap-3 text-sm">
                                <div class="flex justify-between gap-4">
                                    <dt class="text-zinc-500 dark:text-zinc-400">Boletos seleccionados</dt>
                                    <dd class="font-bold tabular-nums text-zinc-800 dark:text-zinc-200">{{ $selectedCount }}</dd>
                                </div>
                                <div class="flex justify-between gap-4">
                                    <dt class="text-zinc-500 dark:text-zinc-400">Precio unitario</dt>
                                    <dd class="font-bold tabular-nums text-zinc-800 dark:text-zinc-200">${{ number_format($unitPrice, 2) }} MXN</dd>
                                </div>

                                @if ($appliedPackage !== null)
                                    <div class="flex justify-between gap-4">
                                        <dt class="text-zinc-500 dark:text-zinc-400">{{ $appliedPackage->name }}</dt>
                                        <dd class="font-bold tabular-nums text-emerald-600 dark:text-emerald-400">-${{ number_format($savings, 2) }}</dd>
                                    </div>
                                @endif

                                <div class="flex justify-between gap-4 border-t border-zinc-200 pt-3 dark:border-zinc-700">
                                    <dt class="font-bold text-zinc-600 dark:text-zinc-300">Total a pagar</dt>
                                    <dd class="text-lg font-extrabold tabular-nums {{ $theme->accent() }}">${{ number_format($total, 2) }} MXN</dd>
                                </div>
                            </dl>

                            <flux:button wire:click="openCheckout" class="w-full rounded-full bg-gradient-to-r {{ $theme->cta() }} px-4 py-3 text-sm font-extrabold text-white shadow-md transition">
                                Continuar con la compra
                            </flux:button>
                        @endif
                    </div>

                    @if ($packages->isNotEmpty())
                        <div class="grid gap-3 rounded-3xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                            <div class="grid gap-1">
                                <flux:heading size="lg" class="text-zinc-800 dark:text-zinc-100">Paquetes con precio especial</flux:heading>
                                <flux:text class="text-sm text-zinc-500 dark:text-zinc-400">Elige exactamente la cantidad de números del paquete y el precio se aplica automáticamente.</flux:text>
                            </div>

                            <div class="grid gap-2">
                                @foreach ($packages as $package)
                                    <div class="flex items-center justify-between gap-3 rounded-2xl border border-zinc-200 px-3 py-2.5 dark:border-zinc-700" wire:key="package-{{ $package->id }}">
                                        <div>
                                            <span class="block text-sm font-bold text-zinc-700 dark:text-zinc-300">{{ $package->name }}</span>
                                            <span class="block text-xs text-zinc-500 dark:text-zinc-400">
                                                @if ($package->min_quantity === $package->max_quantity)
                                                    {{ $package->min_quantity }} boletos
                                                @else
                                                    De {{ $package->min_quantity }} a {{ $package->max_quantity }} boletos
                                                @endif
                                            </span>
                                        </div>
                                        <span class="font-extrabold tabular-nums {{ $theme->accent() }}">${{ number_format((float) $package->price, 2) }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="grid gap-4 rounded-3xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                        <flux:heading size="lg" class="text-zinc-800 dark:text-zinc-100">¿Cómo participar?</flux:heading>
                        <ol class="grid gap-3 text-sm text-zinc-600 dark:text-zinc-400">
                            <li class="flex gap-3"><span class="font-extrabold {{ $theme->accent() }}">1.</span> Selecciona uno o varios números disponibles.</li>
                            <li class="flex gap-3"><span class="font-extrabold {{ $theme->accent() }}">2.</span> Captura tu nombre, dirección, teléfono y estado.</li>
                            <li class="flex gap-3"><span class="font-extrabold {{ $theme->accent() }}">3.</span> Deposita el total en una de nuestras cuentas bancarias.</li>
                            <li class="flex gap-3"><span class="font-extrabold {{ $theme->accent() }}">4.</span> Sube la imagen de tu comprobante y confirma.</li>
                        </ol>

                        @if ($bankAccounts->isNotEmpty())
                            <button
                                type="button"
                                wire:click="openBankAccounts"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-full {{ $theme->softButton() }} px-4 py-2.5 text-sm font-bold ring-1 ring-inset transition"
                            >
                                <svg class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 4l9 6.5M4.5 9.75V20h15V9.75M9 20v-5.25h6V20"/></svg>
                                Ver cuentas bancarias
                            </button>
                        @endif
                    </div>
                </aside>
            </section>
        @else
            <section id="boletos" class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 sm:p-8">
                <flux:callout variant="warning" icon="exclamation-triangle">
                    <flux:callout.heading>Sorteo finalizado</flux:callout.heading>
                    <flux:callout.text>La venta de boletos para este sorteo está cerrada. El número ganador ya fue publicado.</flux:callout.text>
                </flux:callout>
            </section>
        @endif

        <section id="premios" class="grid gap-5">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div class="grid gap-1">
                    <p class="text-xs font-bold uppercase tracking-[0.22em] {{ $theme->accent() }}">Premios</p>
                    <flux:heading size="2xl" class="text-zinc-800 dark:text-zinc-100">Lo que puedes ganar</flux:heading>
                </div>
                <p class="max-w-xl text-sm text-zinc-500 dark:text-zinc-400">{{ $selectedRaffle->prize }}</p>
            </div>

            @if (! empty($prizeImages))
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($prizeImages as $index => $prizeImageUrl)
                        <figure wire:key="prize-image-{{ $index }}" class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                            <img
                                src="{{ $prizeImageUrl }}"
                                alt="Premio: {{ $selectedRaffle->prize }}"
                                loading="lazy"
                                class="h-48 w-full object-cover"
                            >
                            <figcaption class="border-t border-zinc-200 px-4 py-3 text-xs font-semibold text-zinc-500 dark:border-zinc-800 dark:text-zinc-400">
                                {{ $selectedRaffle->prize }}
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            @else
                <div class="grid items-center gap-4 rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 sm:grid-cols-[auto_minmax(0,1fr)] sm:p-8">
                    <span class="grid size-16 place-items-center rounded-2xl bg-gradient-to-br {{ $theme->iconBox() }} text-white shadow-lg">
                        <svg class="size-8" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0"/></svg>
                    </span>
                    <div class="grid gap-1">
                        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400">Premio principal</p>
                        <p class="text-xl font-extrabold text-zinc-800 dark:text-zinc-100">{{ $selectedRaffle->prize }}</p>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">Sorteo del {{ $selectedRaffle->draw_date->format('d/m/Y') }}.</p>
                    </div>
                </div>
            @endif
        </section>

        <section id="como-participar" class="grid gap-5">
            <div class="grid gap-1">
                <p class="text-xs font-bold uppercase tracking-[0.22em] {{ $theme->accent() }}">En cuatro pasos</p>
                <flux:heading size="2xl" class="text-zinc-800 dark:text-zinc-100">¿Cómo participar?</flux:heading>
            </div>

            <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                <div class="grid content-start gap-3 rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                    <span class="grid size-10 place-items-center rounded-xl {{ $theme->softIcon() }} ring-1 ring-inset">
                        <svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6.75A1.75 1.75 0 0 1 5.75 5h12.5A1.75 1.75 0 0 1 20 6.75v10.5A1.75 1.75 0 0 1 18.25 19H5.75A1.75 1.75 0 0 1 4 17.25V6.75Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 9h8M8 12h8M8 15h4"/></svg>
                    </span>
                    <div class="grid gap-1">
                        <h3 class="text-sm font-extrabold text-zinc-800 dark:text-zinc-100">Elige tus números</h3>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">Búscalos en la cuadrícula, selecciónalos al azar o aparta los que quieras.</p>
                    </div>
                </div>

                <div class="grid content-start gap-3 rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                    <span class="grid size-10 place-items-center rounded-xl {{ $theme->softIcon() }} ring-1 ring-inset">
                        <svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 20a7.5 7.5 0 0 1 15 0"/></svg>
                    </span>
                    <div class="grid gap-1">
                        <h3 class="text-sm font-extrabold text-zinc-800 dark:text-zinc-100">Registra tus datos</h3>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">Nombre, dirección, teléfono y estado. Todo queda ligado a tus boletos.</p>
                    </div>
                </div>

                <div class="grid content-start gap-3 rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                    <span class="grid size-10 place-items-center rounded-xl {{ $theme->softIcon() }} ring-1 ring-inset">
                        <svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8.25A2.25 2.25 0 0 1 5.25 6h13.5A2.25 2.25 0 0 1 21 8.25v7.5A2.25 2.25 0 0 1 18.75 18H5.25A2.25 2.25 0 0 1 3 15.75v-7.5Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5h18"/></svg>
                    </span>
                    <div class="grid gap-1">
                        <h3 class="text-sm font-extrabold text-zinc-800 dark:text-zinc-100">Realiza tu pago</h3>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">Transfiere o deposita el total en alguna de las cuentas bancarias publicadas.</p>
                    </div>
                </div>

                <div class="grid content-start gap-3 rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                    <span class="grid size-10 place-items-center rounded-xl {{ $theme->softIcon() }} ring-1 ring-inset">
                        <svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V4.5m0 12 4.5-4.5M12 16.5 7.5 12"/><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5h15"/></svg>
                    </span>
                    <div class="grid gap-1">
                        <h3 class="text-sm font-extrabold text-zinc-800 dark:text-zinc-100">Sube tu comprobante</h3>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">Adjunta la imagen del pago al completar la compra y recibe la confirmación.</p>
                    </div>
                </div>
            </div>
        </section>

        @if ($canBuyTickets && $bankAccounts->isNotEmpty())
            <section id="pagos" class="grid gap-5">
                <div class="grid gap-1">
                    <p class="text-xs font-bold uppercase tracking-[0.22em] {{ $theme->accent() }}">Pagos</p>
                    <flux:heading size="2xl" class="text-zinc-800 dark:text-zinc-100">Cuentas bancarias</flux:heading>
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">Deposita o transfiere el total de tu compra a cualquiera de estas cuentas.</p>
                </div>

                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($bankAccounts as $bankAccount)
                        <div wire:key="bank-account-{{ $bankAccount->id }}" class="grid content-start gap-3 rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                            <div class="flex items-start justify-between gap-3">
                                <div class="grid gap-0.5">
                                    <span class="text-sm font-extrabold text-zinc-800 dark:text-zinc-100">{{ $bankAccount->bank_name }}</span>
                                    <span class="text-xs text-zinc-500 dark:text-zinc-400">{{ $bankAccount->account_holder }}</span>
                                </div>
                                <span class="rounded-full {{ $theme->softBadge() }} px-2 py-1 text-[10px] font-bold uppercase tracking-[0.12em] ring-1 ring-inset">Activa</span>
                            </div>

                            <dl class="grid gap-2 text-xs">
                                <div class="flex items-center justify-between gap-2">
                                    <dt class="text-zinc-500 dark:text-zinc-400">Cuenta</dt>
                                    <dd class="font-mono font-bold text-zinc-800 dark:text-zinc-200">{{ $bankAccount->account_number }}</dd>
                                </div>
                                @if ($bankAccount->clabe !== null)
                                    <div class="flex items-center justify-between gap-2">
                                        <dt class="text-zinc-500 dark:text-zinc-400">CLABE</dt>
                                        <dd class="font-mono font-bold text-zinc-800 dark:text-zinc-200">{{ $bankAccount->clabe }}</dd>
                                    </div>
                                @endif
                            </dl>

                            <button
                                type="button"
                                x-data="{ copied: false }"
                                @click="navigator.clipboard?.writeText('{{ $bankAccount->clabe ?: $bankAccount->account_number }}'); copied = true; setTimeout(() => copied = false, 1500)"
                                class="inline-flex items-center justify-center gap-2 rounded-full bg-zinc-100 px-3 py-2 text-xs font-bold text-zinc-700 transition hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"
                            >
                                <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 9V6.75A1.75 1.75 0 0 1 10.75 5h8.5A1.75 1.75 0 0 1 21 6.75v8.5A1.75 1.75 0 0 1 19.25 17H17M4.5 9.75A1.75 1.75 0 0 1 6.25 8h8.5A1.75 1.75 0 0 1 16.5 9.75v8.5A1.75 1.75 0 0 1 14.75 20h-8.5A1.75 1.75 0 0 1 4.5 18.25v-8.5Z"/></svg>
                                <span x-text="copied ? 'Copiado' : 'Copiar datos'">Copiar datos</span>
                            </button>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <section id="preguntas" class="grid gap-5">
            <div class="grid gap-1">
                <p class="text-xs font-bold uppercase tracking-[0.22em] {{ $theme->accent() }}">Dudas frecuentes</p>
                <flux:heading size="2xl" class="text-zinc-800 dark:text-zinc-100">Preguntas frecuentes</flux:heading>
            </div>

            <div class="grid gap-2">
                <details class="group rounded-2xl border border-zinc-200 bg-white px-5 py-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-bold text-zinc-800 dark:text-zinc-100">
                        ¿Cómo elijo mis números?
                        <svg class="size-4 shrink-0 text-zinc-400 transition group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-zinc-500 dark:text-zinc-400">
                        En la cuadrícula puedes buscar un número, elegirlos al azar o hacer clic en los que quieras. Los disponibles se ven en azul, los vendidos en verde y los apartados en ámbar.
                    </p>
                </details>

                <details class="group rounded-2xl border border-zinc-200 bg-white px-5 py-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-bold text-zinc-800 dark:text-zinc-100">
                        ¿Cuántos boletos puedo comprar?
                        <svg class="size-4 shrink-0 text-zinc-400 transition group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-zinc-500 dark:text-zinc-400">
                        Hasta {{ $maxTickets }} números por compra. Si el organizador configuró paquetes, el precio especial se aplica solo al elegir la cantidad exacta del paquete.
                    </p>
                </details>

                <details class="group rounded-2xl border border-zinc-200 bg-white px-5 py-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-bold text-zinc-800 dark:text-zinc-100">
                        ¿Cómo pago mi compra?
                        <svg class="size-4 shrink-0 text-zinc-400 transition group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-zinc-500 dark:text-zinc-400">
                        Por transferencia o depósito bancario. Al terminar la compra sube la imagen de tu comprobante; con eso queda registrada tu participación.
                    </p>
                </details>

                <details class="group rounded-2xl border border-zinc-200 bg-white px-5 py-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-bold text-zinc-800 dark:text-zinc-100">
                        ¿Cuándo es el sorteo?
                        <svg class="size-4 shrink-0 text-zinc-400 transition group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-zinc-500 dark:text-zinc-400">
                        La fecha aparece en la portada de esta rifa. Si hay una fecha programada, también verás una cuenta regresiva mientras la venta esté abierta.
                    </p>
                </details>

                <details class="group rounded-2xl border border-zinc-200 bg-white px-5 py-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-bold text-zinc-800 dark:text-zinc-100">
                        ¿Cómo se elige y publica al ganador?
                        <svg class="size-4 shrink-0 text-zinc-400 transition group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-zinc-500 dark:text-zinc-400">
                        Cuando el organizador publica el resultado, el número ganador y el nombre de la persona premiada aparecen en esta misma página.
                    </p>
                </details>

                <details class="group rounded-2xl border border-zinc-200 bg-white px-5 py-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-bold text-zinc-800 dark:text-zinc-100">
                        ¿Qué pasa si aparto números y no termino la compra?
                        <svg class="size-4 shrink-0 text-zinc-400 transition group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-zinc-500 dark:text-zinc-400">
                        Los números apartados se liberan automáticamente después de 15 minutos si no completas la compra, para que otras personas puedan elegirlos.
                    </p>
                </details>
            </div>
        </section>

        <section id="contacto" class="grid items-center gap-5 rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 sm:grid-cols-[1.3fr_0.7fr] sm:p-8">
            <div class="grid gap-2">
                <p class="text-xs font-bold uppercase tracking-[0.22em] {{ $theme->accent() }}">Contacto</p>
                <flux:heading size="2xl" class="text-zinc-800 dark:text-zinc-100">¿Tienes dudas?</flux:heading>
                <p class="max-w-xl text-sm leading-relaxed text-zinc-500 dark:text-zinc-400">
                    Consulta nuestros avisos legales o comunícate con el organizador del sorteo. Publicamos el número ganador en esta misma página cuando el resultado está listo.
                </p>
            </div>

            <div class="flex flex-wrap gap-2 sm:justify-end">
                <a href="{{ route('aviso-privacidad') }}" class="rounded-full bg-zinc-100 px-4 py-2 text-sm font-bold text-zinc-700 transition hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700">
                    Aviso de privacidad
                </a>
                <a href="{{ route('aviso-datos') }}" class="rounded-full bg-zinc-100 px-4 py-2 text-sm font-bold text-zinc-700 transition hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700">
                    Manejo de datos
                </a>
            </div>
        </section>
    @endif

    <flux:modal wire:model="showPurchaseSuccess" class="max-w-md">
        <div x-data="{ closing: false }" x-init="setTimeout(() => $wire.call('closePurchaseSuccess'), 10000)">
            <div class="py-4 text-center">
                <div class="mx-auto mb-4 flex size-16 items-center justify-center rounded-full bg-green-100 dark:bg-green-900/30">
                    <svg class="size-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <flux:heading size="lg" class="mb-2 font-bold text-zinc-800 dark:text-zinc-100">
                    ¡Compra registrada!
                </flux:heading>
                <flux:text class="text-zinc-600 dark:text-zinc-400">
                    {{ $purchaseSuccessMessage }}
                </flux:text>
                <flux:callout variant="warning" icon="chat-bubble-left-right" class="mt-5 text-left">
                    <flux:callout.text class="font-semibold">
                        Espera un mensaje de WhatsApp confirmando la recepción del pago en máximo 48 hrs.
                    </flux:callout.text>
                </flux:callout>
                <flux:button wire:click="closePurchaseSuccess" class="mt-6 rounded-full bg-emerald-600 px-6 py-2 text-sm font-medium text-white hover:bg-emerald-700">
                    Entendido
                </flux:button>
            </div>
        </div>
    </flux:modal>

    <flux:modal wire:model="showSoldTicketModal" class="max-w-md">
        <div class="py-4 text-center">
            <div class="mx-auto mb-4 flex size-16 items-center justify-center rounded-full bg-amber-100 dark:bg-amber-900/30">
                <svg class="size-8 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/>
                </svg>
            </div>
            <flux:heading size="lg" class="mb-2 font-bold text-zinc-800 dark:text-zinc-100">
                Este boleto ya fue vendido
            </flux:heading>
            <flux:text class="text-zinc-600 dark:text-zinc-400">
                El boleto <strong class="font-mono">{{ $soldTicketNumber }}</strong> ya no está disponible. Elige otro número para continuar.
            </flux:text>
            <flux:button wire:click="closeSoldTicketModal" class="mt-6 rounded-full bg-amber-600 px-6 py-2 text-sm font-medium text-white hover:bg-amber-700">
                Entendido
            </flux:button>
        </div>
    </flux:modal>

    <flux:modal wire:model="showBankAccounts" class="max-w-lg">
        <flux:heading size="lg" class="mb-1 font-bold text-zinc-800 dark:text-zinc-100">
            Cuentas bancarias
        </flux:heading>
        <flux:text class="mb-6 text-sm text-zinc-500 dark:text-zinc-400">
            Deposita o transfiere el total de tu compra a cualquiera de estas cuentas y sube tu comprobante.
        </flux:text>

        <div class="grid gap-3">
            @forelse ($bankAccounts as $bankAccount)
                <div wire:key="bank-account-modal-{{ $bankAccount->id }}" class="grid gap-2 rounded-2xl border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-700 dark:bg-zinc-900">
                    <div class="flex items-start justify-between gap-3">
                        <div class="grid gap-0.5">
                            <span class="text-sm font-extrabold text-zinc-800 dark:text-zinc-100">{{ $bankAccount->bank_name }}</span>
                            <span class="text-xs text-zinc-500 dark:text-zinc-400">{{ $bankAccount->account_holder }}</span>
                        </div>
                        <span class="rounded-full bg-emerald-50 px-2 py-1 text-[10px] font-bold uppercase tracking-[0.12em] text-emerald-700 ring-1 ring-inset ring-emerald-200 dark:bg-emerald-950 dark:text-emerald-200 dark:ring-emerald-800">Activa</span>
                    </div>

                    <dl class="grid gap-1.5 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-zinc-500 dark:text-zinc-400">Cuenta</dt>
                            <dd class="font-mono font-bold text-zinc-800 dark:text-zinc-200">{{ $bankAccount->account_number }}</dd>
                        </div>
                        @if ($bankAccount->clabe !== null)
                            <div class="flex items-center justify-between gap-2">
                                <dt class="text-zinc-500 dark:text-zinc-400">CLABE</dt>
                                <dd class="font-mono font-bold text-zinc-800 dark:text-zinc-200">{{ $bankAccount->clabe }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            @empty
                <flux:callout variant="info" icon="information-circle">
                    <flux:callout.text>Aún no hay cuentas bancarias publicadas para esta rifa.</flux:callout.text>
                </flux:callout>
            @endforelse
        </div>

        <div class="mt-6 flex justify-end">
            <flux:button wire:click="closeBankAccounts" variant="outline" class="rounded-full px-4 py-2 text-sm font-semibold text-zinc-600 dark:text-zinc-300">
                Cerrar
            </flux:button>
        </div>
    </flux:modal>

    <flux:modal wire:model="showCheckout" class="max-w-lg">
        <flux:heading size="lg" class="mb-1 font-bold text-zinc-800 dark:text-zinc-100">
            Datos para tu compra
        </flux:heading>
        <flux:text class="mb-6 text-sm text-zinc-500 dark:text-zinc-400">
            Completa tus datos y sube tu comprobante para finalizar la compra.
        </flux:text>

        <div class="mb-5 grid gap-2 rounded-2xl border border-zinc-200 bg-zinc-50 p-4 text-sm dark:border-zinc-700 dark:bg-zinc-900">
            <div class="flex items-center justify-between gap-3">
                <span class="text-zinc-500 dark:text-zinc-400">Números elegidos</span>
                <span class="font-mono font-bold text-zinc-800 dark:text-zinc-200">{{ implode(', ', $selectedNumbers) }}</span>
            </div>
            <div class="flex items-center justify-between gap-3">
                <span class="text-zinc-500 dark:text-zinc-400">Total a pagar</span>
                <span class="text-base font-extrabold {{ $theme->accent() }}">${{ number_format($total, 2) }} MXN</span>
            </div>
        </div>

        <flux:field>
            <flux:label>Nombre completo</flux:label>
            <flux:input wire:model="fullName" placeholder="Juan Pérez" required autofocus />
            <flux:error name="fullName" />
        </flux:field>

        <flux:field class="mt-4">
            <flux:label>Dirección</flux:label>
            <flux:input wire:model="address" placeholder="Calle 123, Col. Centro, CP 12345" required />
            <flux:error name="address" />
        </flux:field>

        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <flux:field>
                <flux:label>Teléfono</flux:label>
                <flux:input wire:model="phone" type="tel" placeholder="55 1234 5678" required />
                <flux:error name="phone" />
            </flux:field>

            <flux:field>
                <flux:label>Estado</flux:label>
                <flux:select wire:model="state" required>
                    <option value="" disabled selected>Selecciona tu estado</option>
                    @foreach ($states as $state)
                        <option value="{{ $state }}">{{ $state }}</option>
                    @endforeach
                </flux:select>
                <flux:error name="state" />
            </flux:field>
        </div>

        <flux:field class="mt-4">
            <flux:label>Comprobante de pago</flux:label>
            <flux:input type="file" wire:model="paymentReceipt" accept="image/jpeg,image/png,image/webp" required />
            <flux:error name="paymentReceipt" />
            <flux:text class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">
                Sube una foto o imagen de tu comprobante de depósito/transferencia (máx. 5 MB).
            </flux:text>
        </flux:field>

        <div class="mt-6 flex justify-end gap-3">
            <flux:button wire:click="closeCheckout" variant="outline" class="rounded-full px-4 py-2 text-sm font-semibold text-zinc-600 dark:text-zinc-300">
                Cancelar
            </flux:button>
            <flux:button wire:click="purchase" class="rounded-full bg-gradient-to-r {{ $theme->cta() }} px-6 py-2 text-sm font-extrabold text-white shadow-sm">
                Continuar con la compra
            </flux:button>
        </div>
    </flux:modal>
</div>
