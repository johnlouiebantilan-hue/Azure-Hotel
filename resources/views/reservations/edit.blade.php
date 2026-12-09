@extends('layouts.app')
@section('title', 'Edit Reservation')

@section('content')
<form method="POST" action="{{ route('reservations.update', $reservation) }}" class="card grid max-w-3xl gap-4 sm:grid-cols-2">
    @csrf @method('PUT')
    <div>
        <label class="label">Guest</label>
        <select name="guest_id" class="input" required>
            @foreach ($guests as $g)
                <option value="{{ $g->id }}" @selected(old('guest_id', $reservation->guest_id) == $g->id)>{{ $g->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="label">Room</label>
        <select name="room_id" class="input" required>
            @foreach ($rooms as $room)
                <option value="{{ $room->id }}" @selected(old('room_id', $reservation->room_id) == $room->id)>{{ $room->number }} · {{ $room->roomType->name }} — ₱{{ number_format($room->roomType->rate, 2) }}/night</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="label">Check-in</label>
        <input type="date" name="check_in" value="{{ old('check_in', $reservation->check_in->toDateString()) }}" class="input" required>
    </div>
    <div>
        <label class="label">Check-out</label>
        <input type="date" name="check_out" value="{{ old('check_out', $reservation->check_out->toDateString()) }}" class="input" required>
    </div>
    <div>
        <label class="label">Number of Guests</label>
        <input type="number" name="guests" min="1" max="10" value="{{ old('guests', $reservation->guests) }}" class="input" required>
    </div>
    <div class="flex items-end gap-2">
        <button class="btn">Save</button>
        <a href="{{ route('reservations.show', $reservation) }}" class="btn-ghost">Cancel</a>
    </div>
</form>
@endsection