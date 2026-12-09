@extends('layouts.app')
@section('title', 'Housekeeping')

@section('content')
<div class="card overflow-x-auto p-0">
    <table class="w-full">
        <thead class="border-b border-slate-200 bg-slate-50">
            <tr><th class="th">Room</th><th class="th">Type</th><th class="th">Status</th><th class="th">Created</th><th class="th"></th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($tasks as $task)
                <tr>
                    <td class="td font-medium">{{ $task->room->number }}</td>
                    <td class="td">{{ $task->room->roomType->name }}</td>
                    <td class="td"><x-badge :enum="$task->status" /></td>
                    <td class="td">{{ $task->created_at->format('M j, g:i A') }}</td>
                    <td class="td text-right">
                        @if ($task->status->value !== 'completed')
                            <form method="POST" action="{{ route('housekeeping.complete', $task) }}">@csrf @method('PATCH')<button class="btn btn-sm">Mark Clean</button></form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td class="td text-slate-500" colspan="5">No housekeeping tasks.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $tasks->links() }}</div>
@endsection