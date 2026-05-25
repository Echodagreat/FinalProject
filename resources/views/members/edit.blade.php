@extends('layouts.app')

@section('title', 'Edit Member')
@section('header', 'Edit Member')

@section('content')
    <div class="max-w-2xl rounded-xl bg-white p-4 shadow sm:p-6">
        <form method="POST" action="{{ route('members.update', $member) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">First Name</label>
                <input name="first_name" type="text" class="mt-1 w-full rounded-lg border-gray-200" value="{{ old('first_name', $member->first_name) }}" required>
                @error('first_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Last Name</label>
                <input name="last_name" type="text" class="mt-1 w-full rounded-lg border-gray-200" value="{{ old('last_name', $member->last_name) }}" required>
                @error('last_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input name="email" type="email" class="mt-1 w-full rounded-lg border-gray-200" value="{{ old('email', $member->email) }}" required>
                @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Phone</label>
                <input name="phone" type="text" class="mt-1 w-full rounded-lg border-gray-200" value="{{ old('phone', $member->phone) }}">
                @error('phone')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Address</label>
                <input name="address" type="text" class="mt-1 w-full rounded-lg border-gray-200" value="{{ old('address', $member->address) }}">
                @error('address')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Birthdate</label>
                <input name="birthdate" type="date" class="mt-1 w-full rounded-lg border-gray-200" value="{{ old('birthdate', optional($member->birthdate)->format('Y-m-d')) }}">
                @error('birthdate')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700">Gender</label>
                <select name="gender" class="mt-1 w-full rounded-lg border-gray-200">
                    @foreach(['male'=>'Male','female'=>'Female','other'=>'Other'] as $value=>$label)
                        <option value="{{ $value }}" {{ old('gender', $member->gender) === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('gender')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <button type="submit" class="btn btn-primary btn-icon btn-save">Update Member</button>
        </form>
    </div>
@endsection

