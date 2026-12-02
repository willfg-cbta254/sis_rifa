<?php

namespace App\Livewire\Admin;

use App\Models\BankAccount;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class BankAccountManager extends Component
{
    public ?int $editingBankAccountId = null;

    public string $bankName = '';

    public string $accountHolder = '';

    public string $accountNumber = '';

    public string $clabe = '';

    public bool $isActive = true;

    public function mount(): void
    {
        Gate::authorize('access-admin');

        $this->resetForm();
    }

    public function save(): void
    {
        Gate::authorize('access-admin');

        $validated = $this->validate();

        $data = [
            'bank_name' => $validated['bankName'],
            'account_holder' => $validated['accountHolder'],
            'account_number' => $validated['accountNumber'],
            'clabe' => $validated['clabe'] ?: null,
            'is_active' => $validated['isActive'],
        ];

        $wasEditing = $this->editingBankAccountId !== null;

        if ($wasEditing) {
            BankAccount::query()->findOrFail($this->editingBankAccountId)->update($data);
        } else {
            BankAccount::query()->create($data);
        }

        session()->flash('status', $wasEditing
            ? 'La cuenta bancaria fue actualizada.'
            : 'La cuenta bancaria fue creada y ya está disponible para los clientes.');

        $this->resetForm();
    }

    public function edit(int $bankAccountId): void
    {
        Gate::authorize('access-admin');

        $bankAccount = BankAccount::query()->findOrFail($bankAccountId);

        $this->editingBankAccountId = $bankAccount->id;
        $this->bankName = $bankAccount->bank_name;
        $this->accountHolder = $bankAccount->account_holder;
        $this->accountNumber = $bankAccount->account_number;
        $this->clabe = (string) $bankAccount->clabe;
        $this->isActive = $bankAccount->is_active;
        $this->resetErrorBag();
    }

    public function toggleActive(int $bankAccountId): void
    {
        Gate::authorize('access-admin');

        $bankAccount = BankAccount::query()->findOrFail($bankAccountId);
        $bankAccount->update(['is_active' => ! $bankAccount->is_active]);

        session()->flash('status', $bankAccount->is_active
            ? 'La cuenta bancaria ya está visible para los clientes.'
            : 'La cuenta bancaria fue ocultada a los clientes.');
    }

    public function delete(int $bankAccountId): void
    {
        Gate::authorize('access-admin');

        BankAccount::query()->findOrFail($bankAccountId)->delete();

        if ($this->editingBankAccountId === $bankAccountId) {
            $this->resetForm();
        }

        session()->flash('status', 'La cuenta bancaria fue eliminada.');
    }

    public function cancelEdit(): void
    {
        $this->resetForm();
    }

    public function render(): View
    {
        return view('livewire.admin.bank-account-manager', [
            'bankAccounts' => BankAccount::query()
                ->orderByDesc('is_active')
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
            'bankName' => ['required', 'string', 'max:255'],
            'accountHolder' => ['required', 'string', 'max:255'],
            'accountNumber' => ['required', 'string', 'max:30'],
            'clabe' => ['nullable', 'digits:18'],
            'isActive' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'bankName.required' => 'Ingresa el nombre del banco.',
            'accountHolder.required' => 'Ingresa el nombre del titular de la cuenta.',
            'accountNumber.required' => 'Ingresa el número de cuenta.',
            'clabe.digits' => 'La CLABE debe tener exactamente 18 dígitos.',
        ];
    }

    private function resetForm(): void
    {
        $this->editingBankAccountId = null;
        $this->bankName = '';
        $this->accountHolder = '';
        $this->accountNumber = '';
        $this->clabe = '';
        $this->isActive = true;
        $this->resetErrorBag();
    }
}
