<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ascend - @yield('title', 'Gym Management')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans antialiased">
<div class="flex min-h-screen flex-col lg:flex-row">
    {{-- side menu --}}
    <aside class="flex w-full flex-col bg-gradient-to-b from-gray-900 to-gray-800 text-gray-100 shadow-2xl lg:sticky lg:top-0 lg:h-screen lg:w-64 lg:border-r lg:border-gray-200">
        <div class="border-b border-gray-700 p-4 sm:p-5 lg:p-6">
            <a href="{{ route('dashboard') }}" class="brand-logo">
                <span class="brand-logo-mark">⚡</span>
                <span class="brand-logo-text text-white">Ascend</span>
            </a>
        </div>
        <nav class="flex gap-2 overflow-x-auto p-3 text-sm lg:flex-1 lg:flex-col lg:space-y-1 lg:overflow-visible lg:p-4">
            <a href="{{ route('dashboard') }}" class="flex shrink-0 items-center gap-3 rounded-xl px-4 py-3 text-gray-300 transition-all duration-200 hover:bg-gold-600 hover:text-white {{ request()->routeIs('dashboard') ? 'bg-gold-500 text-white shadow-md' : '' }}">Dashboard</a>
            <a href="{{ route('members.index') }}" class="flex shrink-0 items-center gap-3 rounded-xl px-4 py-3 text-gray-300 transition-all duration-200 hover:bg-gold-600 hover:text-white {{ request()->routeIs('members.*') ? 'bg-gold-500 text-white shadow-md' : '' }}">Members</a>
            <a href="{{ route('payments.index') }}" class="flex shrink-0 items-center gap-3 rounded-xl px-4 py-3 text-gray-300 transition-all duration-200 hover:bg-gold-600 hover:text-white {{ request()->routeIs('payments.*') ? 'bg-gold-500 text-white shadow-md' : '' }}">Payments</a>
            <a href="{{ route('trainers.index') }}" class="flex shrink-0 items-center gap-3 rounded-xl px-4 py-3 text-gray-300 transition-all duration-200 hover:bg-gold-600 hover:text-white {{ request()->routeIs('trainers.*') ? 'bg-gold-500 text-white shadow-md' : '' }}">Trainers</a>
            <a href="{{ route('schedules.index') }}" class="flex shrink-0 items-center gap-3 rounded-xl px-4 py-3 text-gray-300 transition-all duration-200 hover:bg-gold-600 hover:text-white {{ request()->routeIs('schedules.*') ? 'bg-gold-500 text-white shadow-md' : '' }}">Schedules</a>
            <a href="{{ route('equipment.index') }}" class="flex shrink-0 items-center gap-3 rounded-xl px-4 py-3 text-gray-300 transition-all duration-200 hover:bg-gold-600 hover:text-white {{ request()->routeIs('equipment.*') ? 'bg-gold-500 text-white shadow-md' : '' }}">Equipment</a>
            <a href="{{ route('reports.index') }}" class="flex shrink-0 items-center gap-3 rounded-xl px-4 py-3 text-gray-300 transition-all duration-200 hover:bg-gold-600 hover:text-white {{ request()->routeIs('reports.*') ? 'bg-gold-500 text-white shadow-md' : '' }}">Reports</a>
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('users.index') }}" class="flex shrink-0 items-center gap-3 rounded-xl px-4 py-3 text-gray-300 transition-all duration-200 hover:bg-gold-600 hover:text-white {{ request()->routeIs('users.*') ? 'bg-gold-500 text-white shadow-md' : '' }}">Users</a>
            @endif
        </nav>
        <div class="flex items-center justify-between gap-3 border-t border-gray-700 p-3 text-xs text-gray-400 lg:block lg:p-4">
            <div class="min-w-0">
                <div class="truncate font-semibold text-gray-200">{{ auth()->user()->name }}</div>
                <div class="text-gray-500">{{ ucfirst(auth()->user()->role) }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="lg:mt-3">
                @csrf
                <button type="submit" class="btn btn-delete btn-sm btn-icon btn-delete-icon w-full justify-start">Sign out</button>
            </form>
        </div>
    </aside>

    {{-- main area --}}
    <main class="flex min-w-0 flex-1 flex-col">
        <header class="flex items-center justify-between border-b border-gray-200 bg-white/80 px-4 py-4 shadow-lg backdrop-blur-md sm:px-6 lg:px-8 lg:py-6">
            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">@yield('header', 'Dashboard')</h1>
        </header>
        <div class="app-main-content w-full min-w-0 flex-1 p-4 sm:p-6 lg:p-8">
            @if(session('success'))
                <div class="mb-6 rounded-xl border border-success-border bg-success-bg px-4 py-3 text-success-DEFAULT shadow-lg sm:px-6 sm:py-4">
                    ✓ {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mb-6 rounded-xl border border-danger-border bg-danger-bg px-4 py-3 text-danger-DEFAULT shadow-lg sm:px-6 sm:py-4">
                    <ul class="list-disc list-inside text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </div>
    </main>
</div>
</body>
</html>
