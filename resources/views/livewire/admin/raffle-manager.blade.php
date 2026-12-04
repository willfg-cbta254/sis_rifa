<div class="grid gap-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="grid gap-1">
            <flux:heading size="xl">Administrar rifas</flux:heading>
            <flux:text>Crea los sorteos, activa la fecha y define los boletos que se venderán.</flux:text>
        </div>

        <a href="{{ route('home') }}" wire:navigate class="rounded-lg border border-zinc-300 px-3 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">
            Ver tienda pública
        </a>
    </div>

    @if (session('status'))
        <flux:callout variant="success" icon="check-circle" heading="{{ session('status') }}" />
    @endif

    <div class="grid items-start gap-6 lg:grid-cols-[360px_minmax(0,1fr)]">
        <flux:card>
            <flux:heading size="lg">{{ $editingRaffleId === null ? 'Nueva rifa' : 'Editar rifa' }}</flux:heading>

            <form wire:submit="save" class="mt-5 grid gap-4">
                <flux:field>
                    <flux:label>Nombre de la rifa</flux:label>
                    <flux:input wire:model="name" placeholder="Sorteo Nacional de primavera" />
                    <flux:error name="name" />
                </flux:field>

                <flux:field>
                    <flux:label>Fecha del sorteo</flux:label>
                    <flux:input wire:model="drawDate" type="date" />
                    <flux:error name="drawDate" />
                </flux:field>

                <flux:field>
                    <flux:label>Premio que se rifará</flux:label>
                    <flux:input wire:model="prize" placeholder="Automóvil, bono, viaje..." />
                    <flux:error name="prize" />
                </flux:field>

                <flux:field>
                    <flux:label>Imágenes del premio (opcional)</flux:label>
                    <flux:input
                        type="file"
                        wire:model="prizeImages"
                        multiple
                        accept="image/jpeg,image/png,image/webp"
                    />
                    <flux:error name="prizeImages" />
                    @error('prizeImages.*')
                        <flux:text class="text-sm text-red-600 dark:text-red-400">{{ $message }}</flux:text>
                    @enderror
                    <flux:text class="text-xs text-zinc-500 dark:text-zinc-400">
                        Hasta 5 imágenes JPG, PNG o WebP de 2 MB cada una.
                    </flux:text>
                    <div wire:loading wire:target="prizeImages" class="text-xs font-medium text-red-600">
                        Subiendo imágenes...
                    </div>

                    @if (! empty($uploadedPrizeImagePreviews))
                        <div class="grid gap-1">
                            @foreach ($uploadedPrizeImagePreviews as $uploadedPrizeImage)
                                <div class="flex items-center justify-between gap-2 rounded-lg border border-zinc-200 px-2 py-1 text-xs dark:border-zinc-700" wire:key="uploaded-prize-image-{{ $uploadedPrizeImage['index'] }}">
                                    <span class="truncate">{{ $uploadedPrizeImage['name'] }}</span>
                                    <flux:button size="xs" variant="ghost" wire:click="removeUploadedPrizeImage({{ $uploadedPrizeImage['index'] }})">Quitar</flux:button>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if (! empty($existingPrizeImagePreviews))
                        <div class="grid grid-cols-3 gap-2">
                            @foreach ($existingPrizeImagePreviews as $existingPrizeImage)
                                <div class="relative" wire:key="existing-prize-image-{{ $existingPrizeImage['index'] }}">
                                    <img src="{{ $existingPrizeImage['url'] }}" alt="Imagen del premio" class="h-20 w-full rounded-lg border border-zinc-200 object-cover dark:border-zinc-700">
                                    <flux:button size="xs" variant="ghost" class="absolute right-1 top-1" wire:click="removeExistingPrizeImage({{ $existingPrizeImage['index'] }})">Quitar</flux:button>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </flux:field>

                <flux:field>
                    <flux:label>Costo del boleto (MXN)</flux:label>
                    <flux:input wire:model="ticketPrice" type="number" step="0.01" min="1" />
                    <flux:error name="ticketPrice" />
                </flux:field>

                <flux:field>
                    <flux:label>Número de boletos a vender</flux:label>
                    <flux:input wire:model="ticketCount" type="number" min="1" max="99999" />
                    <flux:error name="ticketCount" />
                </flux:field>

                <flux:field variant="inline">
                    <flux:label>Rifa activa</flux:label>
                    <flux:switch wire:model="isActive" />
                    <flux:error name="isActive" />
                </flux:field>

                <flux:field>
                    <flux:label>Color de la publicación</flux:label>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach ($themes as $theme)
                            <label
                                wire:key="theme-option-{{ $theme->value }}"
                                class="flex cursor-pointer items-center gap-2 rounded-xl border px-3 py-2 text-sm font-semibold transition {{ $themeColor === $theme->value ? 'border-zinc-900 bg-zinc-50 text-zinc-900 dark:border-white dark:bg-zinc-800 dark:text-white' : 'border-zinc-200 text-zinc-600 hover:border-zinc-300 dark:border-zinc-700 dark:text-zinc-300 dark:hover:border-zinc-600' }}"
                            >
                                <input type="radio" wire:model.live="themeColor" value="{{ $theme->value }}" class="sr-only">
                                <span class="size-5 shrink-0 rounded-full bg-gradient-to-br {{ $theme->swatch() }}"></span>
                                <span>{{ $theme->label() }}</span>
                            </label>
                        @endforeach
                    </div>
                    <flux:error name="themeColor" />
                </flux:field>

                <div class="flex gap-2">
                    <flux:button type="submit" variant="primary" wire:loading.attr="disabled">
                        {{ $editingRaffleId === null ? 'Crear rifa' : 'Guardar cambios' }}
                    </flux:button>

                    @if ($editingRaffleId !== null)
                        <flux:button type="button" wire:click="cancelEdit">Cancelar</flux:button>
                    @endif
                </div>
            </form>
        </flux:card>

        <flux:card>
            <flux:heading size="lg">Sorteos registrados</flux:heading>

            <div class="mt-5 overflow-x-auto">
                <flux:table>
                    <flux:table.columns>
                        <flux:table.column>Rifa</flux:table.column>
                        <flux:table.column>Fecha</flux:table.column>
                        <flux:table.column>Premio</flux:table.column>
                        <flux:table.column>Precio</flux:table.column>
                        <flux:table.column>Boletos</flux:table.column>
                        <flux:table.column>Estado</flux:table.column>
                        <flux:table.column>Acciones</flux:table.column>
                    </flux:table.columns>

                    <flux:table.rows>
                        @forelse ($raffles as $raffle)
                            <flux:table.row wire:key="raffle-{{ $raffle->id }}">
                                <flux:table.cell variant="strong">
                                    <span class="flex items-center gap-2">
                                        <span class="size-2.5 shrink-0 rounded-full bg-gradient-to-br {{ $raffle->theme()->swatch() }}" aria-hidden="true"></span>
                                        {{ $raffle->name }}
                                    </span>
                                </flux:table.cell>
                                <flux:table.cell class="whitespace-nowrap">{{ $raffle->draw_date->format('d/m/Y') }}</flux:table.cell>
                                <flux:table.cell>{{ $raffle->prize }}</flux:table.cell>
                                <flux:table.cell class="whitespace-nowrap">${{ number_format((float) $raffle->ticket_price, 2) }}</flux:table.cell>
                                <flux:table.cell class="whitespace-nowrap">
                                    {{ $raffle->sold_tickets_count }}/{{ $raffle->ticket_count }}
                                    <span class="block text-xs text-zinc-500">({{ $raffle->available_tickets_count }} libres)</span>
                                </flux:table.cell>
                                <flux:table.cell>
                                    <div class="grid justify-items-start gap-1">
                                        <flux:badge :color="$raffle->is_active ? 'green' : 'zinc'">
                                            {{ $raffle->is_active ? 'Activa' : 'Inactiva' }}
                                        </flux:badge>
                                        @if ($raffle->winning_number !== null)
                                            <flux:badge color="amber">Ganador: {{ $raffle->winning_number }}</flux:badge>
                                        @endif
                                    </div>
                                </flux:table.cell>
                                <flux:table.cell>
                                    <div class="flex flex-wrap gap-2">
                                        <flux:button size="sm" wire:click="openWinnerModal({{ $raffle->id }})">Ganador</flux:button>
                                        <flux:button size="sm" wire:click="edit({{ $raffle->id }})">Editar</flux:button>
                                        <flux:button size="sm" wire:click="managePackages({{ $raffle->id }})">
                                            Paquetes ({{ $raffle->active_packages_count }})
                                        </flux:button>
                                        <flux:button
                                            size="sm"
                                            :variant="$raffle->is_active ? 'outline' : 'primary'"
                                            wire:click="toggleActive({{ $raffle->id }})"
                                        >
                                            {{ $raffle->is_active ? 'Desactivar' : 'Activar' }}
                                        </flux:button>
                                    </div>
                                </flux:table.cell>
                            </flux:table.row>
                        @empty
                            <flux:table.row>
                                <flux:table.cell colspan="8">Todavía no hay rifas registradas.</flux:table.cell>
                            </flux:table.row>
                        @endforelse
                    </flux:table.rows>
                </flux:table>
            </div>
        </flux:card>
    </div>

    <flux:modal wire:model="showPackagesModal" class="max-w-2xl">
        @if ($packageRaffle !== null)
            <div class="grid gap-6">
                <div class="grid gap-1">
                    <flux:heading size="lg">Paquetes de {{ $packageRaffle->name }}</flux:heading>
                    <flux:text>
                        Ofrece una cantidad de boletos a un precio especial. El cliente paga el precio del paquete
                        cuando elige exactamente esa cantidad de números.
                    </flux:text>
                </div>

                <form wire:submit="savePackage" class="grid gap-4 rounded-xl border border-zinc-200 p-4 dark:border-zinc-700">
                    <flux:heading size="sm">
                        {{ $editingPackageId === null ? 'Nuevo paquete' : 'Editar paquete' }}
                    </flux:heading>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <flux:field class="sm:col-span-2">
                            <flux:label>Nombre del paquete</flux:label>
                            <flux:input wire:model="packageName" placeholder="Paquete de 5 boletos" />
                            <flux:error name="packageName" />
                        </flux:field>

                        <flux:field>
                            <flux:label>Cantidad mínima de boletos</flux:label>
                            <flux:input wire:model="packageMinQuantity" type="number" min="{{ \App\Models\TicketPackage::DEFAULT_MIN_QUANTITY }}" />
                            <flux:error name="packageMinQuantity" />
                        </flux:field>

                        <flux:field>
                            <flux:label>Cantidad máxima de boletos</flux:label>
                            <flux:input wire:model="packageMaxQuantity" type="number" min="{{ \App\Models\TicketPackage::DEFAULT_MIN_QUANTITY }}" max="{{ \App\Models\TicketPackage::DEFAULT_MAX_QUANTITY }}" />
                            <flux:error name="packageMaxQuantity" />
                        </flux:field>

                        <flux:field>
                            <flux:label>Precio del paquete (MXN)</flux:label>
                            <flux:input wire:model="packagePrice" type="number" step="0.01" min="0.01" placeholder="450.00" />
                            <flux:error name="packagePrice" />
                        </flux:field>

                        <flux:field variant="inline" class="sm:col-span-2">
                            <flux:label>Paquete activo</flux:label>
                            <flux:switch wire:model="packageIsActive" />
                            <flux:error name="packageIsActive" />
                        </flux:field>
                    </div>

                    <div class="flex gap-2">
                        <flux:button type="submit" variant="primary" wire:loading.attr="disabled">
                            {{ $editingPackageId === null ? 'Crear paquete' : 'Guardar cambios' }}
                        </flux:button>

                        @if ($editingPackageId !== null)
                            <flux:button type="button" wire:click="cancelPackageEdit">Cancelar</flux:button>
                        @endif
                    </div>
                </form>

                <div class="overflow-x-auto">
                    <flux:table>
                        <flux:table.columns>
                            <flux:table.column>Paquete</flux:table.column>
                            <flux:table.column>Boletos</flux:table.column>
                            <flux:table.column>Precio</flux:table.column>
                            <flux:table.column>Estado</flux:table.column>
                            <flux:table.column>Acciones</flux:table.column>
                        </flux:table.columns>

                        <flux:table.rows>
                            @forelse ($packages as $package)
                                <flux:table.row wire:key="package-{{ $package->id }}">
                                    <flux:table.cell variant="strong">{{ $package->name }}</flux:table.cell>
                                    <flux:table.cell class="tabular-nums">{{ $package->quantity }}</flux:table.cell>
                                    <flux:table.cell class="whitespace-nowrap tabular-nums">${{ number_format((float) $package->price, 2) }}</flux:table.cell>
                                    <flux:table.cell>
                                        <flux:badge :color="$package->is_active ? 'green' : 'zinc'">
                                            {{ $package->is_active ? 'Activo' : 'Inactivo' }}
                                        </flux:badge>
                                    </flux:table.cell>
                                    <flux:table.cell>
                                        <div class="flex gap-2">
                                            <flux:button size="xs" wire:click="editPackage({{ $package->id }})">Editar</flux:button>
                                            <flux:button
                                                size="xs"
                                                variant="danger"
                                                wire:click="deletePackage({{ $package->id }})"
                                                wire:confirm="¿Eliminar este paquete?"
                                            >
                                                Eliminar
                                            </flux:button>
                                        </div>
                                    </flux:table.cell>
                                </flux:table.row>
                            @empty
                                <flux:table.row>
                                    <flux:table.cell colspan="5">Esta rifa todavía no tiene paquetes registrados.</flux:table.cell>
                                </flux:table.row>
                            @endforelse
                        </flux:table.rows>
                    </flux:table>
                </div>

                <div class="flex justify-end">
                    <flux:button type="button" wire:click="closePackagesModal">Cerrar</flux:button>
                </div>
            </div>
        @endif
    </flux:modal>

    <flux:modal wire:model="showWinnerModal" class="max-w-3xl">
        @if ($winnerRaffle !== null && $winnerTickets !== null)
            <div class="grid gap-6">
                <div class="grid gap-1">
                    <flux:heading size="lg">Número ganador de {{ $winnerRaffle->name }}</flux:heading>
                    <flux:text>
                        Busca entre los boletos vendidos y publica el número ganador. Al publicarlo, la rifa se
                        desactivará automáticamente y los clientes verán el resultado en la tienda pública.
                    </flux:text>
                </div>

                @if ($winnerRaffle->winning_number !== null)
                    <flux:callout variant="success" icon="trophy">
                        <flux:callout.heading>Ganador publicado: {{ $winnerRaffle->winning_number }}</flux:callout.heading>
                        <flux:callout.text>
                            @if ($winnerTicket !== null)
                                {{ $winnerTicket->purchase?->customer?->full_name ?? 'Cliente no disponible' }}
                            @else
                                Boleto vendido
                            @endif
                            @if ($winnerRaffle->winner_published_at !== null)
                                · Publicado el {{ $winnerRaffle->winner_published_at->format('d/m/Y H:i') }}
                            @endif
                        </flux:callout.text>
                    </flux:callout>
                @endif

                <div class="flex flex-wrap items-end gap-3">
                    <flux:field class="min-w-64 flex-1 sm:max-w-sm">
                        <flux:label>Buscar boleto vendido</flux:label>
                        <flux:input
                            wire:model.live.debounce.300ms="winnerTicketSearch"
                            icon="magnifying-glass"
                            placeholder="Número, nombre o teléfono"
                        />
                    </flux:field>

                    @if (trim($winnerTicketSearch) !== '')
                        <flux:button wire:click="clearWinnerTicketSearch">Limpiar búsqueda</flux:button>
                    @endif
                </div>

                <div class="max-h-96 overflow-y-auto rounded-xl border border-zinc-200 dark:border-zinc-700">
                    <flux:table>
                        <flux:table.columns>
                            <flux:table.column>Boleto</flux:table.column>
                            <flux:table.column>Cliente</flux:table.column>
                            <flux:table.column>Teléfono</flux:table.column>
                            <flux:table.column>Compra</flux:table.column>
                            <flux:table.column>Acción</flux:table.column>
                        </flux:table.columns>

                        <flux:table.rows>
                            @forelse ($winnerTickets as $soldTicket)
                                <flux:table.row wire:key="sold-ticket-{{ $soldTicket->id }}">
                                    <flux:table.cell variant="strong" class="font-mono">{{ $soldTicket->number }}</flux:table.cell>
                                    <flux:table.cell>{{ $soldTicket->purchase?->customer?->full_name ?? '—' }}</flux:table.cell>
                                    <flux:table.cell>{{ $soldTicket->purchase?->customer?->phone ?? '—' }}</flux:table.cell>
                                    <flux:table.cell class="whitespace-nowrap">
                                        {{ $soldTicket->sold_at?->format('d/m/Y H:i') ?? '—' }}
                                    </flux:table.cell>
                                    <flux:table.cell>
                                        @if ($winnerRaffle->winning_number === $soldTicket->number)
                                            <flux:badge color="green">Ganador</flux:badge>
                                        @else
                                            <flux:button
                                                size="xs"
                                                variant="primary"
                                                wire:click="publishWinner({{ $soldTicket->id }})"
                                                wire:confirm="¿Publicar el boleto {{ $soldTicket->number }} como número ganador?"
                                            >
                                                Publicar
                                            </flux:button>
                                        @endif
                                    </flux:table.cell>
                                </flux:table.row>
                            @empty
                                <flux:table.row>
                                    <flux:table.cell colspan="5">
                                        {{ $winnerTicketSearch === ''
                                            ? 'Esta rifa todavía no tiene boletos vendidos.'
                                            : 'No se encontraron boletos vendidos con esa búsqueda.' }}
                                    </flux:table.cell>
                                </flux:table.row>
                            @endforelse
                        </flux:table.rows>
                    </flux:table>
                </div>

                @if ($winnerTickets->hasPages())
                    <div>
                        {{ $winnerTickets->links() }}
                    </div>
                @endif

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        @if ($winnerRaffle->winning_number !== null)
                            <flux:button
                                variant="danger"
                                wire:click="unpublishWinner({{ $winnerRaffle->id }})"
                                wire:confirm="¿Quitar la publicación del número ganador?"
                            >
                                Quitar publicación
                            </flux:button>
                        @endif
                    </div>

                    <flux:button wire:click="closeWinnerModal">Cerrar</flux:button>
                </div>
            </div>
        @endif
    </flux:modal>
</div>
