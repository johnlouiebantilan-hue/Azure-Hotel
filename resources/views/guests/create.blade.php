@extends('layouts.app')
@section('title', 'Add Guest')

@section('content')
<form method="POST" action="{{ route('guests.store') }}" class="card max-w-2xl">
    @include('guests._form')
</form>
@endsection