@extends('layouts.ceb')

@section('title', 'Bill #' . $bill->id)

@section('content')
@php
    $prefill = [
        'item_no' => request('item_no', ''),
        'description' => request('description', ''),
        'unit' => request('unit', ''),
        'rate_per_unit' => request('rate_per_unit', ''),
    ];
@endphp
<div class="space-y-6">
    <div class="rounded-lg bg-white p-4 shadow">
        <h1 class="text-lg font-semibold">Bill #{{ $bill->id }} — {{ $bill->job_no }} / {{ $bill->place }}</h1>
        <p class="text-gray-600">Issue: {{ $bill->issue_no }} · Date: {{ $bill->date->format('Y-m-d') }}</p>
    </div>

    <div class="rounded-lg bg-white p-4 shadow">
        <form method="GET" action="{{ route('bills.lookup', $bill) }}" class="flex flex-wrap items-end gap-2">
            <div class="grow">
                <label class="block text-sm font-medium">Item No (autocomplete)</label>
                <input type="text" name="description" id="item-autocomplete" class="mt-1 w-full max-w-2xl rounded border-gray-300 font-semibold shadow-sm">
            </div>
            <button type="submit" class="rounded bg-[#025893] px-4 py-2 text-white">Enter</button>
        </form>
    </div>

    <div class="rounded-lg bg-white p-4 shadow">
        <button type="button" id="toggle-manual" class="mb-4 rounded border px-3 py-1 text-sm">Manual / Auto</button>

        <form id="auto-form" method="POST" action="{{ route('bills.lines.store', $bill) }}" class="grid grid-cols-12 gap-2 border-b pb-4">
            @csrf
            <input type="hidden" name="mode" value="auto">
            <div class="col-span-1"><input name="item_no" value="{{ $prefill['item_no'] }}" class="w-full rounded border font-semibold" placeholder="Item"></div>
            <div class="col-span-5"><input name="description" value="{{ $prefill['description'] }}" required class="w-full rounded border font-semibold"></div>
            <div class="col-span-1"><input name="unit" value="{{ $prefill['unit'] }}" class="w-full rounded border font-semibold"></div>
            <div class="col-span-1"><input name="rate_per_unit" id="auto-rate" type="number" step="0.01" value="{{ $prefill['rate_per_unit'] }}" class="w-full rounded border font-semibold"></div>
            <div class="col-span-1"><input name="qty" id="auto-qty" type="number" value="1" required class="w-full rounded border"></div>
            <div class="col-span-1"><input name="amount" id="auto-amount" type="number" step="0.01" required class="w-full rounded border font-semibold"></div>
            <div class="col-span-2 flex items-center"><button type="submit" class="rounded bg-green-700 px-3 py-1 text-white">Save — Auto</button></div>
        </form>

        <form id="manual-form" method="POST" action="{{ route('bills.lines.store', $bill) }}" class="mt-4 grid hidden grid-cols-12 gap-2 bg-red-50 p-2">
            @csrf
            <input type="hidden" name="mode" value="manual">
            <div class="col-span-1"><input name="item_no" class="w-full rounded border bg-red-100 font-semibold"></div>
            <div class="col-span-5"><input name="description" required class="w-full rounded border bg-red-100 font-semibold"></div>
            <div class="col-span-1"><input name="unit" class="w-full rounded border bg-red-100 font-semibold"></div>
            <div class="col-span-1"><input name="rate_per_unit" id="manual-rate" type="number" step="0.01" class="w-full rounded border bg-red-100 font-semibold"></div>
            <div class="col-span-1"><input name="qty" id="manual-qty" type="number" value="1" required class="w-full rounded border bg-red-100"></div>
            <div class="col-span-1"><input name="amount" id="manual-amount" type="number" step="0.01" required class="w-full rounded border bg-red-100 font-semibold"></div>
            <div class="col-span-2 flex items-center"><button type="submit" class="rounded bg-green-700 px-3 py-1 text-white">Save — Manual</button></div>
        </form>
    </div>

    <div class="overflow-x-auto rounded-lg bg-white p-4 shadow">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b font-bold">
                    <th class="p-2">Item No</th>
                    <th class="p-2">Description</th>
                    <th class="p-2">Unit</th>
                    <th class="p-2 text-right">Rate</th>
                    <th class="p-2 text-center">Qty</th>
                    <th class="p-2 text-right">Amount</th>
                    <th class="p-2"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($bill->lineItems as $line)
                    <tr class="border-b bg-sky-100">
                        <td class="p-2 w-16">{{ $line->item_no }}</td>
                        <td class="p-2">{{ $line->description }}</td>
                        <td class="p-2">{{ $line->unit }}</td>
                        <td class="p-2 text-right">
                            @if((float) $line->amount == 0)
                            @else
                                {{ number_format($line->rate_per_unit, 2) }}
                            @endif
                        </td>
                        <td class="p-2 text-center">
                            @if((float) $line->amount != 0)
                                {{ $line->qty }}
                            @endif
                        </td>
                        <td class="p-2 text-right">
                            @if((float) $line->amount != 0)
                                {{ number_format($line->amount, 2) }}
                            @endif
                        </td>
                        <td class="p-2">
                            <form method="POST" action="{{ route('bills.lines.destroy', [$bill, $line]) }}" onsubmit="return confirm('Delete this line?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                <tr class="bg-green-200 font-bold">
                    <td colspan="5" class="p-2 text-right">TOTAL (Rs.)</td>
                    <td class="p-2 text-right">{{ number_format($bill->totalAmount(), 2) }}</td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="flex gap-4">
        <a href="{{ route('bills.print', $bill) }}" target="_blank" class="inline-flex items-center gap-2">
            <img src="{{ asset('images/print.jpg') }}" alt="Print" class="h-12 w-12" onerror="this.outerHTML='Print'">
        </a>
        <a href="{{ route('bills.create') }}" class="rounded border border-[#025893] px-4 py-2 text-[#025893]">Create New Bill</a>
        <a href="{{ route('dashboard') }}" class="text-gray-600 underline">Main menu</a>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const autoUrl = @json(route('item-descriptions.autocomplete'));
    const input = document.getElementById('item-autocomplete');
    let timer;
    let list = document.getElementById('ac-list');
    if (!list && input) {
        list = document.createElement('datalist');
        list.id = 'ac-list';
        input.setAttribute('list', 'ac-list');
        input.parentElement?.appendChild(list);
    }
    if (input && list) {
        input.addEventListener('input', function () {
            clearTimeout(timer);
            const term = this.value;
            if (term.length < 1) { list.innerHTML = ''; return; }
            timer = setTimeout(() => {
                fetch(autoUrl + '?term=' + encodeURIComponent(term), { headers: { 'Accept': 'application/json' } })
                    .then(r => r.json())
                    .then(rows => {
                        list.innerHTML = rows.map(r => '<option value="' + r.label + '">').join('');
                    });
            }, 200);
        });
    }

    function bindAmount(qtyId, rateId, amountId) {
        const qty = document.getElementById(qtyId);
        const rate = document.getElementById(rateId);
        const amount = document.getElementById(amountId);
        if (!qty || !rate || !amount) return;
        const calc = () => {
            const q = parseFloat(qty.value) || 0;
            const r = parseFloat(rate.value) || 0;
            amount.value = (q * r).toFixed(2);
        };
        qty.addEventListener('input', calc);
        rate.addEventListener('input', calc);
        amount.addEventListener('focus', calc);
    }
    bindAmount('auto-qty', 'auto-rate', 'auto-amount');
    bindAmount('manual-qty', 'manual-rate', 'manual-amount');

    document.getElementById('toggle-manual')?.addEventListener('click', function () {
        document.getElementById('auto-form')?.classList.toggle('hidden');
        document.getElementById('manual-form')?.classList.toggle('hidden');
    });
});
</script>
@endpush
@endsection