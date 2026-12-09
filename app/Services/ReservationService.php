<?php

namespace App\Services;

use App\Enums\FolioItemType;
use App\Enums\FolioStatus;
use App\Enums\HousekeepingStatus;
use App\Enums\ReservationStatus;
use App\Enums\RoomStatus;
use App\Models\Folio;
use App\Models\FolioItem;
use App\Models\HousekeepingTask;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservationService
{
    public function create(array $data): Reservation
    {
        return DB::transaction(function () use ($data) {
            $room = Room::with('roomType')->lockForUpdate()->findOrFail($data['room_id']);
            $this->assertBookable($room, $data);

            $reservation = Reservation::create([
                'guest_id' => $data['guest_id'],
                'room_id' => $room->id,
                'check_in' => $data['check_in'],
                'check_out' => $data['check_out'],
                'guests' => $data['guests'],
                'status' => ReservationStatus::Pending,
            ]);

            $folio = $reservation->folio()->create(['status' => FolioStatus::Open]);
            $this->addRoomCharge($folio, $reservation, $room);

            return $reservation->load('folio.items');
        });
    }

    public function update(Reservation $reservation, array $data): Reservation
    {
        return DB::transaction(function () use ($reservation, $data) {
            $reservation = Reservation::lockForUpdate()->findOrFail($reservation->id);
            $this->assertStatus($reservation, [ReservationStatus::Pending, ReservationStatus::Confirmed]);

            $room = Room::with('roomType')->lockForUpdate()->findOrFail($data['room_id']);
            $this->assertBookable($room, $data, $reservation->id);

            $reservation->update([
                'guest_id' => $data['guest_id'],
                'room_id' => $room->id,
                'check_in' => $data['check_in'],
                'check_out' => $data['check_out'],
                'guests' => $data['guests'],
            ]);

            $folio = $reservation->folio()->firstOrFail();
            $folio->items()->where('type', FolioItemType::Room->value)->delete();
            $this->addRoomCharge($folio, $reservation->refresh(), $room);

            return $reservation->load('folio.items');
        });
    }

    public function confirm(Reservation $reservation): Reservation
    {
        return DB::transaction(function () use ($reservation) {
            $reservation = Reservation::lockForUpdate()->findOrFail($reservation->id);
            $this->assertStatus($reservation, [ReservationStatus::Pending]);
            $reservation->update(['status' => ReservationStatus::Confirmed]);

            return $reservation;
        });
    }

    public function checkIn(Reservation $reservation): Reservation
    {
        return DB::transaction(function () use ($reservation) {
            $reservation = Reservation::lockForUpdate()->findOrFail($reservation->id);
            $this->assertStatus($reservation, [ReservationStatus::Confirmed]);

            $room = Room::lockForUpdate()->findOrFail($reservation->room_id);
            if ($room->status !== RoomStatus::Available) {
                throw ValidationException::withMessages(['room' => "Room {$room->number} is not available for check-in."]);
            }

            $room->update(['status' => RoomStatus::Occupied]);
            $reservation->update(['status' => ReservationStatus::CheckedIn]);

            return $reservation;
        });
    }

    public function checkOut(Reservation $reservation): Reservation
    {
        return DB::transaction(function () use ($reservation) {
            $reservation = Reservation::lockForUpdate()->findOrFail($reservation->id);
            $this->assertStatus($reservation, [ReservationStatus::CheckedIn]);

            $folio = $reservation->folio()->lockForUpdate()->firstOrFail();
            if ($this->balance($folio) > 0) {
                throw ValidationException::withMessages(['folio' => 'Outstanding folio balance must be settled before check-out.']);
            }

            $folio->update(['status' => FolioStatus::Closed]);
            $reservation->update(['status' => ReservationStatus::CheckedOut]);
            Room::whereKey($reservation->room_id)->update(['status' => RoomStatus::Cleaning->value]);

            HousekeepingTask::create([
                'room_id' => $reservation->room_id,
                'reservation_id' => $reservation->id,
                'status' => HousekeepingStatus::Pending,
            ]);

            return $reservation;
        });
    }

    public function cancel(Reservation $reservation): Reservation
    {
        return DB::transaction(function () use ($reservation) {
            $reservation = Reservation::lockForUpdate()->findOrFail($reservation->id);
            $this->assertStatus($reservation, [ReservationStatus::Pending, ReservationStatus::Confirmed]);
            $reservation->update(['status' => ReservationStatus::Cancelled]);

            return $reservation;
        });
    }

    public function addCharge(Folio $folio, array $data): FolioItem
    {
        return DB::transaction(function () use ($folio, $data) {
            $folio = Folio::lockForUpdate()->findOrFail($folio->id);

            if ($folio->status === FolioStatus::Closed) {
                throw ValidationException::withMessages(['folio' => 'Folio is closed.']);
            }

            return $folio->items()->create([
                'type' => FolioItemType::AddOn,
                'description' => $data['description'],
                'quantity' => $data['quantity'],
                'unit_price' => $data['unit_price'],
            ]);
        });
    }

    public function recordPayment(Folio $folio, array $data): Payment
    {
        return DB::transaction(function () use ($folio, $data) {
            $folio = Folio::lockForUpdate()->findOrFail($folio->id);

            if ((float) $data['amount'] > $this->balance($folio)) {
                throw ValidationException::withMessages(['amount' => 'Payment exceeds outstanding balance.']);
            }

            return $folio->payments()->create([
                'amount' => $data['amount'],
                'method' => $data['method'],
                'reference' => $data['reference'] ?? null,
                'paid_at' => now(),
            ]);
        });
    }

    public function completeHousekeeping(HousekeepingTask $task): HousekeepingTask
    {
        return DB::transaction(function () use ($task) {
            $task = HousekeepingTask::lockForUpdate()->findOrFail($task->id);

            $task->update(['status' => HousekeepingStatus::Completed, 'completed_at' => now()]);
            Room::whereKey($task->room_id)->update(['status' => RoomStatus::Available->value]);

            return $task;
        });
    }

    public function balance(Folio $folio): float
    {
        $total = (float) $folio->items()->selectRaw('COALESCE(SUM(quantity * unit_price), 0) as t')->value('t');
        $paid = (float) $folio->payments()->sum('amount');

        return round($total - $paid, 2);
    }

    private function assertBookable(Room $room, array $data, ?int $ignoreReservationId = null): void
    {
        if ($room->status === RoomStatus::Maintenance) {
            throw ValidationException::withMessages(['room_id' => "Room {$room->number} is under maintenance."]);
        }

        if ((int) $data['guests'] > $room->roomType->capacity) {
            throw ValidationException::withMessages(['guests' => "Room {$room->number} accommodates up to {$room->roomType->capacity} guests."]);
        }

        $conflict = Reservation::overlapping($data['check_in'], $data['check_out'])
            ->where('room_id', $room->id)
            ->when($ignoreReservationId, fn ($q) => $q->whereKeyNot($ignoreReservationId))
            ->exists();

        if ($conflict) {
            throw ValidationException::withMessages(['room_id' => "Room {$room->number} is already booked for the selected dates."]);
        }
    }

    private function assertStatus(Reservation $reservation, array $allowed): void
    {
        if (! in_array($reservation->status, $allowed, true)) {
            throw ValidationException::withMessages(['status' => "Action not allowed for a {$reservation->status->label()} reservation."]);
        }
    }

    private function addRoomCharge(Folio $folio, Reservation $reservation, Room $room): void
    {
        $folio->items()->create([
            'type' => FolioItemType::Room,
            'description' => "Room {$room->number} · {$room->roomType->name}",
            'quantity' => $reservation->nights,
            'unit_price' => $room->roomType->rate,
        ]);
    }
}