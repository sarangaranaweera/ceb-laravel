@extends('layouts.ceb')

@section('title', 'Main Menu')

@section('content')
    <div class="rounded-lg bg-white p-8 shadow">
        <div class="mb-8 text-center">
            <img src="{{ asset('images/ceb.jpg') }}" alt="CEB" class="mx-auto h-28 w-44 object-contain" onerror="this.style.display='none'">
            <h1 class="mt-4 text-2xl font-bold text-gray-800">Contractor Billing System</h1>
        </div>
        <nav class="mx-auto flex max-w-md flex-col gap-3 text-lg">
            <a href="{{ route('bills.create') }}" class="rounded bg-[#025893] px-4 py-3 text-center text-white hover:bg-[#024577]">Create New Bill</a>
            @if (auth()->user()->is_admin)
                <a href="{{ route('item-descriptions.index') }}" class="rounded border border-[#025893] px-4 py-3 text-center text-[#025893] hover:bg-blue-50">Manage Item Catalog</a>
                <a href="{{ route('admin.users.index') }}" class="rounded border border-[#025893] px-4 py-3 text-center text-[#025893] hover:bg-blue-50">Manage Users</a>
            @endif
            <a href="{{ route('manual-bill.show') }}" class="rounded border border-gray-300 px-4 py-3 text-center text-gray-700 hover:bg-gray-50">Manual Bill Form</a>
        </nav>

        @if ($bills->isNotEmpty())
            <div class="mx-auto mt-10 max-w-3xl">
                <h2 class="mb-3 text-lg font-semibold text-gray-800">Recent bills <span class="text-sm font-normal text-gray-500">(last 3)</span></h2>
                <div class="overflow-x-auto rounded border border-gray-200">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50 font-semibold">
                            <tr>
                                <th class="p-2">Bill #</th>
                                <th class="p-2">Job / Place</th>
                                <th class="p-2">Date</th>
                                <th class="p-2 text-right">Total (Rs.)</th>
                                <th class="p-2"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($bills as $bill)
                                <tr class="border-t">
                                    <td class="p-2">{{ $bill->id }}</td>
                                    <td class="p-2">{{ $bill->job_no }} — {{ $bill->place }}</td>
                                    <td class="p-2">{{ $bill->date->format('Y-m-d') }}</td>
                                    <td class="p-2 text-right">{{ number_format((float) ($bill->line_items_total ?? 0), 2) }}</td>
                                    <td class="p-2">
                                        <a href="{{ route('bills.edit', $bill) }}" class="text-[#025893] underline">Open</a>
                                    </td>
                                </tr>
                            @endforeach
                            <tr class="border-t bg-green-100 font-bold">
                                <td class="p-2 text-right" colspan="3">Grand total (Rs.)</td>
                                <td class="p-2 text-right">{{ number_format($grandTotal, 2) }}</td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
@endsection