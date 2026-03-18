<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Dashboard</h2>
            <p class="text-sm text-gray-500 dark:text-neutral-400">
                @if($activeYear && $activeSem)
                    {{ $activeYear->name }} &mdash; {{ $activeSem->name }}
                @else
                    <span class="text-amber-600 dark:text-amber-400">No active semester set. Go to
                        <a href="{{ route('admin.settings.school') }}" class="underline">Settings</a> to configure one.
                    </span>
                @endif
            </p>
        </div>
        <a href="{{ route('admin.users.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg
                  border border-gray-200 dark:border-neutral-700 text-gray-700 dark:text-neutral-300
                  hover:bg-gray-50 dark:hover:bg-neutral-700 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
            Manage Users
        </a>
    </div>

    {{-- ── System-wide stats ── --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @php
            $systemStats = [
                ['label' => 'Active Students',    'value' => $totalStudents,     'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'color' => 'blue'],
                ['label' => 'Active Lecturers',   'value' => $totalLecturers,    'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z', 'color' => 'indigo'],
                ['label' => 'Programmes',          'value' => $totalProgrammes,   'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'color' => 'purple'],
                ['label' => 'Coordinators',        'value' => $totalCoordinators, 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'color' => 'teal'],
            ];
            $iconBg = ['blue' => 'bg-blue-50 dark:bg-blue-900/30', 'indigo' => 'bg-indigo-50 dark:bg-indigo-900/30', 'purple' => 'bg-purple-50 dark:bg-purple-900/30', 'teal' => 'bg-teal-50 dark:bg-teal-900/30'];
            $iconColor = ['blue' => 'text-blue-600 dark:text-blue-400', 'indigo' => 'text-indigo-600 dark:text-indigo-400', 'purple' => 'text-purple-600 dark:text-purple-400', 'teal' => 'text-teal-600 dark:text-teal-400'];
            $valueColor = ['blue' => 'text-blue-700 dark:text-blue-400', 'indigo' => 'text-indigo-700 dark:text-indigo-400', 'purple' => 'text-purple-700 dark:text-purple-400', 'teal' => 'text-teal-700 dark:text-teal-400'];
        @endphp

        @foreach($systemStats as $stat)
            <div class="bg-white border border-gray-200 rounded-xl p-5 dark:bg-neutral-800 dark:border-neutral-700">
                <div class="flex items-center justify-between mb-3">
                    <p class="text-xs font-medium text-gray-500 dark:text-neutral-400 uppercase tracking-wide">{{ $stat['label'] }}</p>
                    <div class="w-8 h-8 rounded-lg {{ $iconBg[$stat['color']] }} flex items-center justify-center">
                        <svg class="w-4 h-4 {{ $iconColor[$stat['color']] }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $stat['icon'] }}"/>
                        </svg>
                    </div>
                </div>
                <p class="text-3xl font-bold {{ $valueColor[$stat['color']] }}">{{ number_format($stat['value']) }}</p>
            </div>
        @endforeach
    </div>

    {{-- ── Semester stats ── --}}
    @if($semesterStats)
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            @php
                $semCards = [
                    ['label' => 'Total Sessions',  'value' => $semesterStats['totalSessions'],   'sub' => 'This semester',         'color' => 'gray'],
                    ['label' => 'Open Sessions',   'value' => $semesterStats['openSessions'],    'sub' => 'Awaiting completion',   'color' => 'amber'],
                    ['label' => 'Closed Sessions', 'value' => $semesterStats['closedSessions'],  'sub' => 'Fully marked',          'color' => 'teal'],
                    ['label' => 'Enrollments',     'value' => number_format($semesterStats['totalEnrollments']), 'sub' => 'Student-unit links', 'color' => 'blue'],
                    ['label' => 'Avg Attendance',  'value' => $semesterStats['overallAttendance'] !== null ? $semesterStats['overallAttendance'] . '%' : '—', 'sub' => 'Across closed sessions', 'color' => $semesterStats['overallAttendance'] !== null ? ($semesterStats['overallAttendance'] >= 75 ? 'teal' : ($semesterStats['overallAttendance'] >= 50 ? 'amber' : 'red')) : 'gray'],
                ];
                $semValueColor = ['gray' => 'text-gray-800 dark:text-white', 'amber' => 'text-amber-600 dark:text-amber-400', 'teal' => 'text-teal-700 dark:text-teal-400', 'blue' => 'text-blue-700 dark:text-blue-400', 'red' => 'text-red-600 dark:text-red-400'];
            @endphp

            @foreach($semCards as $card)
                <div class="bg-white border border-gray-200 rounded-xl p-4 dark:bg-neutral-800 dark:border-neutral-700">
                    <p class="text-xs font-medium text-gray-500 dark:text-neutral-400 mb-1">{{ $card['label'] }}</p>
                    <p class="text-2xl font-bold {{ $semValueColor[$card['color']] }}">{{ $card['value'] }}</p>
                    <p class="text-xs text-gray-400 dark:text-neutral-500 mt-1">{{ $card['sub'] }}</p>
                </div>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ── Programmes overview ── --}}
        <div class="lg:col-span-2 bg-white border border-gray-200 rounded-xl dark:bg-neutral-800 dark:border-neutral-700">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 dark:border-neutral-700">
                <h3 class="text-sm font-semibold text-gray-800 dark:text-white">Programmes This Semester</h3>
                <a href="{{ route('admin.reports') }}"
                   class="text-xs text-blue-600 dark:text-blue-400 hover:underline">Full reports →</a>
            </div>

            @if($programmesOverview->isEmpty())
                <div class="px-5 py-10 text-center">
                    <p class="text-sm text-gray-400 dark:text-neutral-500">No programme data yet.</p>
                </div>
            @else
                <div class="divide-y divide-gray-100 dark:divide-neutral-700">
                    @foreach($programmesOverview as $prog)
                        <div class="flex items-center gap-4 px-5 py-3.5 hover:bg-gray-50 dark:hover:bg-neutral-700/40 transition-colors">
                            <span class="inline-flex items-center justify-center w-10 h-8 rounded
                                         bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400
                                         text-xs font-bold border border-blue-100 dark:border-blue-800 shrink-0">
                                {{ $prog['code'] }}
                            </span>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-800 dark:text-white truncate">{{ $prog['name'] }}</p>
                                <p class="text-xs text-gray-400 dark:text-neutral-500">{{ $prog['enrolled'] }} enrolled &middot; {{ $prog['department'] }}</p>
                            </div>
                            <div class="flex items-center gap-3 shrink-0 text-right">
                                <div>
                                    <p class="text-sm font-semibold text-gray-700 dark:text-neutral-300">{{ $prog['total'] }}</p>
                                    <p class="text-xs text-gray-400 dark:text-neutral-500">sessions</p>
                                </div>
                                @if($prog['open'] > 0)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold
                                                 bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                        {{ $prog['open'] }} open
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold
                                                 bg-teal-100 text-teal-800 dark:bg-teal-900/30 dark:text-teal-400">
                                        <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span>
                                        All closed
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- ── Right column ── --}}
        <div class="space-y-5">

            {{-- Open sessions needing attention --}}
            <div class="bg-white border border-gray-200 rounded-xl dark:bg-neutral-800 dark:border-neutral-700">
                <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-100 dark:border-neutral-700">
                    @if($openSessions->count() > 0)
                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                    @endif
                    <h3 class="text-sm font-semibold text-gray-800 dark:text-white">
                        Open Sessions
                        @if($openSessions->count() > 0)
                            <span class="ml-1 text-xs font-normal text-amber-600 dark:text-amber-400">({{ $openSessions->count() }})</span>
                        @endif
                    </h3>
                </div>

                @if($openSessions->isEmpty())
                    <div class="px-5 py-8 text-center">
                        <p class="text-sm text-gray-400 dark:text-neutral-500">No open sessions.</p>
                    </div>
                @else
                    <div class="divide-y divide-gray-100 dark:divide-neutral-700 max-h-64 overflow-y-auto">
                        @foreach($openSessions as $session)
                            <div class="flex items-start justify-between px-5 py-3 hover:bg-gray-50 dark:hover:bg-neutral-700/40 transition-colors">
                                <div class="min-w-0">
                                    <p class="text-xs font-medium text-gray-800 dark:text-white truncate">
                                        {{ $session->courseUnit->name }}
                                    </p>
                                    <p class="text-xs text-gray-400 dark:text-neutral-500 mt-0.5">
                                        {{ $session->date->format('d M') }} &middot; {{ $session->coordinator->name }}
                                    </p>
                                </div>
                                <span class="ml-2 shrink-0 text-xs text-amber-600 dark:text-amber-400 font-medium">
                                    {{ $session->courseUnit->programme->code }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Inactive coordinators --}}
            @if($inactiveCoordinators->isNotEmpty())
                <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-xl">
                    <div class="px-5 py-4 border-b border-amber-200 dark:border-amber-800">
                        <h3 class="text-sm font-semibold text-amber-800 dark:text-amber-300">No Sessions Yet</h3>
                        <p class="text-xs text-amber-600 dark:text-amber-400 mt-0.5">
                            Coordinators with no sessions this semester.
                        </p>
                    </div>
                    <div class="divide-y divide-amber-100 dark:divide-amber-800/50">
                        @foreach($inactiveCoordinators as $coord)
                            <div class="px-5 py-3">
                                <p class="text-xs font-medium text-amber-800 dark:text-amber-300">{{ $coord->name }}</p>
                                <p class="text-xs text-amber-600 dark:text-amber-400 mt-0.5">
                                    {{ $coord->programmes->pluck('code')->implode(', ') ?: 'No programmes assigned' }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>

    {{-- ── Recent activity ── --}}
    @if($recentSessions->isNotEmpty())
        <div class="bg-white border border-gray-200 rounded-xl dark:bg-neutral-800 dark:border-neutral-700">
            <div class="px-5 py-4 border-b border-gray-100 dark:border-neutral-700">
                <h3 class="text-sm font-semibold text-gray-800 dark:text-white">Recently Closed Sessions</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100 dark:divide-neutral-700">
                    <thead class="bg-gray-50 dark:bg-neutral-700/50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 dark:text-neutral-400 uppercase">Date</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 dark:text-neutral-400 uppercase">Course Unit</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 dark:text-neutral-400 uppercase hidden md:table-cell">Coordinator</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 dark:text-neutral-400 uppercase hidden sm:table-cell">Lecturer</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 dark:text-neutral-400 uppercase hidden lg:table-cell">Mode</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 dark:text-neutral-400 uppercase hidden lg:table-cell">Closed</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-neutral-700">
                        @foreach($recentSessions as $session)
                            <tr class="hover:bg-gray-50 dark:hover:bg-neutral-700/40 transition-colors">
                                <td class="px-5 py-3.5">
                                    <p class="text-sm text-gray-700 dark:text-neutral-300">{{ $session->date->format('d M Y') }}</p>
                                    <p class="text-xs text-gray-400 dark:text-neutral-500">{{ ucfirst($session->session_slot) }}</p>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="text-sm font-medium text-gray-800 dark:text-white">{{ $session->courseUnit->name }}</p>
                                </td>
                                <td class="px-5 py-3.5 text-sm text-gray-500 dark:text-neutral-400 hidden md:table-cell">
                                    {{ $session->coordinator->name }}
                                </td>
                                <td class="px-5 py-3.5 text-sm text-gray-500 dark:text-neutral-400 hidden sm:table-cell">
                                    {{ $session->lecturer->name }}
                                </td>
                                <td class="px-5 py-3.5 text-center hidden lg:table-cell">
                                    <span @class([
                                        'inline-flex items-center px-2 py-0.5 rounded text-xs font-medium',
                                        'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-400' => $session->mode === 'online',
                                        'bg-gray-100 text-gray-600 dark:bg-neutral-700 dark:text-neutral-400' => $session->mode === 'physical',
                                    ])>
                                        {{ ucfirst($session->mode) }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-gray-400 dark:text-neutral-500 hidden lg:table-cell">
                                    {{ $session->closed_at?->diffForHumans() ?? '—' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

</div>
