@extends('layouts.app')

@section('title', 'Edit Schedule')
@section('header', 'Edit Schedule')

@section('content')
    <div class="max-w-2xl rounded-xl bg-white p-4 shadow sm:p-6">
        <form method="POST" action="{{ route('schedules.update', $schedule) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Trainer</label>
                <select name="trainer_id" required class="mt-1 w-full rounded-lg border-gray-200">
                    @foreach($trainers as $trainer)
                        <option value="{{ $trainer->id }}" {{ old('trainer_id', $schedule->trainer_id)==$trainer->id ? 'selected' : '' }}>
                            {{ $trainer->first_name }} {{ $trainer->last_name }}
                        </option>
                    @endforeach
                </select>
                @error('trainer_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Member (optional)</label>
                <select name="member_id" class="mt-1 w-full rounded-lg border-gray-200">
                    <option value="">No member</option>
                    @foreach($members as $member)
                        <option value="{{ $member->id }}" {{ old('member_id', $schedule->member_id)==$member->id ? 'selected' : '' }}>
                            {{ $member->first_name }} {{ $member->last_name }}
                        </option>
                    @endforeach
                </select>
                @error('member_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Title</label>
                <input name="title" type="text" required class="mt-1 w-full rounded-lg border-gray-200" value="{{ old('title', $schedule->title) }}" />
                @error('title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Schedule Date</label>
                <input name="schedule_date" type="date" required class="mt-1 w-full rounded-lg border-gray-200" value="{{ old('schedule_date', $schedule->schedule_date) }}" />
                @error('schedule_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Start Time</label>
                    <input name="start_time" type="time" required class="mt-1 w-full rounded-lg border-gray-200" value="{{ old('start_time', $schedule->start_time) }}" />
                    @error('start_time')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">End Time</label>
                    <input name="end_time" type="time" required class="mt-1 w-full rounded-lg border-gray-200" value="{{ old('end_time', $schedule->end_time) }}" />
                    @error('end_time')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700">Notes (optional)</label>
                <textarea name="notes" class="mt-1 w-full rounded-lg border-gray-200" rows="3">{{ old('notes', $schedule->notes) }}</textarea>
                @error('notes')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <button type="submit" class="btn btn-primary btn-icon btn-save">Update Schedule</button>
        </form>
    </div>
@endsection

