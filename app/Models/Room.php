<?php

namespace App\Models;

use App\Enums\ReservationStatus;
use App\Enums\RoomStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Room extends Model
{
    protected $fillable = ['room_type_id', 'number', 'floor', 'status', 'image'];

    protected function casts(): array
    {
        return [
            'floor' => 'integer',
            'status' => RoomStatus::class,
        ];
    }

    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function housekeepingTasks(): HasMany
    {
        return $this->hasMany(HousekeepingTask::class);
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(function () {
            if ($this->image) {
                return Storage::disk('public')->url($this->image);
            }

            $file = 'images/rooms/'.Str::slug($this->roomType->name).'.jpg';

            return file_exists(public_path($file)) ? asset($file) : null;
        });
    }

    public function scopeAvailableBetween(Builder $query, $checkIn, $checkOut): Builder
    {
        return $query
            ->where('status', '!=', RoomStatus::Maintenance->value)
            ->whereDoesntHave('reservations', function (Builder $q) use ($checkIn, $checkOut) {
                $q->whereIn('status', ReservationStatus::blocking())
                    ->where('check_in', '<', $checkOut)
                    ->where('check_out', '>', $checkIn);
            });
    }
}