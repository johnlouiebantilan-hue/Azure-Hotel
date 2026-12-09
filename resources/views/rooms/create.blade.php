@extends('layouts.app')
@section('title', 'Add Room')

@section('content')
<form method="POST" action="{{ route('rooms.store') }}" enctype="multipart/form-data" class="card max-w-2xl">
    @include('rooms._form')
</form>
@endsection
