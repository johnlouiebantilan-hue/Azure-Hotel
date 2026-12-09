@extends('layouts.app')
@section('title', 'Room '.$room->number)

@section('content')
<div class="card mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <p class="text-xl font-semibold text-navy">Room {{ $room->number }} <x-badge :enum="$room->status" /></p>
        <p class="text-sm text-slate-500">Floor {{ $room->floor }} · {{ $room->roomType->name }} · ₱{{ number_format($room->roomType->rate, 2) }}/night · up to {{ $room->roomType->capacity }} guests</p>
    </div>
    <a href="{{ route('rooms.edit', $room) }}" class="btn-ghost">Edit</a>
</div>

<div class="card overflow-x-auto p-0">
    <table class="w-full">
        <thead class="border-b border-slate-200 bg-slate-50">
            <tr><th class="th">Guest</th><th class="th">Check-in</th><th class="th">Check-out</th><th class="th">Status</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($room->reservations as $r)
                <tr>
                    <td class="td"><a href="{{ route('reservations.show', $r) }}" class="text-azure">{{ $r->guest->name }}</a></td>
                    <td class="td">{{ $r->check_in->format('M j, Y') }}</td>
                    <td class="td">{{ $r->check_out->format('M j, Y') }}</td>
                    <td class="td"><x-badge :enum="$r->status" /></td>
                </tr>
            @empty
                <tr><td class="td text-slate-500" colspan="4">No reservations yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection