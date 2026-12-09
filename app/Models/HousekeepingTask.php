<?php

namespace App\Models;

use App\Enums\HousekeepingStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HousekeepingTask extends Model
{
    protected $fillable = ['room_id', 'reservation_id', 'status', 'notes', 'completed_at'];

    protected function casts(): array
    {
        return [
            'status' => HousekeepingStatus::class,
            'completed_at' => 'datetime',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }
}