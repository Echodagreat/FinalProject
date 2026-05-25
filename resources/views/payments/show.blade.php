@extends('layouts.app')

@section('title', 'Payment Details')
@section('header', 'Payment Details')

@section('content')
    <div class="max-w-2xl rounded-xl bg-white p-4 shadow sm:p-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold">Payment</h2>
                <p class="text-sm text-gray-500">Recorded payment information</p>
            </div>
            <a href="{{ route('payments.index') }}" class="btn btn-secondary btn-sm">Back</a>
        </div>

        <div class="mt-6 space-y-3 text-sm">
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Member</span>
                <span class="font-medium">{{ $payment->member->first_name ?? '' }} {{ $payment->member->last_name ?? '' }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Email</span>
                <span class="font-medium">{{ $payment->member->email ?? '' }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Amount</span>
                <span class="font-semibold text-green-700">₱{{ number_format($payment->amount ?? 0, 2) }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Method</span>
                <span class="font-medium">{{ $payment->method }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Payment Date</span>
                <span class="font-medium">{{ optional($payment->payment_date)->format('M d, Y') }}</span>
            </div>
            @if(!empty($payment->notes))
                <div>
                    <div class="text-gray-600">Notes</div>
                    <div class="mt-1 text-gray-800">{{ $payment->notes }}</div>
                </div>
            @endif
        </div>

        <div class="btn-group mt-6">
            <form id="payment-delete-form-{{ $payment->id }}" method="POST" action="{{ route('payments.destroy', $payment) }}">
                @csrf
                @method('DELETE')
                <button type="button"
                    class="btn btn-delete btn-icon btn-delete-icon"
                    onclick="if (confirm('Are you sure you want to delete this payment?')) { document.getElementById('payment-delete-form-{{ $payment->id }}').submit(); }">
                    Delete payment
                </button>
            </form>
        </div>

    </div>
@endsection

