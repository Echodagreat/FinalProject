@extends('layouts.app')

@section('title', 'Trainer Details')
@section('header', 'Trainer Details')

@section('content')
    <div class="max-w-4xl rounded-xl bg-white p-4 shadow sm:p-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold">{{ $trainer->first_name }} {{ $trainer->last_name }}</h2>
                <p class="text-sm text-gray-500">{{ $trainer->email }} · {{ $trainer->specialty ?? '—' }}</p>
            </div>
            <a href="{{ route('trainers.index') }}" class="btn btn-secondary btn-sm">Back</a>
        </div>

        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="font-semibold text-lg mb-3">Assigned Members</h3>
                <div class="space-y-2">
                    @forelse($trainer->members as $member)
                        <div class="border rounded-lg p-3">
                            <div class="font-medium">{{ $member->first_name }} {{ $member->last_name }}</div>
                            <div class="text-xs text-gray-500">{{ $member->email ?? '' }}</div>
                        </div>
                    @empty
                        <div class="text-sm text-gray-500">No assigned members yet.</div>
                    @endforelse
                </div>
            </div>

            <div>
                <h3 class="font-semibold text-lg mb-3">Assign Member</h3>
                <form method="POST" action="{{ route('trainers.assign', $trainer) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Member</label>
                        <select name="member_id" required class="mt-1 w-full rounded-lg border-gray-200">
                            <option value="">Select member</option>
                            @foreach($members as $member)
                                <option value="{{ $member->id }}">{{ $member->first_name }} {{ $member->last_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    @error('member_id')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    <button type="submit" class="btn btn-success btn-icon btn-save">Assign</button>
                </form>
            </div>
        </div>

        <div class="btn-group mt-6">
            <a href="{{ route('trainers.edit', $trainer) }}" class="btn btn-edit btn-icon btn-edit-icon">Edit</a>
        </div>
    </div>
@endsection

