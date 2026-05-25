@extends('layouts.app')

@section('title', 'Edit Payment')
@section('header', 'Edit Payment')

@section('content')
    <div class="max-w-2xl rounded-xl bg-white p-4 shadow sm:p-6">
        <form method="POST" action="{{ route('payments.update', $payment) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Member ID</label>
                <input name="member_id" type="number" class="mt-1 w-full rounded-lg border-gray-200" value="{{ old('member_id', $payment->member_id) }}" />
                @error('member_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Amount</label>
                <input name="amount" type="number" step="0.01" min="0" required class="mt-1 w-full rounded-lg border-gray-200" value="{{ old('amount', $payment->amount) }}" />
                @error('amount')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Payment Date</label>
                <input name="payment_date" type="date" required class="mt-1 w-full rounded-lg border-gray-200" value="{{ old('payment_date', $payment->payment_date) }}" />
                @error('payment_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Method</label>
                <select name="method" required class="mt-1 w-full rounded-lg border-gray-200">
                    @foreach(['cash'=>'Cash','gcash'=>'GCash','card'=>'Card'] as $key=>$label)
                        <option value="{{ $key }}" {{ old('method', $payment->method)===$key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('method')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700">Notes (optional)</label>
                <textarea name="notes" class="mt-1 w-full rounded-lg border-gray-200" rows="3">{{ old('notes', $payment->notes) }}</textarea>
                @error('notes')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <button type="submit" class="btn btn-primary btn-icon btn-save">Update Payment</button>
        </form>
    </div>
@endsection

