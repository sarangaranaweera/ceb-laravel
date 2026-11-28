@extends('layouts.ceb')

@section('title', 'Edit Item ' . $item->item_no)

@section('content')
<div class="mx-auto max-w-2xl rounded-lg bg-white p-6 shadow">
    <h1 class="mb-6 text-xl font-semibold">Edit Item No {{ $item->item_no }}</h1>
    <form method="POST" action="{{ route('item-descriptions.update', $item->item_no) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block font-medium">Item No</label>
            <input type="text" value="{{ $item->item_no }}" disabled class="mt-1 w-full rounded border bg-gray-100 text-lg">
        </div>
        <div>
            <label class="block font-medium">Description</label>
            <input type="text" name="description" value="{{ old('description', $item->description) }}" required class="mt-1 w-full rounded border-gray-300 text-lg">
            @error('description') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block font-medium">Unit</label>
            <input type="text" name="unit" value="{{ old('unit', $item->unit) }}" class="mt-1 w-full rounded border-gray-300">
        </div>
        <div>
            <label class="block font-medium">Rate per unit</label>
            <input type="number" step="0.01" name="rate_per_unit" value="{{ old('rate_per_unit', $item->rate_per_unit) }}" required class="mt-1 w-full rounded border-gray-300">
            @error('rate_per_unit') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div class="flex gap-3">
            <button type="submit" class="rounded bg-[#025893] px-6 py-2 text-white">Update</button>
            <a href="{{ route('item-descriptions.index') }}" class="rounded border px-4 py-2">Back</a>
        </div>
    </form>
</div>
@endsection