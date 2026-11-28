@extends('layouts.ceb')

@section('title', 'Add Item')

@section('content')
<div class="mx-auto max-w-2xl rounded-lg bg-white p-6 shadow">
    <h1 class="mb-6 text-xl font-semibold">Add New Item</h1>
    <form method="POST" action="{{ route('item-descriptions.store') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block font-medium">Item No</label>
            <input type="text" name="item_no" value="{{ old('item_no') }}" required placeholder="A 1.1" class="mt-1 w-full rounded border-gray-300 text-lg">
            @error('item_no') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block font-medium">Description</label>
            <input type="text" name="description" value="{{ old('description') }}" required class="mt-1 w-full rounded border-gray-300 text-lg">
            @error('description') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block font-medium">Unit</label>
            <input type="text" name="unit" value="{{ old('unit', 'No') }}" class="mt-1 w-full rounded border-gray-300">
        </div>
        <div>
            <label class="block font-medium">Rate per unit</label>
            <input type="number" step="0.01" name="rate_per_unit" value="{{ old('rate_per_unit') }}" required class="mt-1 w-full rounded border-gray-300">
            @error('rate_per_unit') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div class="flex gap-3">
            <button type="submit" class="rounded bg-[#025893] px-6 py-2 text-white">Save</button>
            <a href="{{ route('item-descriptions.index') }}" class="rounded border px-4 py-2">Back</a>
        </div>
    </form>
</div>
@endsection