@extends('layouts.app')

@section('title', 'Reports')
@section('header', 'Reports')

@section('content')
    {{-- report page --}}
    <div class="space-y-6">

        <div class="rounded-xl bg-white p-4 shadow sm:p-6">
            <h2 class="text-xl font-bold">Ascend Gym Reports</h2>
            <p class="text-sm text-gray-500 mt-1">Member activity and revenue overview.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="rounded-xl bg-white p-4 shadow sm:p-6">
                <h3 class="text-lg font-semibold">Revenue Breakdown</h3>
                <p class="text-sm text-gray-500">Daily / Weekly / Monthly revenue.</p>

                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-4 py-3 text-left">Period</th>
                                <th class="px-4 py-3 text-left">Total Revenue</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach(($revenueSummary ?? []) as $row)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3">{{ $row->period }}</td>
                                    <td class="px-4 py-3 font-semibold">₱{{ number_format($row->total ?? 0, 2) }}</td>
                                </tr>
                            @endforeach
                            @if(empty($revenueSummary))
                                <tr>
                                    <td colspan="2" class="px-4 py-8 text-center text-gray-500">No revenue data yet.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-xl bg-white p-4 shadow sm:p-6">
                <h3 class="text-lg font-semibold">Revenue by Membership Type</h3>
                <p class="text-sm text-gray-500">Totals grouped by membership plan.</p>

                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-4 py-3 text-left">Membership Type</th>
                                <th class="px-4 py-3 text-left">Total Revenue</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach(($membershipRevenue ?? []) as $row)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3">{{ $row->plan ?? '—' }}</td>
                                    <td class="px-4 py-3 font-semibold">₱{{ number_format($row->total ?? 0, 2) }}</td>
                                </tr>
                            @endforeach
                            @if(empty($membershipRevenue))
                                <tr>
                                    <td colspan="2" class="px-4 py-8 text-center text-gray-500">No membership revenue data yet.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-xl bg-white p-4 shadow sm:p-6">
                <h3 class="text-lg font-semibold">Trainer Report</h3>
                <p class="text-sm text-gray-500">Assigned members per trainer + sessions completed.</p>

                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-4 py-3 text-left">Trainer</th>
                                <th class="px-4 py-3 text-left">Assigned Members</th>
                                <th class="px-4 py-3 text-left">Sessions Completed</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach(($trainerReport ?? []) as $row)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3">{{ $row->first_name }} {{ $row->last_name }}</td>
                                    <td class="px-4 py-3">{{ $row->assigned_members ?? 0 }}</td>
                                    <td class="px-4 py-3">{{ $row->sessions_completed ?? 0 }}</td>
                                </tr>
                            @endforeach
                            @if(empty($trainerReport))
                                <tr>
                                    <td colspan="3" class="px-4 py-8 text-center text-gray-500">No trainer report data yet.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-xl bg-white p-4 shadow sm:p-6">
                <h3 class="text-lg font-semibold">Payment Report</h3>
                <p class="text-sm text-gray-500">Revenue by month.</p>

                <div class="mt-4 flex items-baseline justify-between">
                    <div class="text-sm text-gray-600">Total Revenue</div>
                    <div class="text-2xl font-bold text-green-700">₱{{ number_format($totalRevenue ?? 0, 2) }}</div>
                </div>

                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-4 py-3 text-left">Month</th>
                                <th class="px-4 py-3 text-left">Year</th>
                                <th class="px-4 py-3 text-left">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($paymentReport as $row)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3">{{ $row->month }}</td>
                                    <td class="px-4 py-3">{{ $row->year }}</td>
                                    <td class="px-4 py-3 font-semibold">₱{{ number_format($row->total ?? 0, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-8 text-center text-gray-500">No payments found yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-xl bg-white p-4 shadow sm:p-6 lg:col-span-2">
                <h3 class="text-lg font-semibold">Member Summary</h3>
                <p class="text-sm text-gray-500">Memberships and payments per member.</p>

                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-4 py-3 text-left">Member</th>
                                <th class="px-4 py-3 text-left">Memberships</th>
                                <th class="px-4 py-3 text-left">Payments</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($memberReport as $member)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3">
                                        <div class="font-semibold">{{ $member->first_name }} {{ $member->last_name }}</div>
                                        <div class="text-xs text-gray-500">{{ $member->email }}</div>
                                    </td>
                                    <td class="px-4 py-3">{{ $member->memberships_count ?? 0 }}</td>
                                    <td class="px-4 py-3">{{ $member->payments_count ?? 0 }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-8 text-center text-gray-500">No member report data yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection

