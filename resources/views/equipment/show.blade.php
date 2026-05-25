@extends('layouts.app')

@section('title', 'Equipment Details')
@section('header', 'Equipment Details')

@section('content')
    <div class="max-w-3xl rounded-xl bg-white p-4 shadow sm:p-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold">{{ $equipment->name }}</h2>
                <p class="text-sm text-gray-500">Status: {{ $equipment->status }} · Qty: {{ $equipment->quantity }}</p>
            </div>
            <a href="{{ route('equipment.index') }}" class="btn btn-secondary btn-sm">Back</a>
        </div>

        @if(!empty($equipment->description))
            <div class="mt-6">
                <div class="text-sm text-gray-600">Description</div>
                <div class="mt-1 text-gray-800">{{ $equipment->description }}</div>
            </div>
        @endif

        <div class="btn-group mt-6">
            <a href="{{ route('equipment.edit', $equipment) }}" class="btn btn-edit btn-icon btn-edit-icon">Edit</a>
        </div>
    </div>
@endsection

