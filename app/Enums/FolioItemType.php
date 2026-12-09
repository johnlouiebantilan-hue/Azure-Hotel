<?php

namespace App\Enums;

enum FolioItemType: string
{
    case Room = 'room';
    case AddOn = 'addon';

    public function label(): string
    {
        return match ($this) {
            self::Room => 'Room Charge',
            self::AddOn => 'Add-on',
        };
    }
}