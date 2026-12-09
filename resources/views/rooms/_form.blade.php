@csrf
<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label class="label">Room Number</label>
        <input name="number" value="{{ old('number', $room->number ?? '') }}" class="input" required>
    </div>
    <div>
        <label class="label">Floor</label>
        <input type="number" name="floor" value="{{ old('floor', $room->floor ?? 1) }}" class="input" required>
    </div>
    <div>
        <label class="label">Room Type</label>
        <select name="room_type_id" class="input" required>
            @foreach ($roomTypes as $t)
                <option value="{{ $t->id }}" @selected(old('room_type_id', $room->room_type_id ?? null) == $t->id)>{{ $t->name }} — ₱{{ number_format($t->rate, 2) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="label">Status</label>
        <select name="status" class="input" required>
            @foreach ($statuses as $s)
                <option value="{{ $s->value }}" @selected(old('status', isset($room) ? $room->status->value : 'available') === $s->value)>{{ $s->label() }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="mt-4">
    <label class="label">Room Photo</label>
    @isset($room)
        <x-room-photo :room="$room" class="mb-3 h-32 w-48 rounded-xl" />
    @endisset
    <input type="file" name="image" accept="image/*" class="input">
</div>
<div class="mt-6 flex gap-2">
    <button class="btn">Save</button>
    <a href="{{ route('rooms.index') }}" class="btn-ghost">Cancel</a>
</div>