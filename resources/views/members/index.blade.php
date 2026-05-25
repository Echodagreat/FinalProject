@extends('layouts.app')
@section('title', 'Members')
@section('header', 'Member Management')
@section('content')
<div class="flex flex-col justify-between gap-3 mb-6 sm:flex-row sm:items-center">
    <form method="GET" class="flex w-full gap-2 sm:w-auto">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Search member..."
               class="w-full border rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 sm:w-64">
    </form>
    <a href="{{ route('members.create') }}" class="btn btn-primary btn-icon btn-add">Add Member</a>
</div>
<div class="overflow-x-auto rounded-xl bg-white shadow">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
            <tr>
                <th class="px-4 py-3 text-left">#</th>
                <th class="px-4 py-3 text-left">Name</th>
                <th class="px-4 py-3 text-left">Email</th>
                <th class="px-4 py-3 text-left">Phone</th>
                <th class="px-4 py-3 text-left">Status</th>
                <th class="px-4 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($members as $member)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3">{{ $loop->iteration }}</td>
                <td class="px-4 py-3 font-medium">{{ $member->first_name }} {{ $member->last_name }}</td>
                <td class="px-4 py-3 text-gray-500">{{ $member->email }}</td>
                <td class="px-4 py-3 text-gray-500">{{ $member->phone ?? '—' }}</td>
                <td class="px-4 py-3">
                    @if($member->activeMembership)
                        <span class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-700">Active</span>
                    @else
                        <span class="px-2 py-1 rounded-full text-xs bg-red-100 text-red-700">Expired</span>
                    @endif
                </td>
                <td class="px-4 py-3">
                    <div class="btn-group">
                        <a href="{{ route('members.show', $member) }}" class="btn btn-secondary btn-sm btn-icon btn-view">View</a>
                        <a href="{{ route('members.edit', $member) }}" class="btn btn-edit btn-sm btn-icon btn-edit-icon">Edit</a>

                        <form id="member-delete-form-{{ $member->id }}" method="POST" action="{{ route('members.destroy', $member) }}">
                            @csrf @method('DELETE')
                            <button type="button"
                                class="btn btn-delete btn-sm btn-icon btn-delete-icon"
                                onclick="if (confirm('Are you sure you want to delete this member?')) { document.getElementById('member-delete-form-{{ $member->id }}').submit(); }">
                                Delete
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-4 py-6 text-center text-gray-400">No members found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4">{{ $members->links() }}</div>
</div>
@endsection
