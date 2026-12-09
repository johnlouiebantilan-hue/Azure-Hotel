@extends('layouts.app')
@section('title', 'Reservations')

@section('content')
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="flex gap-2">
        <input name="q" value="{{ request('q') }}" placeholder="Search guest…" class="input">
        <select name="status" class="input" onchange="this.form.submit()">
            <option value="">All statuses</option>
            @foreach ($statuses as $s)
                <option value="{{ $s->value }}" @selected(request('status') === $s->value)>{{ $s->label() }}</option>
            @endforeach
        </select>
        <button class="btn-ghost">Search</button>
    </form>
    <a href="{{ route('reservations.create') }}" class="btn">New Reservation</a>
</div>

<div class="card overflow-x-auto p-0">
    <table class="w-full">
        <thead class="border-b border-slate-200 bg-slate-50">
            <tr><th class="th">Guest</th><th class="th">Room</th><th class="th">Check-in</th><th class="th">Check-out</th><th class="th">Status</th><th class="th"></th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($reservations as $r)
                <tr>
                    <td class="td font-medium">{{ $r->guest->name }}</td>
                    <td class="td">{{ $r->room->number }} · {{ $r->room->roomType->name }}</td>
                    <td class="td">{{ $r->check_in->format('M j, Y') }}</td>
                    <td class="td">{{ $r->check_out->format('M j, Y') }}</td>
                    <td class="td"><x-badge :enum="$r->status" /></td>
                    <td class="td text-right"><a href="{{ route('reservations.show', $r) }}" class="btn-ghost btn-sm">View</a></td>
                </tr>
            @empty
                <tr><td class="td text-slate-500" colspan="6">No reservations found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $reservations->links() }}</div>
@endsection