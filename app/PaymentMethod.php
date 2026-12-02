<?php

namespace App;

enum PaymentMethod: string
{
    case CreditCard = 'credit_card';
    case DebitCard = 'debit_card';
    case BankTransfer = 'bank_transfer';

    public function label(): string
    {
        return match ($this) {
            self::CreditCard => 'Tarjeta de crédito',
            self::DebitCard => 'Tarjeta de débito',
            self::BankTransfer => 'Transferencia bancaria',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::CreditCard => 'blue',
            self::DebitCard => 'purple',
            self::BankTransfer => 'green',
        };
    }

    /**
     * @return array<int, array{value: string, label: string}>
     */
    public static function options(): array
    {
        return array_map(
            fn (self $method): array => ['value' => $method->value, 'label' => $method->label()],
            self::cases(),
        );
    }
}
