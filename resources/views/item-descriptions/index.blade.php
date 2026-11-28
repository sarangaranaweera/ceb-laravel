@extends('layouts.ceb')

@section('title', 'Item Catalog')

@section('content')
<div class="rounded-lg bg-white p-6 shadow">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <h1 class="text-xl font-semibold">Add / Edit Catalog Items</h1>
        <div class="flex gap-2">
            <a href="{{ route('item-descriptions.create') }}" class="rounded bg-[#025893] px-4 py-2 text-white">+ Add New</a>
            <a href="{{ route('bills.create') }}" class="rounded border px-4 py-2">New Bill</a>
            <a href="{{ route('dashboard') }}" class="rounded border px-4 py-2">Menu</a>
        </div>
    </div>
    <table id="catalog-table" class="display w-full text-sm">
        <thead>
            <tr>
                <th>Item no</th>
                <th>Description</th>
                <th>Unit</th>
                <th>Rate per unit</th>
                <th></th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css">
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    $('#catalog-table').DataTable({
        ajax: @json(route('item-descriptions.data')),
        columns: [
            { data: 'ITEM_NO' },
            { data: 'DESCRIPTION' },
            { data: 'UNIT' },
            { data: 'RATE_PER_UNIT' },
            {
                data: 'ITEM_NO',
                orderable: false,
                render: function (data) {
                    const editUrl = @json(url('/item-descriptions')) + '/' + encodeURIComponent(data) + '/edit';
                    return '<a class="text-[#025893] underline" href="' + editUrl + '">EDIT</a>';
                }
            }
        ],
        pageLength: 25
    });
});
</script>
@endpush
@endsection