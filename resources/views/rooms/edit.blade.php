@extends('layouts.app')
@section('title', 'Edit Room '.$room->number)

@section('content')
<form method="POST" action="{{ route('rooms.update', $room) }}" enctype="multipart/form-data" class="card max-w-2xl">
    @method('PUT')
    @include('rooms._form')
</form>
<form method="POST" action="{{ route('rooms.destroy', $room) }}" class="mt-4" onsubmit="return confirm('Delete this room?')">
    @csrf @method('DELETE')
    <button class="btn-danger btn-sm">Delete Room</button>
</form>
@endsection
