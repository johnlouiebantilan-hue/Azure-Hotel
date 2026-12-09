@extends('layouts.app')
@section('title', 'New Reservation')

@section('content')
<form method="GET" action="{{ route('reservations.create') }}" class="card mb-6 grid gap-4 sm:grid-cols-3">
    <div>
        <label class="label">Check-in</label>
        <input type="date" name="check_in" value="{{ request('check_in') }}" min="{{ today()->toDateString() }}" class="input" required>
    </div>
    <div>
        <label class="label">Check-out</label>
        <input type="date" name="check_out" value="{{ request('check_out') }}" min="{{ today()->addDay()->toDateString() }}" class="input" required>
    </div>
    <div class="flex items-end"><button class="btn">Find Available Rooms</button></div>
</form>

@if (request()->filled(['check_in', 'check_out']))
    @if ($rooms->isEmpty())
        <p class="text-sm text-slate-500">No rooms available for those dates.</p>
    @else
        <form method="POST" action="{{ route('reservations.store') }}" class="card grid gap-4 sm:grid-cols-2">
            @csrf
            <input type="hidden" name="check_in" value="{{ request('check_in') }}">
            <input type="hidden" name="check_out" value="{{ request('check_out') }}">
            <div>
                <label class="label">Guest <a href="{{ route('guests.create') }}" class="text-azure">(new)</a></label>
                <select name="guest_id" class="input" required>
                    @foreach ($guests as $g)
                        <option value="{{ $g->id }}" @selected(old('guest_id') == $g->id)>{{ $g->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label">Room</label>
                <select name="room_id" class="input" required>
                    @foreach ($rooms as $room)
                        <option value="{{ $room->id }}" @selected(old('room_id') == $room->id)>{{ $room->number }} · {{ $room->roomType->name }} — ₱{{ number_format($room->roomType->rate, 2) }}/night</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label">Number of Guests</label>
                <input type="number" name="guests" min="1" max="10" value="{{ old('guests', 1) }}" class="input" required>
            </div>
            <div class="flex items-end"><button class="btn">Create Reservation</button></div>
        </form>
    @endif
@endif
@endsection