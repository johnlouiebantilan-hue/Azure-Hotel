<?php

namespace App\Enums;

enum ReservationStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case CheckedIn = 'checked_in';
    case CheckedOut = 'checked_out';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return ucwords(str_replace('_', ' ', $this->value));
    }

    public function color(): string
    {
        return match ($this) {
            self::Pending => 'amber',
            self::Confirmed => 'sky',
            self::CheckedIn => 'emerald',
            self::CheckedOut => 'slate',
            self::Cancelled => 'rose',
        };
    }

    /** @return list<string> */
    public static function blocking(): array
    {
        return [self::Pending->value, self::Confirmed->value, self::CheckedIn->value];
    }
}