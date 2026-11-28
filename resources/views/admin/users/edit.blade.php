@extends('layouts.ceb')

@section('title', 'Edit User')

@section('content')
<div class="mx-auto max-w-lg rounded-lg bg-white p-6 shadow">
    <h1 class="mb-6 text-xl font-semibold">Edit user: {{ $user->username }}</h1>
    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block font-medium">Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="mt-1 w-full rounded border-gray-300 shadow-sm">
            @error('name') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block font-medium">Username</label>
            <input type="text" name="username" value="{{ old('username', $user->username) }}" required class="mt-1 w-full rounded border-gray-300 shadow-sm">
            @error('username') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block font-medium">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="mt-1 w-full rounded border-gray-300 shadow-sm">
            @error('email') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block font-medium">New password</label>
            <input type="password" name="password" class="mt-1 w-full rounded border-gray-300 shadow-sm">
            <p class="mt-1 text-xs text-gray-500">Leave blank to keep the current password.</p>
            @error('password') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block font-medium">Confirm new password</label>
            <input type="password" name="password_confirmation" class="mt-1 w-full rounded border-gray-300 shadow-sm">
        </div>
        <div>
            <label class="block font-medium">Address</label>
            <input type="text" name="address" value="{{ old('address', $user->address) }}" class="mt-1 w-full rounded border-gray-300 shadow-sm">
            @error('address') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block font-medium">Service center (C.S.C.)</label>
            <input type="text" name="service_center" value="{{ old('service_center', $user->service_center) }}" class="mt-1 w-full rounded border-gray-300 shadow-sm">
            @error('service_center') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="rounded bg-[#025893] px-4 py-2 text-white">Update user</button>
            <a href="{{ route('admin.users.index') }}" class="rounded border px-4 py-2">Cancel</a>
        </div>
    </form>
</div>
@endsection