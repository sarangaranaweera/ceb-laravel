@extends('layouts.ceb')

@section('title', 'Manage Users')

@section('content')
<div class="rounded-lg bg-white p-6 shadow">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <h1 class="text-xl font-semibold">Contractor accounts</h1>
        <div class="flex gap-2">
            <a href="{{ route('admin.users.create') }}" class="rounded bg-[#025893] px-4 py-2 text-white">+ Add user</a>
            <a href="{{ route('dashboard') }}" class="rounded border px-4 py-2">Menu</a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b font-bold">
                    <th class="p-2">Name</th>
                    <th class="p-2">Username</th>
                    <th class="p-2">Email</th>
                    <th class="p-2">Service center</th>
                    <th class="p-2"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr class="border-b">
                        <td class="p-2">{{ $user->name }}</td>
                        <td class="p-2">{{ $user->username }}</td>
                        <td class="p-2">{{ $user->email }}</td>
                        <td class="p-2">{{ $user->service_center ?? '—' }}</td>
                        <td class="p-2">
                            <a href="{{ route('admin.users.edit', $user) }}" class="text-[#025893] underline">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-4 text-gray-500">No contractor users yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection