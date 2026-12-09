@extends('layouts.app')
@section('title', 'Edit Guest')

@section('content')
<form method="POST" action="{{ route('guests.update', $guest) }}" class="card max-w-2xl">
    @method('PUT')
    @include('guests._form')
</form>
<form method="POST" action="{{ route('guests.destroy', $guest) }}" class="mt-4" onsubmit="return confirm('Delete this guest?')">
    @csrf @method('DELETE')
    <button class="btn-danger btn-sm">Delete Guest</button>
</form>
@endsection