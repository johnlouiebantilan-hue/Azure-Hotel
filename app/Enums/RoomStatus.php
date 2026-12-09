<?php

namespace App\Enums;

enum RoomStatus: string
{
    case Available = 'available';
    case Occupied = 'occupied';
    case Cleaning = 'cleaning';
    case Maintenance = 'maintenance';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function color(): string
    {
        return match ($this) {
            self::Available => 'emerald',
            self::Occupied => 'sky',
            self::Cleaning => 'amber',
            self::Maintenance => 'rose',
        };
    }
}