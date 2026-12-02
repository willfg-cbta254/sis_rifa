<div class="grid gap-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="grid gap-1">
            <flux:heading size="xl">Cuentas bancarias</flux:heading>
            <flux:text>Registra las cuentas donde los clientes pueden depositar el pago de sus boletos.</flux:text>
        </div>

        <a href="{{ route('admin.raffles') }}" wire:navigate class="rounded-lg border border-zinc-300 px-3 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">
            Administrar rifas
        </a>
    </div>

    @if (session('status'))
        <flux:callout variant="success" icon="check-circle" heading="{{ session('status') }}" />
    @endif

    <div class="grid items-start gap-6 lg:grid-cols-[360px_minmax(0,1fr)]">
        <flux:card>
            <flux:heading size="lg">{{ $editingBankAccountId === null ? 'Nueva cuenta bancaria' : 'Editar cuenta bancaria' }}</flux:heading>

            <form wire:submit="save" class="mt-5 grid gap-4">
                <flux:field>
                    <flux:label>Banco</flux:label>
                    <flux:input wire:model="bankName" placeholder="BBVA, Banorte, Santander..." />
                    <flux:error name="bankName" />
                </flux:field>

                <flux:field>
                    <flux:label>Titular de la cuenta</flux:label>
                    <flux:input wire:model="accountHolder" placeholder="Nombre o razón social" />
                    <flux:error name="accountHolder" />
                </flux:field>

                <flux:field>
                    <flux:label>Número de cuenta</flux:label>
                    <flux:input wire:model="accountNumber" inputmode="numeric" placeholder="1234567890" />
                    <flux:error name="accountNumber" />
                </flux:field>

                <flux:field>
                    <flux:label>CLABE interbancaria (opcional)</flux:label>
                    <flux:input wire:model="clabe" inputmode="numeric" placeholder="18 dígitos" />
                    <flux:error name="clabe" />
                </flux:field>

                <flux:field variant="inline">
                    <flux:label>Visible para los clientes</flux:label>
                    <flux:switch wire:model="isActive" />
                    <flux:error name="isActive" />
                </flux:field>

                <div class="flex gap-2">
                    <flux:button type="submit" variant="primary" wire:loading.attr="disabled">
                        {{ $editingBankAccountId === null ? 'Crear cuenta' : 'Guardar cambios' }}
                    </flux:button>

                    @if ($editingBankAccountId !== null)
                        <flux:button type="button" wire:click="cancelEdit">Cancelar</flux:button>
                    @endif
                </div>
            </form>
        </flux:card>

        <flux:card>
            <flux:heading size="lg">Cuentas registradas</flux:heading>

            <div class="mt-5 overflow-x-auto">
                <flux:table>
                    <flux:table.columns>
                        <flux:table.column>Banco</flux:table.column>
                        <flux:table.column>Titular</flux:table.column>
                        <flux:table.column>Cuenta</flux:table.column>
                        <flux:table.column>CLABE</flux:table.column>
                        <flux:table.column>Estado</flux:table.column>
                        <flux:table.column>Acciones</flux:table.column>
                    </flux:table.columns>

                    <flux:table.rows>
                        @forelse ($bankAccounts as $bankAccount)
                            <flux:table.row wire:key="bank-account-{{ $bankAccount->id }}">
                                <flux:table.cell variant="strong">{{ $bankAccount->bank_name }}</flux:table.cell>
                                <flux:table.cell>{{ $bankAccount->account_holder }}</flux:table.cell>
                                <flux:table.cell class="font-mono">{{ $bankAccount->account_number }}</flux:table.cell>
                                <flux:table.cell class="font-mono">{{ $bankAccount->clabe ?? '—' }}</flux:table.cell>
                                <flux:table.cell>
                                    <flux:badge :color="$bankAccount->is_active ? 'green' : 'zinc'">
                                        {{ $bankAccount->is_active ? 'Visible' : 'Oculta' }}
                                    </flux:badge>
                                </flux:table.cell>
                                <flux:table.cell>
                                    <div class="flex flex-wrap gap-2">
                                        <flux:button size="sm" wire:click="edit({{ $bankAccount->id }})">Editar</flux:button>
                                        <flux:button
                                            size="sm"
                                            :variant="$bankAccount->is_active ? 'outline' : 'primary'"
                                            wire:click="toggleActive({{ $bankAccount->id }})"
                                        >
                                            {{ $bankAccount->is_active ? 'Ocultar' : 'Mostrar' }}
                                        </flux:button>
                                        <flux:button
                                            size="sm"
                                            variant="danger"
                                            wire:click="delete({{ $bankAccount->id }})"
                                            wire:confirm="¿Eliminar esta cuenta bancaria?"
                                        >
                                            Eliminar
                                        </flux:button>
                                    </div>
                                </flux:table.cell>
                            </flux:table.row>
                        @empty
                            <flux:table.row>
                                <flux:table.cell colspan="6">Todavía no hay cuentas bancarias registradas.</flux:table.cell>
                            </flux:table.row>
                        @endforelse
                    </flux:table.rows>
                </flux:table>
            </div>
        </flux:card>
    </div>
</div>
