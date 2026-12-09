@extends('layouts.app')
@section('title', 'Rooms')

@section('content')
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="flex gap-2">
        <select name="status" class="input" onchange="this.form.submit()">
            <option value="">All statuses</option>
            @foreach ($statuses as $s)
                <option value="{{ $s->value }}" @selected(request('status') === $s->value)>{{ $s->label() }}</option>
            @endforeach
        </select>
        <select name="room_type_id" class="input" onchange="this.form.submit()">
            <option value="">All types</option>
            @foreach ($roomTypes as $t)
                <option value="{{ $t->id }}" @selected(request('room_type_id') == $t->id)>{{ $t->name }}</option>
            @endforeach
        </select>
    </form>
    <a href="{{ route('rooms.create') }}" class="btn">+ Add Room</a>
</div>

<div class="card overflow-x-auto p-0">
    <table class="w-full">
        <thead class="border-b border-slate-100 bg-slate-50/60">
            <tr><th class="th">Room</th><th class="th">Type</th><th class="th">Floor</th><th class="th">Rate</th><th class="th">Capacity</th><th class="th">Status</th><th class="th">Action</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($rooms as $room)
                <tr>
                    <td class="td">
                        <a href="{{ route('rooms.show', $room) }}" class="flex items-center gap-3">
                            <x-room-photo :room="$room" class="h-12 w-16 shrink-0 rounded-lg" />
                            <span class="font-medium text-navy">Room {{ $room->number }}</span>
                        </a>
                    </td>
                    <td class="td">{{ $room->roomType->name }}</td>
                    <td class="td">{{ $room->floor }}</td>
                    <td class="td font-medium text-navy">₱{{ number_format($room->roomType->rate, 2) }}<span class="text-xs font-normal text-slate-400"> /night</span></td>
                    <td class="td">{{ $room->roomType->capacity }} guests</td>
                    <td class="td"><x-badge :enum="$room->status" /></td>
                    <td class="td"><a href="{{ route('rooms.edit', $room) }}" class="btn-ghost btn-sm">Edit</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $rooms->links() }}</div>
@endsection