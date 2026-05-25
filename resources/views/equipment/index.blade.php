@extends('layouts.app')

@section('title', 'Equipment')
@section('header', 'Equipment')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-lg font-semibold">Equipment Management</h2>
            <p class="text-sm text-gray-500">Track available and maintenance equipment.</p>
        </div>

        <a href="{{ route('equipment.create') }}" class="btn btn-primary btn-icon btn-add">Add Equipment</a>
    </div>

    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-4 py-3 text-left">Name</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left">Quantity</th>
                    <th class="px-4 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($equipment as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-semibold">{{ $item->name }}</td>
                        <td class="px-4 py-3">
                            @php($status = $item->status)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                {{ $status === 'available' ? 'bg-green-100 text-green-700' : '' }}
                                {{ $status === 'in_use' ? 'bg-blue-100 text-blue-700' : '' }}
                                {{ $status === 'maintenance' ? 'bg-yellow-100 text-yellow-700' : '' }}">
                                {{ $status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 font-semibold">{{ $item->quantity }}</td>
                        <td class="px-4 py-3">
                            <div class="btn-group">
                                <a href="{{ route('equipment.edit', $item) }}" class="btn btn-edit btn-sm btn-icon btn-edit-icon">Edit</a>
                                <form id="equipment-delete-form-{{ $item->id }}" method="POST" action="{{ route('equipment.destroy', $item) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button"
                                        class="btn btn-delete btn-sm btn-icon btn-delete-icon"
                                        onclick="if (confirm('Are you sure you want to delete this equipment item?')) { document.getElementById('equipment-delete-form-{{ $item->id }}').submit(); }">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-gray-500">No equipment found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">
        {{ $equipment->links() }}
    </div>
@endsection

