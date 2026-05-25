@extends('layouts.app')

@section('title', 'Schedule Details')
@section('header', 'Schedule Details')

@section('content')
    <div class="max-w-3xl rounded-xl bg-white p-4 shadow sm:p-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold">{{ $schedule->title }}</h2>
                <p class="text-sm text-gray-500">{{ optional($schedule->schedule_date)->format('M d, Y') }} · {{ $schedule->start_time }} - {{ $schedule->end_time }}</p>
            </div>
            <a href="{{ route('schedules.index') }}" class="btn btn-secondary btn-sm">Back</a>
        </div>

        <div class="mt-6 space-y-3 text-sm">
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Trainer</span>
                <span class="font-medium">{{ $schedule->trainer->first_name ?? '—' }} {{ $schedule->trainer->last_name ?? '' }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Member</span>
                <span class="font-medium">{{ $schedule->member->first_name ?? '—' }} {{ $schedule->member->last_name ?? '' }}</span>
            </div>
        </div>

        @if(!empty($schedule->notes))
            <div class="mt-6">
                <div class="text-sm text-gray-600">Notes</div>
                <div class="mt-1 text-gray-800">{{ $schedule->notes }}</div>
            </div>
        @endif
    </div>
@endsection

