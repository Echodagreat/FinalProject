@extends('layouts.app')

@section('title', 'Schedules')
@section('header', 'Schedules')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-lg font-semibold">Schedule Management</h2>
            <p class="text-sm text-gray-500">View upcoming schedules.</p>
        </div>

        <a href="{{ route('schedules.create') }}" class="btn btn-primary btn-icon btn-add">Add Schedule</a>
    </div>

    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-4 py-3 text-left">Title</th>
                    <th class="px-4 py-3 text-left">Trainer</th>
                    <th class="px-4 py-3 text-left">Member</th>
                    <th class="px-4 py-3 text-left">Date</th>
                    <th class="px-4 py-3 text-left">Time</th>
                    <th class="px-4 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($schedules as $schedule)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-semibold">{{ $schedule->title }}</td>
                        <td class="px-4 py-3">
                            {{ $schedule->trainer->first_name ?? '—' }} {{ $schedule->trainer->last_name ?? '' }}
                        </td>
                        <td class="px-4 py-3">
                            {{ $schedule->member->first_name ?? '—' }} {{ $schedule->member->last_name ?? '' }}
                        </td>
                        <td class="px-4 py-3">{{ optional($schedule->schedule_date)->format('M d, Y') }}</td>
                        <td class="px-4 py-3">{{ $schedule->start_time }} - {{ $schedule->end_time }}</td>
                        <td class="px-4 py-3">
                            <div class="btn-group">
                                <a href="{{ route('schedules.edit', $schedule) }}" class="btn btn-edit btn-sm btn-icon btn-edit-icon">Edit</a>

                                <form id="schedule-delete-form-{{ $schedule->id }}" method="POST" action="{{ route('schedules.destroy', $schedule) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button"
                                        class="btn btn-delete btn-sm btn-icon btn-delete-icon"
                                        onclick="if (confirm('Are you sure you want to delete this schedule?')) { document.getElementById('schedule-delete-form-{{ $schedule->id }}').submit(); }">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">No schedules found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">
        {{ $schedules->links() }}
    </div>
@endsection

