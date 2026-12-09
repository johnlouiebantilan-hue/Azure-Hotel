<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Cash = 'cash';
    case Card = 'card';
    case GCash = 'gcash';
    case BankTransfer = 'bank_transfer';

    public function label(): string
    {
        return match ($this) {
            self::GCash => 'GCash',
            default => ucwords(str_replace('_', ' ', $this->value)),
        };
    }
}