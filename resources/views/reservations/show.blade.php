@extends('layouts.app')
@section('title', 'Reservation #'.$reservation->id)

@section('content')
@php($status = $reservation->status->value)
<div class="card mb-6">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <p class="text-xl font-semibold text-navy">{{ $reservation->guest->name }} <x-badge :enum="$reservation->status" /></p>
            <p class="text-sm text-slate-500">
                Room {{ $reservation->room->number }} · {{ $reservation->room->roomType->name }} ·
                {{ $reservation->check_in->format('M j, Y') }} → {{ $reservation->check_out->format('M j, Y') }}
                ({{ $reservation->nights }} night{{ $reservation->nights > 1 ? 's' : '' }}) · {{ $reservation->guests }} guest(s)
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            @if ($status === 'pending')
                <form method="POST" action="{{ route('reservations.confirm', $reservation) }}">@csrf<button class="btn">Confirm</button></form>
            @endif
            @if ($status === 'confirmed')
                <form method="POST" action="{{ route('reservations.check-in', $reservation) }}">@csrf<button class="btn">Check In</button></form>
            @endif
            @if ($status === 'checked_in')
                <form method="POST" action="{{ route('reservations.check-out', $reservation) }}">@csrf<button class="btn">Check Out</button></form>
            @endif
            @if (in_array($status, ['pending', 'confirmed']))
                <a href="{{ route('reservations.edit', $reservation) }}" class="btn-ghost">Edit</a>
                <form method="POST" action="{{ route('reservations.cancel', $reservation) }}" onsubmit="return confirm('Cancel this reservation?')">@csrf<button class="btn-danger">Cancel</button></form>
            @endif
        </div>
    </div>
</div>

@if ($reservation->folio)
    <div class="card">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="font-semibold">Folio</h2>
            <a href="{{ route('folios.show', $reservation->folio) }}" class="btn-ghost btn-sm">Open Folio</a>
        </div>
        <table class="w-full">
            @foreach ($reservation->folio->items as $item)
                <tr class="border-t border-slate-100">
                    <td class="td">{{ $item->description }}</td>
                    <td class="td">{{ $item->quantity }} × ₱{{ number_format($item->unit_price, 2) }}</td>
                    <td class="td text-right">₱{{ number_format($item->amount, 2) }}</td>
                </tr>
            @endforeach
            <tr class="border-t border-slate-200 font-semibold">
                <td class="td" colspan="2">Balance Due</td>
                <td class="td text-right">₱{{ number_format($balance, 2) }}</td>
            </tr>
        </table>
    </div>
@endif
@endsection