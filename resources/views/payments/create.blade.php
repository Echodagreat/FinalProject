@extends('layouts.app')

@section('title', 'Record Payment')
@section('header', 'Record Payment')

@section('content')
    <div class="max-w-2xl rounded-xl bg-white p-4 shadow sm:p-6">
        <form method="POST" action="{{ route('payments.store') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Member</label>
                <select name="member_id" required class="mt-1 w-full rounded-lg border-gray-200">
                    <option value="">Select a member</option>
                    @foreach($members as $member)
                        <option value="{{ $member->id }}" {{ old('member_id')==$member->id ? 'selected' : '' }}>
                            {{ $member->first_name }} {{ $member->last_name }}
                        </option>
                    @endforeach
                </select>
                @error('member_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Amount</label>
                <input name="amount" type="number" step="0.01" min="0" required value="{{ old('amount') }}"
                       class="mt-1 w-full rounded-lg border-gray-200" />
                @error('amount')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Payment Date</label>
                <input name="payment_date" type="date" required value="{{ old('payment_date') }}"
                       class="mt-1 w-full rounded-lg border-gray-200" />
                @error('payment_date')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Method</label>
                <select name="method" required class="mt-1 w-full rounded-lg border-gray-200">
                    @foreach(['cash'=>'Cash','gcash'=>'GCash','card'=>'Card'] as $key=>$label)
                        <option value="{{ $key }}" {{ old('method')===$key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('method')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700">Notes (optional)</label>
                <textarea name="notes" class="mt-1 w-full rounded-lg border-gray-200" rows="3">{{ old('notes') }}</textarea>
                @error('notes')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary btn-icon btn-save">
                Save Payment
            </button>
        </form>
    </div>
@endsection

