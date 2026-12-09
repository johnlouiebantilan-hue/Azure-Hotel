@extends('layouts.app')
@section('title', 'Overview')

@section('content')
@php
    $tile = [
        'available' => 'from-emerald-300 to-emerald-500',
        'occupied' => 'from-sky-400 to-blue-600',
        'cleaning' => 'from-amber-300 to-orange-400',
        'maintenance' => 'from-rose-300 to-rose-500',
    ];
    $stats = [
        ["Today's Check-in", $arrivals->count(), 'login', 'bg-emerald-50', 'text-emerald-500'],
        ["Today's Check-out", $departures->count(), 'logout', 'bg-rose-50', 'text-rose-500'],
        ['Rooms Available', $available, 'check', 'bg-sky-50', 'text-sky-500'],
        ['Occupancy', $occupancyRate.'%', 'chart', 'bg-amber-50', 'text-amber-500'],
    ];
@endphp

<div class="grid gap-6 xl:grid-cols-3">
    <div class="space-y-6 xl:col-span-2">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($stats as [$label, $value, $icon, $bg, $fg])
                <div class="rounded-2xl {{ $bg }} p-4">
                    <div class="flex items-center gap-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white {{ $fg }}"><x-icon :name="$icon" class="h-5 w-5" /></span>
                        <span class="text-2xl font-bold text-navy">{{ $value }}</span>
                    </div>
                    <p class="mt-3 text-xs font-medium text-slate-500">{{ $label }}</p>
                </div>
            @endforeach
        </div>

        <div class="card">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="font-semibold text-navy">Rooms</h2>
                <a href="{{ route('rooms.index') }}" class="text-xs font-medium text-azure">View all</a>
            </div>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                @foreach ($rooms as $room)
                    <a href="{{ route('rooms.show', $room) }}" class="group relative h-24 overflow-hidden rounded-xl bg-gradient-to-br {{ $tile[$room->status->value] }} p-3 text-white shadow-sm transition hover:-translate-y-0.5">
                        <p class="text-lg font-bold">#{{ $room->number }}</p>
                        <p class="text-xs opacity-90">{{ $room->roomType->name }}</p>
                        <p class="absolute bottom-2 left-3 text-[11px] font-medium uppercase tracking-wide opacity-90">{{ $room->status->label() }}</p>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="card p-0">
            <div class="flex items-center justify-between px-5 py-4">
                <h2 class="font-semibold text-navy">Guest List</h2>
                <a href="{{ route('reservations.create') }}" class="btn btn-sm">New Booking</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="border-y border-slate-100 bg-slate-50/60">
                        <tr><th class="th">Guest</th><th class="th">Check-in</th><th class="th">Check-out</th><th class="th">Room</th><th class="th">Total</th><th class="th">Status</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recent as $r)
                            <tr>
                                <td class="td font-medium text-navy"><a href="{{ route('reservations.show', $r) }}">{{ $r->guest->name }}</a></td>
                                <td class="td">{{ $r->check_in->format('M j') }}</td>
                                <td class="td">{{ $r->check_out->format('M j') }}</td>
                                <td class="td">#{{ $r->room->number }} · {{ $r->room->roomType->name }}</td>
                                <td class="td">₱{{ number_format($r->folio?->total ?? 0, 2) }}</td>
                                <td class="td"><x-badge :enum="$r->status" /></td>
                            </tr>
                        @empty
                            <tr><td class="td text-slate-400" colspan="6">No reservations yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="card">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="font-semibold text-navy">Room Clean</h2>
                <span class="rounded-full bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-600">{{ $pendingTasks }} pending</span>
            </div>
            @forelse ($tasks as $task)
                <div class="flex items-center justify-between border-t border-slate-100 py-3 first:border-0">
                    <div>
                        <p class="text-sm font-medium text-navy">#{{ $task->room->number }}</p>
                        <p class="text-xs text-slate-400">{{ $task->room->roomType->name }}</p>
                    </div>
                    <form method="POST" action="{{ route('housekeeping.complete', $task) }}">@csrf @method('PATCH')<button class="btn btn-sm">Mark Clean</button></form>
                </div>
            @empty
                <p class="text-sm text-slate-400">All rooms are clean.</p>
            @endforelse
        </div>

        <div class="card">
            <h2 class="mb-3 font-semibold text-navy">Today's Arrivals</h2>
            @forelse ($arrivals as $r)
                <div class="flex items-center justify-between border-t border-slate-100 py-3 first:border-0">
                    <div>
                        <a href="{{ route('reservations.show', $r) }}" class="text-sm font-medium text-navy">{{ $r->guest->name }}</a>
                        <p class="text-xs text-slate-400">#{{ $r->room->number }} · {{ $r->room->roomType->name }}</p>
                    </div>
                    <form method="POST" action="{{ route($r->status->value === 'pending' ? 'reservations.confirm' : 'reservations.check-in', $r) }}">
                        @csrf
                        <button class="btn btn-sm">{{ $r->status->value === 'pending' ? 'Confirm' : 'Check in' }}</button>
                    </form>
                </div>
            @empty
                <p class="text-sm text-slate-400">No arrivals today.</p>
            @endforelse
        </div>

        <div class="card">
            <h2 class="mb-3 font-semibold text-navy">Today's Departures</h2>
            @forelse ($departures as $r)
                <div class="flex items-center justify-between border-t border-slate-100 py-3 first:border-0">
                    <div>
                        <a href="{{ route('reservations.show', $r) }}" class="text-sm font-medium text-navy">{{ $r->guest->name }}</a>
                        <p class="text-xs text-slate-400">#{{ $r->room->number }} · {{ $r->room->roomType->name }}</p>
                    </div>
                    <a href="{{ route('folios.show', $r->folio) }}" class="btn-ghost btn-sm">Folio</a>
                </div>
            @empty
                <p class="text-sm text-slate-400">No departures today.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection