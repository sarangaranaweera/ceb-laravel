@extends('layouts.ceb')

@section('title', 'Basic Bill Details')

@section('content')
    <div class="rounded-lg bg-white p-6 shadow">
        <h1 class="mb-6 text-xl font-semibold">Basic Details Of The Bill</h1>
        <form method="POST" action="{{ route('bills.store') }}" class="mx-auto max-w-md space-y-4">
            @csrf
            <div>
                <label class="block font-medium">Job Number</label>
                <input type="text" name="job_number" value="{{ old('job_number') }}" required class="mt-1 w-full rounded border-gray-300 shadow-sm">
                @error('job_number') <p class="text-red-600 text-xs">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block font-medium">Place</label>
                <input type="text" name="place" value="{{ old('place') }}" required class="mt-1 w-full rounded border-gray-300 shadow-sm">
                @error('place') <p class="text-red-600 text-xs">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block font-medium">Bill No</label>
                <input type="text" name="bill_no" value="{{ old('bill_no') }}" class="mt-1 w-full rounded border-gray-300 shadow-sm">
            </div>
            <div>
                <label class="block font-medium">Date</label>
                <input type="date" name="date" value="{{ old('date', now()->toDateString()) }}" required class="mt-1 w-full rounded border-gray-300 shadow-sm">
                @error('date') <p class="text-red-600 text-xs">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block font-medium">Completed Date</label>
                <input type="date" name="completed_date" value="{{ old('completed_date', now()->toDateString()) }}" required class="mt-1 w-full rounded border-gray-300 shadow-sm">
                @error('completed_date') <p class="text-red-600 text-xs">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block font-medium">Issue No</label>
                <input type="text" name="issue_no" value="{{ old('issue_no') }}" required class="mt-1 w-full rounded border-gray-300 shadow-sm">
                @error('issue_no') <p class="text-red-600 text-xs">{{ $message }}</p> @enderror
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="rounded bg-[#025893] px-6 py-2 text-white hover:bg-[#024577]">Continue</button>
                <a href="{{ route('dashboard') }}" class="rounded border px-4 py-2 text-gray-600">Back</a>
            </div>
        </form>
        <p class="mt-8 text-center">
            <a href="{{ route('item-descriptions.index') }}" class="text-[#025893] underline">Add / Edit catalog items</a>
            ·
            <a href="{{ route('manual-bill.show') }}" class="text-[#025893] underline">Manual bill</a>
        </p>
    </div>
@endsection