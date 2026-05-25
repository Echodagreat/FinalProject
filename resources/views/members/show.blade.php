@extends('layouts.app')

@section('title', 'Member Details')
@section('header', 'Member Details')

@section('content')
    <div class="max-w-4xl rounded-xl bg-white p-4 shadow sm:p-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold">{{ $member->first_name }} {{ $member->last_name }}</h2>
                <p class="text-sm text-gray-500">{{ $member->email ?? '—' }} · {{ $member->phone ?? '—' }}</p>
            </div>
            <a href="{{ route('members.index') }}" class="btn btn-secondary btn-sm">Back</a>
        </div>

        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="font-semibold text-lg mb-3">Profile</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Email</span>
                        <span class="font-medium">{{ $member->email ?? '—' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Phone</span>
                        <span class="font-medium">{{ $member->phone ?? '—' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Gender</span>
                        <span class="font-medium">{{ $member->gender ?? '—' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Birthdate</span>
                        <span class="font-medium">{{ optional($member->birthdate)->format('M d, Y') ?? '—' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Address</span>
                        <span class="font-medium">{{ $member->address ?? '—' }}</span>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="font-semibold text-lg mb-3">Memberships</h3>
                <div class="space-y-2">
                    @forelse($member->memberships as $membership)
                        <div class="border rounded-lg p-3 text-sm">
                            <div class="font-medium">{{ $membership->plan ?? 'Plan' }}</div>
                            <div class="text-xs text-gray-500">{{ $membership->status ?? '—' }}</div>
                            <div class="text-xs text-gray-500">
                                {{ optional($membership->start_date)->format('M d, Y') ?? '—' }} → {{ optional($membership->end_date)->format('M d, Y') ?? '—' }}
                            </div>
                        </div>
                    @empty
                        <div class="text-sm text-gray-500">No memberships found.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="mt-6">
            <h3 class="font-semibold text-lg mb-3">Trainers</h3>
            <div class="flex flex-wrap gap-3">
                @forelse($member->trainers as $trainer)
                    <div class="border rounded-lg px-4 py-3 text-sm bg-gray-50">
                        <div class="font-medium">{{ $trainer->first_name }} {{ $trainer->last_name }}</div>
                        <div class="text-xs text-gray-500">{{ $trainer->email ?? '' }}</div>
                    </div>
                @empty
                    <div class="text-sm text-gray-500">No trainers assigned.</div>
                @endforelse
            </div>
        </div>

        <div class="mt-6">
            <h3 class="font-semibold text-lg mb-3">Payments</h3>
            <div class="space-y-2">
                @forelse($member->payments as $payment)
                    <div class="border rounded-lg p-3 text-sm flex items-center justify-between gap-4">
                        <div>
                            <div class="font-medium">₱{{ number_format($payment->amount ?? 0, 2) }}</div>
                            <div class="text-xs text-gray-500">{{ $payment->method ?? '' }}</div>
                        </div>
                        <div class="text-xs text-gray-500">
                            {{ optional($payment->payment_date)->format('M d, Y') ?? '—' }}
                        </div>
                    </div>
                @empty
                    <div class="text-sm text-gray-500">No payments found.</div>
                @endforelse
            </div>
        </div>

        <div class="btn-group mt-6">
            <a href="{{ route('members.edit', $member) }}" class="btn btn-edit btn-icon btn-edit-icon">Edit</a>
        </div>
    </div>
@endsection

