@extends('layouts.app')

@section('title', 'Payments')
@section('header', 'Payments')

@section('content')
    <div class="mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-lg font-semibold">Payment Management</h2>
                <p class="text-sm text-gray-500">View and filter recorded payments.</p>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('payments.create') }}" class="btn btn-success btn-icon btn-add">Record Payment</a>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-4 mb-6">
        <form method="GET" class="flex flex-col sm:flex-row gap-3 sm:items-end">
            <div class="sm:w-56">
                <label class="text-sm text-gray-600">Filter</label>
                <select name="filter" class="mt-1 w-full rounded-lg border-gray-200">
                    <option value="" {{ request('filter')=='' ? 'selected' : '' }}>All</option>
                    <option value="today" {{ request('filter')==='today' ? 'selected' : '' }}>Today</option>
                    <option value="week" {{ request('filter')==='week' ? 'selected' : '' }}>This Week</option>
                    <option value="month" {{ request('filter')==='month' ? 'selected' : '' }}>This Month</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary btn-icon btn-filter">Apply</button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-4 py-3 text-left">Member</th>
                    <th class="px-4 py-3 text-left">Amount</th>
                    <th class="px-4 py-3 text-left">Method</th>
                    <th class="px-4 py-3 text-left">Date</th>
                    <th class="px-4 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($payments as $payment)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            {{ $payment->member->first_name ?? 'Unknown' }} {{ $payment->member->last_name ?? '' }}
                            <div class="text-xs text-gray-500">{{ $payment->member->email ?? '' }}</div>
                        </td>
                        <td class="px-4 py-3 font-semibold text-green-700">₱{{ number_format($payment->amount, 2) }}</td>
                        <td class="px-4 py-3 capitalize">{{ $payment->method }}</td>
                        <td class="px-4 py-3 text-gray-700">{{ optional($payment->payment_date)->format('M d, Y') }}</td>
                        <td class="px-4 py-3">
                            <form id="payment-delete-form-{{ $payment->id }}" method="POST" action="{{ route('payments.destroy', $payment) }}">
                                @csrf
                                @method('DELETE')
                                <button type="button"
                                    class="btn btn-delete btn-sm btn-icon btn-delete-icon"
                                    onclick="if (confirm('Are you sure you want to delete this payment?')) { document.getElementById('payment-delete-form-{{ $payment->id }}').submit(); }">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                            No payments recorded yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">
        {{ $payments->links() }}
    </div>
@endsection

