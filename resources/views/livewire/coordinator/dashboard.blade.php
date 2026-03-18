<div class="space-y-6">

    {{-- Page header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-zinc-900 dark:text-white">
                Welcome, {{ explode(' ', auth()->user()->name)[0] }}
            </h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-0.5">
                @if($activeSem && $activeYear)
                    {{ $activeYear->name }} &mdash; {{ $activeSem->name }}
                @else
                    No active semester configured
                @endif
            </p>
        </div>
        <a href="{{ route('coordinator.sessions.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700
                  text-white text-sm font-medium rounded-lg transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            New Session
        </a>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 p-5">
            <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Total Sessions</p>
            <p class="text-3xl font-bold text-zinc-900 dark:text-white mt-1">{{ $totalSessions }}</p>
            <p class="text-xs text-zinc-400 dark:text-zinc-500 mt-1">This semester</p>
        </div>
        <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 p-5">
            <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Open Sessions</p>
            <p class="text-3xl font-bold text-amber-600 dark:text-amber-400 mt-1">{{ $openSessions }}</p>
            <p class="text-xs text-zinc-400 dark:text-zinc-500 mt-1">Awaiting completion</p>
        </div>
        <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 p-5">
            <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Closed Sessions</p>
            <p class="text-3xl font-bold text-teal-600 dark:text-teal-400 mt-1">{{ $closedSessions }}</p>
            <p class="text-xs text-zinc-400 dark:text-zinc-500 mt-1">Fully marked</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Pending sessions --}}
        <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700">
            <div class="flex items-center justify-between px-5 py-4 border-b border-zinc-200 dark:border-zinc-700">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                    <h2 class="text-sm font-semibold text-zinc-800 dark:text-white">Open Sessions</h2>
                </div>
                <a href="{{ route('coordinator.sessions.index') }}"
                   class="text-xs text-blue-600 dark:text-blue-400 hover:underline">View all</a>
            </div>

            @if($pendingSessions->isEmpty())
                <div class="px-5 py-10 text-center">
                    <p class="text-sm text-zinc-400 dark:text-zinc-500">No open sessions. Good job!</p>
                </div>
            @else
                <div class="divide-y divide-zinc-100 dark:divide-zinc-700">
                    @foreach($pendingSessions as $session)
                        <div class="flex items-center justify-between px-5 py-3.5 hover:bg-zinc-50 dark:hover:bg-zinc-700/40 transition-colors">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-zinc-800 dark:text-white truncate">
                                    {{ $session->courseUnit->name }}
                                </p>
                                <p class="text-xs text-zinc-400 dark:text-zinc-500 mt-0.5">
                                    {{ $session->date->format('d M Y') }}
                                    &middot; {{ ucfirst($session->session_slot) }}
                                    &middot; {{ ucfirst($session->mode) }}
                                </p>
                            </div>
                            <a href="{{ route('coordinator.sessions.mark', $session->id) }}"
                               class="ml-3 shrink-0 inline-flex items-center gap-1 px-3 py-1.5
                                      bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400
                                      text-xs font-medium rounded-lg border border-amber-200 dark:border-amber-800
                                      hover:bg-amber-100 dark:hover:bg-amber-900/50 transition-colors">
                                Continue
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Recent closed sessions --}}
        <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700">
            <div class="flex items-center justify-between px-5 py-4 border-b border-zinc-200 dark:border-zinc-700">
                <h2 class="text-sm font-semibold text-zinc-800 dark:text-white">Recently Closed</h2>
                <a href="{{ route('coordinator.sessions.index') }}"
                   class="text-xs text-blue-600 dark:text-blue-400 hover:underline">View all</a>
            </div>

            @if($recentSessions->isEmpty())
                <div class="px-5 py-10 text-center">
                    <p class="text-sm text-zinc-400 dark:text-zinc-500">No closed sessions yet.</p>
                </div>
            @else
                <div class="divide-y divide-zinc-100 dark:divide-zinc-700">
                    @foreach($recentSessions as $session)
                        <div class="flex items-center justify-between px-5 py-3.5">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-zinc-800 dark:text-white truncate">
                                    {{ $session->courseUnit->name }}
                                </p>
                                <p class="text-xs text-zinc-400 dark:text-zinc-500 mt-0.5">
                                    {{ $session->date->format('d M Y') }}
                                    &middot; {{ $session->lecturer->name }}
                                </p>
                            </div>
                            <span class="ml-3 shrink-0 inline-flex items-center gap-1 py-1 px-2
                                         bg-teal-50 dark:bg-teal-900/30 text-teal-700 dark:text-teal-400
                                         text-xs font-medium rounded-full border border-teal-200 dark:border-teal-800">
                                <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span>
                                Closed
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>

    {{-- My programmes --}}
    <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700">
        <div class="px-5 py-4 border-b border-zinc-200 dark:border-zinc-700">
            <h2 class="text-sm font-semibold text-zinc-800 dark:text-white">My Programmes</h2>
        </div>
        <div class="divide-y divide-zinc-100 dark:divide-zinc-700">
            @foreach($programmes as $prog)
                <div class="flex items-center justify-between px-5 py-4">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg
                                     bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400
                                     text-xs font-bold border border-blue-100 dark:border-blue-800">
                            {{ $prog->code }}
                        </span>
                        <div>
                            <p class="text-sm font-medium text-zinc-800 dark:text-white">{{ $prog->name }}</p>
                            <p class="text-xs text-zinc-400 dark:text-zinc-500">
                                {{ $prog->courseUnits->count() }} course units
                                &middot; {{ ucfirst($prog->level) }}
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('coordinator.sessions.create', ['programme' => $prog->id]) }}"
                       class="text-xs text-blue-600 dark:text-blue-400 hover:underline font-medium">
                        New session →
                    </a>
                </div>
            @endforeach
        </div>
    </div>

</div>
