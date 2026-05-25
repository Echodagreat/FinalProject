@extends('layouts.app')

@section('title', 'Edit Equipment')
@section('header', 'Edit Equipment')

@section('content')
    <div class="max-w-2xl rounded-xl bg-white p-4 shadow sm:p-6">
        <form method="POST" action="{{ route('equipment.update', $equipment) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Name</label>
                <input name="name" type="text" required class="mt-1 w-full rounded-lg border-gray-200" value="{{ old('name', $equipment->name) }}" />
                @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Description (optional)</label>
                <textarea name="description" class="mt-1 w-full rounded-lg border-gray-200" rows="3">{{ old('description', $equipment->description) }}</textarea>
                @error('description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <select name="status" required class="mt-1 w-full rounded-lg border-gray-200">
                    @foreach(['available'=>'Available','in_use'=>'In use','maintenance'=>'Maintenance'] as $key=>$label)
                        <option value="{{ $key }}" {{ old('status', $equipment->status)===$key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700">Quantity</label>
                <input name="quantity" type="number" min="1" required class="mt-1 w-full rounded-lg border-gray-200" value="{{ old('quantity', $equipment->quantity) }}" />
                @error('quantity')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <button type="submit" class="btn btn-primary btn-icon btn-save">Update Equipment</button>
        </form>
    </div>
@endsection

