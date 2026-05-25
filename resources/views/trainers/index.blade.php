@extends('layouts.app')

@section('title', 'Trainers')
@section('header', 'Trainers')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-lg font-semibold">Trainer Management</h2>
            <p class="text-sm text-gray-500">Manage trainers and their assigned members.</p>
        </div>

        <a href="{{ route('trainers.create') }}" class="btn btn-primary btn-icon btn-add">Add Trainer</a>
    </div>

    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-4 py-3 text-left">Trainer</th>
                    <th class="px-4 py-3 text-left">Specialty</th>
                    <th class="px-4 py-3 text-left">Members</th>
                    <th class="px-4 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($trainers as $trainer)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <div class="font-semibold">{{ $trainer->first_name }} {{ $trainer->last_name }}</div>
                            <div class="text-xs text-gray-500">{{ $trainer->email }}</div>
                        </td>
                        <td class="px-4 py-3">{{ $trainer->specialty ?? '—' }}</td>
                        <td class="px-4 py-3 font-semibold">{{ $trainer->members_count ?? 0 }}</td>
                        <td class="px-4 py-3">
                            <div class="btn-group">
                                <a href="{{ route('trainers.edit', $trainer) }}" class="btn btn-edit btn-sm btn-icon btn-edit-icon">Edit</a>

                                <form id="trainer-delete-form-{{ $trainer->id }}" method="POST" action="{{ route('trainers.destroy', $trainer) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button"
                                        class="btn btn-delete btn-sm btn-icon btn-delete-icon"
                                        onclick="if (confirm('Are you sure you want to delete this trainer?')) { document.getElementById('trainer-delete-form-{{ $trainer->id }}').submit(); }">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-gray-500">No trainers found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">
        {{ $trainers->links() }}
    </div>
@endsection

