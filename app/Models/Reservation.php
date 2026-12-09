<?php

namespace App\Models;

use App\Enums\ReservationStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Reservation extends Model
{
    protected $fillable = ['guest_id', 'room_id', 'check_in', 'check_out', 'guests', 'status', 'notes'];

    protected function casts(): array
    {
        return [
            'check_in' => 'date',
            'check_out' => 'date',
            'guests' => 'integer',
            'status' => ReservationStatus::class,
        ];
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function folio(): HasOne
    {
        return $this->hasOne(Folio::class);
    }

    public function housekeepingTasks(): HasMany
    {
        return $this->hasMany(HousekeepingTask::class);
    }

    protected function nights(): Attribute
    {
        return Attribute::get(fn () => max(1, (int) $this->check_in->diffInDays($this->check_out)));
    }

    public function scopeOverlapping(Builder $query, $checkIn, $checkOut): Builder
    {
        return $query
            ->whereIn('status', ReservationStatus::blocking())
            ->where('check_in', '<', $checkOut)
            ->where('check_out', '>', $checkIn);
    }
}