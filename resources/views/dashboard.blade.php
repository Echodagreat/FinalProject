@extends('layouts.app')
@section('title', 'Dashboard')
@section('header', 'Dashboard')
@section('content')
<div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 xl:gap-6">
    <div class="rounded-xl border-l-4 border-blue-500 bg-white p-4 shadow sm:p-6">
        <p class="text-sm text-gray-500">Total Members</p>
        <p class="text-2xl font-bold text-gray-800 sm:text-3xl">{{ $totalMembers }}</p>
    </div>
    <div class="rounded-xl border-l-4 border-green-500 bg-white p-4 shadow sm:p-6">
        <p class="text-sm text-gray-500">Active Memberships</p>
        <p class="text-2xl font-bold text-gray-800 sm:text-3xl">{{ $activeMemberships }}</p>
    </div>
    <div class="rounded-xl border-l-4 border-red-500 bg-white p-4 shadow sm:p-6">
        <p class="text-sm text-gray-500">Expired Memberships</p>
        <p class="text-2xl font-bold text-gray-800 sm:text-3xl">{{ $expiredMemberships }}</p>
    </div>
    <div class="rounded-xl border-l-4 border-yellow-500 bg-white p-4 shadow sm:p-6">
        <p class="text-sm text-gray-500">Revenue This Month</p>
        <p class="break-words text-2xl font-bold text-gray-800 sm:text-3xl">₱{{ number_format($monthRevenue, 2) }}</p>
        <p class="mt-1 text-xs text-gray-400">Today: ₱{{ number_format($todayRevenue, 2) }}</p>
    </div>
</div>

{{-- quick buttons --}}
<div class="btn-group mb-8">
    <a href="{{ route('members.create') }}" class="btn btn-primary btn-icon btn-add">Add Member</a>
    <a href="{{ route('payments.create') }}" class="btn btn-success btn-icon btn-add">Record Payment</a>
</div>

{{-- recent payments --}}
<div class="rounded-xl bg-white p-4 shadow sm:p-6">
    <h2 class="mb-4 text-lg font-semibold text-gray-700">Recent Payments</h2>
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-xs uppercase text-gray-500">
            <tr>
                <th class="px-4 py-2 text-left">Member</th>
                <th class="px-4 py-2 text-left">Amount</th>
                <th class="px-4 py-2 text-left">Method</th>
                <th class="px-4 py-2 text-left">Date</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($recentPayments as $payment)
            <tr>
                <td class="px-4 py-2">{{ $payment->member->first_name }} {{ $payment->member->last_name }}</td>
                <td class="px-4 py-2 font-semibold text-green-600">₱{{ number_format($payment->amount, 2) }}</td>
                <td class="px-4 py-2 capitalize">{{ $payment->method }}</td>
                <td class="px-4 py-2 text-gray-500">{{ $payment->payment_date->format('M d, Y') }}</td>
            </tr>
            @empty
            <tr><td colspan="4" class="px-4 py-4 text-center text-gray-400">No payments recorded yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
