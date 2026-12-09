@extends('layouts.app')
@section('title', 'Guests')

@section('content')
<div class="mb-4 flex items-center justify-between gap-3">
    <form method="GET" class="flex gap-2">
        <input name="q" value="{{ request('q') }}" placeholder="Search name, contact, ID…" class="input">
        <button class="btn-ghost">Search</button>
    </form>
    <a href="{{ route('guests.create') }}" class="btn">Add Guest</a>
</div>

<div class="card overflow-x-auto p-0">
    <table class="w-full">
        <thead class="border-b border-slate-200 bg-slate-50">
            <tr><th class="th">Name</th><th class="th">Contact</th><th class="th">ID Number</th><th class="th"></th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($guests as $g)
                <tr>
                    <td class="td font-medium"><a href="{{ route('guests.show', $g) }}" class="text-azure">{{ $g->name }}</a></td>
                    <td class="td">{{ $g->contact }}</td>
                    <td class="td">{{ $g->id_number }}</td>
                    <td class="td text-right"><a href="{{ route('guests.edit', $g) }}" class="btn-ghost btn-sm">Edit</a></td>
                </tr>
            @empty
                <tr><td class="td text-slate-500" colspan="4">No guests found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $guests->links() }}</div>
@endsection