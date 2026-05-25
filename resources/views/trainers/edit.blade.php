@extends('layouts.app')

@section('title', 'Edit Trainer')
@section('header', 'Edit Trainer')

@section('content')
    <div class="max-w-2xl rounded-xl bg-white p-4 shadow sm:p-6">
        <form method="POST" action="{{ route('trainers.update', $trainer) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">First Name</label>
                <input name="first_name" type="text" required class="mt-1 w-full rounded-lg border-gray-200" value="{{ old('first_name', $trainer->first_name) }}" />
                @error('first_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Last Name</label>
                <input name="last_name" type="text" required class="mt-1 w-full rounded-lg border-gray-200" value="{{ old('last_name', $trainer->last_name) }}" />
                @error('last_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input name="email" type="email" required class="mt-1 w-full rounded-lg border-gray-200" value="{{ old('email', $trainer->email) }}" />
                @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Phone (optional)</label>
                <input name="phone" type="text" class="mt-1 w-full rounded-lg border-gray-200" value="{{ old('phone', $trainer->phone) }}" />
                @error('phone')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700">Specialty (optional)</label>
                <input name="specialty" type="text" class="mt-1 w-full rounded-lg border-gray-200" value="{{ old('specialty', $trainer->specialty) }}" />
                @error('specialty')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <button type="submit" class="btn btn-primary btn-icon btn-save">Update Trainer</button>
        </form>
    </div>
@endsection

