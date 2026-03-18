<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>@yield('title', 'UICT Attendance')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxStyles
    @livewireStyles
</head>
<body class="h-full bg-zinc-50 dark:bg-zinc-900 antialiased">

<div class="min-h-full" x-data="{ sidebarOpen: false }">

    {{-- Mobile sidebar backdrop --}}
    <div x-show="sidebarOpen"
         x-transition:enter="transition-opacity ease-linear duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="sidebarOpen = false"
         class="fixed inset-0 bg-zinc-900/80 z-40 lg:hidden"></div>

    {{-- Sidebar --}}
    <div :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
         class="fixed inset-y-0 left-0 z-50 w-64 bg-white dark:bg-zinc-800
                border-r border-zinc-200 dark:border-zinc-700
                flex flex-col transition-transform duration-300 ease-in-out
                lg:translate-x-0 lg:static lg:inset-auto">

        {{-- Logo --}}
        <div class="flex items-center gap-3 px-5 py-5 border-b border-zinc-200 dark:border-zinc-700 shrink-0">
            <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14v6"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-bold text-zinc-900 dark:text-white leading-none">UICT</p>
                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Attendance System</p>
            </div>
        </div>

        {{-- Active semester badge --}}
        @php
            $activeSem = \App\Models\Semester::with('academicYear')->where('is_active', true)->first();
        @endphp
        @if($activeSem)
            <div class="mx-4 mt-4 px-3 py-2 bg-blue-50 dark:bg-blue-900/30 rounded-lg border border-blue-100 dark:border-blue-800 shrink-0">
                <p class="text-xs font-semibold text-blue-700 dark:text-blue-400">{{ $activeSem->academicYear->name }}</p>
                <p class="text-xs text-blue-600 dark:text-blue-500">{{ $activeSem->name }}</p>
            </div>
        @else
            <div class="mx-4 mt-4 px-3 py-2 bg-amber-50 dark:bg-amber-900/30 rounded-lg border border-amber-200 dark:border-amber-800 shrink-0">
                <p class="text-xs font-semibold text-amber-700 dark:text-amber-400">No active semester</p>
                <p class="text-xs text-amber-600 dark:text-amber-500">Contact admin</p>
            </div>
        @endif

        {{-- Nav --}}
        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">

            @php
                $navLinks = [
                    [
                        'route' => 'coordinator.dashboard',
                        'label' => 'Dashboard',
                        'icon'  => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
                    ],
                    [
                        'route' => 'coordinator.sessions.index',
                        'label' => 'Sessions',
                        'icon'  => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
                    ],
                    [
                        'route' => 'coordinator.sessions.create',
                        'label' => 'New Session',
                        'icon'  => 'M12 4v16m8-8H4',
                    ],
                    [
                        'route' => 'coordinator.reports.index',
                        'label' => 'Reports',
                        'icon'  => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                    ],
                ];
            @endphp

            @foreach($navLinks as $link)
                <a href="{{ route($link['route']) }}"
                   @class([
                       'flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors',
                       'bg-blue-50 text-blue-700 dark:bg-blue-900/40 dark:text-blue-400' => request()->routeIs($link['route']),
                       'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-zinc-700/60' => !request()->routeIs($link['route']),
                   ])>
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $link['icon'] }}"/>
                    </svg>
                    {{ $link['label'] }}
                </a>
            @endforeach

        </nav>

        {{-- User footer --}}
        <div class="shrink-0 border-t border-zinc-200 dark:border-zinc-700 p-4">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-blue-100 dark:bg-blue-900/50 flex items-center justify-center shrink-0">
                    <span class="text-xs font-bold text-blue-700 dark:text-blue-400">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-zinc-800 dark:text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 truncate">Coordinator</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Sign out"
                            class="text-zinc-400 hover:text-red-500 dark:hover:text-red-400 transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>

    </div>
    {{-- End sidebar --}}

    {{-- Main --}}
    <div class="lg:pl-64 flex flex-col min-h-screen">

        {{-- Top bar (mobile only) --}}
        <div class="sticky top-0 z-30 flex items-center gap-4 px-4 py-3
                    bg-white dark:bg-zinc-800 border-b border-zinc-200 dark:border-zinc-700 lg:hidden">
            <button @click="sidebarOpen = true" class="text-zinc-500 dark:text-zinc-400">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <span class="text-sm font-semibold text-zinc-800 dark:text-white">@yield('title', 'Dashboard')</span>
        </div>

        {{-- Page --}}
        <main class="flex-1 p-6">
            @yield('content')
        </main>

    </div>

</div>

@livewireScripts
@fluxScripts

</body>
</html>
