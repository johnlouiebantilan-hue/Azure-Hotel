@extends('layouts.app')
@section('title', 'Folio · '.$folio->reservation->guest->name)

@section('content')
<div class="mb-4"><a href="{{ route('reservations.show', $folio->reservation) }}" class="text-sm text-azure">← Back to reservation</a></div>

<div class="grid gap-6 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
        <div class="card overflow-x-auto p-0">
            <table class="w-full">
                <thead class="border-b border-slate-200 bg-slate-50">
                    <tr><th class="th">Description</th><th class="th">Type</th><th class="th">Qty</th><th class="th">Unit</th><th class="th text-right">Amount</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($folio->items as $item)
                        <tr>
                            <td class="td">{{ $item->description }}</td>
                            <td class="td">{{ $item->type->label() }}</td>
                            <td class="td">{{ $item->quantity }}</td>
                            <td class="td">₱{{ number_format($item->unit_price, 2) }}</td>
                            <td class="td text-right">₱{{ number_format($item->amount, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card overflow-x-auto p-0">
            <table class="w-full">
                <thead class="border-b border-slate-200 bg-slate-50">
                    <tr><th class="th">Payment</th><th class="th">Method</th><th class="th">Reference</th><th class="th text-right">Amount</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($folio->payments as $p)
                        <tr>
                            <td class="td">{{ $p->paid_at->format('M j, Y g:i A') }}</td>
                            <td class="td">{{ $p->method->label() }}</td>
                            <td class="td">{{ $p->reference ?? '—' }}</td>
                            <td class="td text-right">₱{{ number_format($p->amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td class="td text-slate-500" colspan="4">No payments yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="space-y-6">
        <div class="card">
            <div class="flex justify-between text-sm"><span>Total</span><span>₱{{ number_format($folio->total, 2) }}</span></div>
            <div class="flex justify-between text-sm"><span>Paid</span><span>₱{{ number_format($folio->paid, 2) }}</span></div>
            <div class="mt-2 flex justify-between border-t border-slate-200 pt-2 font-semibold text-navy"><span>Balance</span><span>₱{{ number_format($balance, 2) }}</span></div>
        </div>

        @if ($folio->status->value === 'open')
            <form method="POST" action="{{ route('folios.items.store', $folio) }}" class="card space-y-3">
                @csrf
                <h3 class="font-semibold">Add Charge</h3>
                <input name="description" placeholder="Description" class="input" required>
                <div class="grid grid-cols-2 gap-2">
                    <input type="number" name="quantity" value="1" min="1" class="input" required>
                    <input type="number" name="unit_price" step="0.01" min="0" placeholder="₱ Price" class="input" required>
                </div>
                <button class="btn w-full justify-center">Add Charge</button>
            </form>

            <form method="POST" action="{{ route('folios.payments.store', $folio) }}" class="card space-y-3">
                @csrf
                <h3 class="font-semibold">Record Payment</h3>
                <input type="number" name="amount" step="0.01" min="0.01" max="{{ $balance }}" value="{{ $balance > 0 ? $balance : '' }}" class="input" required>
                <select name="method" class="input" required>
                    @foreach (\App\Enums\PaymentMethod::cases() as $m)
                        <option value="{{ $m->value }}">{{ $m->label() }}</option>
                    @endforeach
                </select>
                <input name="reference" placeholder="Reference (optional)" class="input">
                <button class="btn w-full justify-center">Record Payment</button>
            </form>
        @endif
    </div>
</div>
@endsection