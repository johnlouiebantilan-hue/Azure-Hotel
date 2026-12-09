@extends('layouts.app')
@section('title', $guest->name)

@section('content')
<div class="card mb-6 flex items-center justify-between">
    <div>
        <p class="text-xl font-semibold text-navy">{{ $guest->name }}</p>
        <p class="text-sm text-slate-500">{{ $guest->contact }} · ID {{ $guest->id_number }}</p>
    </div>
    <a href="{{ route('guests.edit', $guest) }}" class="btn-ghost">Edit</a>
</div>

<div class="card overflow-x-auto p-0">
    <table class="w-full">
        <thead class="border-b border-slate-200 bg-slate-50">
            <tr><th class="th">Room</th><th class="th">Check-in</th><th class="th">Check-out</th><th class="th">Status</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($guest->reservations as $r)
                <tr>
                    <td class="td"><a href="{{ route('reservations.show', $r) }}" class="text-azure">{{ $r->room->number }} · {{ $r->room->roomType->name }}</a></td>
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