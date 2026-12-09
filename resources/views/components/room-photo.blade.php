@props(['room'])
@php
    $grad = ['from-sky-300 to-blue-500', 'from-indigo-300 to-sky-500', 'from-amber-200 to-orange-400'][($room->room_type_id - 1) % 3];
@endphp
<div {{ $attributes->merge(['class' => 'overflow-hidden bg-gradient-to-br '.$grad]) }}>
    @if ($room->image_url)
        <img src="{{ $room->image_url }}" alt="Room {{ $room->number }}" class="h-full w-full object-cover" loading="lazy">
    @endif
</div>
