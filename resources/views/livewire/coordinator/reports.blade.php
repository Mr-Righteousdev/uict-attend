<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-xl font-bold text-zinc-900 dark:text-white">Reports</h1>
        <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-0.5">Attendance analytics for your programme.</p>
    </div>

    {{-- Global filters --}}
    <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 p-4">
        <div class="flex flex-wrap gap-3 items-end">
            <div>
                <label class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1">Academic Year</label>
                <select wire:model.live="filterAcademicYear"
                        class="px-3 py-2 text-sm border border-zinc-300 dark:border-zinc-600 rounded-lg
                               bg-white dark:bg-zinc-900 text-zinc-900 dark:text-white focus:ring-2 focus:ring-blue-500">
                    <option value="">All Years</option>
                    @foreach($academicYears as $ay)
                        <option value="{{ $ay->id }}">{{ $ay->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1">Semester</label>
                <select wire:model.live="filterSemester"
                        {{ !$filterAcademicYear ? 'disabled' : '' }}
                        class="px-3 py-2 text-sm border border-zinc-300 dark:border-zinc-600 rounded-lg
                               bg-white dark:bg-zinc-900 text-zinc-900 dark:text-white focus:ring-2 focus:ring-blue-500 disabled:opacity-50">
                    <option value="">All Semesters</option>
                    @foreach($availableSemesters as $sem)
                        <option value="{{ $sem['id'] }}">{{ $sem['name'] }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1">Course Unit</label>
                <select wire:model.live="filterCourseUnit"
                        class="px-3 py-2 text-sm border border-zinc-300 dark:border-zinc-600 rounded-lg
                               bg-white dark:bg-zinc-900 text-zinc-900 dark:text-white focus:ring-2 focus:ring-blue-500">
                    <option value="">All Units</option>
                    @foreach($myUnits as $unit)
                        <option value="{{ $unit->id }}">{{ $unit->name }} ({{ $unit->code }})</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    {{-- Tabs --}}
    <div class="border-b border-zinc-200 dark:border-zinc-700">
        <nav class="-mb-px flex gap-6">
            @foreach(['overview' => 'Programme Overview', 'sessions' => 'Session History', 'students' => 'Student Attendance'] as $key => $label)
                <button wire:click="switchTab('{{ $key }}')"
                        @class([
                            'pb-3 text-sm font-medium border-b-2 transition-colors whitespace-nowrap',
                            'border-blue-600 text-blue-600 dark:text-blue-400 dark:border-blue-400' => $activeTab === $key,
                            'border-transparent text-zinc-500 dark:text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-300' => $activeTab !== $key,
                        ])>
                    {{ $label }}
                </button>
            @endforeach
        </nav>
    </div>

    {{-- TAB: PROGRAMME OVERVIEW --}}
    @if($activeTab === 'overview')
        @if($overviewData->isEmpty())
            <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 px-6 py-16 text-center">
                <p class="text-sm text-zinc-400 dark:text-zinc-500">No course units found for your programme.</p>
            </div>
        @else
            <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 overflow-hidden">
                <table class="min-w-full divide-y divide-zinc-100 dark:divide-zinc-700">
                    <thead class="bg-zinc-50 dark:bg-zinc-700/50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase">Course Unit</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase">Enrolled</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase">Sessions</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase">Open</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase">Avg Attendance</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase hidden lg:table-cell">Last Session</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-700">
                        @foreach($overviewData as $row)
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-700/30 transition-colors">
                                <td class="px-5 py-4">
                                    <p class="text-sm font-medium text-zinc-800 dark:text-white">{{ $row['name'] }}</p>
                                    <p class="text-xs text-zinc-400 mt-0.5">{{ $row['programme'] }} · {{ $row['code'] }}</p>
                                </td>
                                <td class="px-5 py-4 text-center text-sm text-zinc-700 dark:text-zinc-300">{{ $row['enrolled'] }}</td>
                                <td class="px-5 py-4 text-center text-sm text-zinc-700 dark:text-zinc-300">{{ $row['total_sessions'] }}</td>
                                <td class="px-5 py-4 text-center">
                                    @if($row['open_sessions'] > 0)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                            {{ $row['open_sessions'] }}
                                        </span>
                                    @else
                                        <span class="text-sm text-zinc-300 dark:text-zinc-600">—</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-center">
                                    @if($row['avg_attendance'] !== null)
                                        @php
                                            $c = $row['avg_attendance'] >= 75 ? 'text-teal-700 dark:text-teal-400'
                                                : ($row['avg_attendance'] >= 50 ? 'text-amber-600 dark:text-amber-400'
                                                : 'text-red-600 dark:text-red-400');
                                        @endphp
                                        <span class="text-sm font-bold {{ $c }}">{{ $row['avg_attendance'] }}%</span>
                                    @elseif($row['no_sessions_yet'])
                                        <span class="text-xs text-zinc-400 italic">No sessions yet</span>
                                    @else
                                        <span class="text-sm text-zinc-300 dark:text-zinc-600">—</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-sm text-zinc-500 dark:text-zinc-400 hidden lg:table-cell">
                                    {{ $row['last_session'] ?? '—' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    @endif

    {{-- TAB: SESSION HISTORY --}}
    @if($activeTab === 'sessions')
        <div class="flex justify-end">
            <button wire:click="exportExcel('sessions')"
                    class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium rounded-lg border border-zinc-200 dark:border-zinc-600 text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-700 transition-colors">
                <svg class="w-3.5 h-3.5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Excel
            </button>
        </div>
        @if(!$sessionHistory || $sessionHistory->isEmpty())
            <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 px-6 py-16 text-center">
                <p class="text-sm text-zinc-400 dark:text-zinc-500">No sessions found for the selected filters.</p>
            </div>
        @else
            <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 overflow-hidden">
                <table class="min-w-full divide-y divide-zinc-100 dark:divide-zinc-700">
                    <thead class="bg-zinc-50 dark:bg-zinc-700/50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase">Date</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase">Course Unit</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase hidden md:table-cell">Lecturer</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase">Present</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase">Absent</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase hidden sm:table-cell">Total</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase">Status</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase">Duration</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-700">
                        @foreach($sessionHistory as $session)
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-700/30 transition-colors">
                                <td class="px-5 py-4">
                                    <p class="text-sm font-medium text-zinc-800 dark:text-white">{{ $session->date->format('d M Y') }}</p>
                                    <p class="text-xs text-zinc-400 mt-0.5">
                                        {{ ucfirst($session->session_slot) }}
                                        @if($session->is_retroactive)
                                            <span class="text-amber-500 ml-1" title="Retroactive">⚑</span>
                                        @endif
                                    </p>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="text-sm text-zinc-700 dark:text-zinc-300">{{ $session->courseUnit->name }}</p>
                                    @if($session->topic)
                                        <p class="text-xs text-zinc-400 italic mt-0.5">{{ $session->topic }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-sm text-zinc-500 dark:text-zinc-400 hidden md:table-cell">
                                    {{ $session->lecturer->name }}
                                </td>
                                <td class="px-5 py-4 text-center text-sm font-semibold text-teal-700 dark:text-teal-400">
                                    {{ $session->present_count }}
                                </td>
                                <td class="px-5 py-4 text-center text-sm font-semibold text-red-600 dark:text-red-400">
                                    {{ $session->absent_count }}
                                </td>
                                <td class="px-5 py-4 text-center text-sm text-zinc-500 dark:text-zinc-400 hidden sm:table-cell">
                                    {{ $session->total_count }}
                                </td>
                                <td class="px-5 py-4 text-center">
                                    @if($session->status === 'open')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>Open
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-teal-100 text-teal-800 dark:bg-teal-900/30 dark:text-teal-400">
                                            <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span>Closed
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right text-sm text-zinc-500 dark:text-zinc-400">
                                    {{ $session->duration_hours > 0 ? number_format($session->duration_hours, 1) . 'h' : '—' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="px-5 py-4 border-t border-zinc-100 dark:border-zinc-700">
                    {{ $sessionHistory->links() }}
                </div>
            </div>
        @endif
    @endif

    {{-- TAB: STUDENT ATTENDANCE --}}
    @if($activeTab === 'students')

        @if(!$filterCourseUnit)
            <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 px-6 py-16 text-center">
                <svg class="w-10 h-10 text-zinc-300 dark:text-zinc-600 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
                </svg>
                <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Select a course unit above to view student attendance.</p>
            </div>
        @else
            {{-- Sub-filters --}}
            <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 p-4 space-y-4">
                <div class="flex flex-wrap gap-3 items-end">
                    <div class="flex-1 min-w-48">
                        <label class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1">Search Student</label>
                        <input wire:model.live.debounce.300ms="studentSearch" type="text" placeholder="Name or reg. number..."
                               class="block w-full px-3 py-2 text-sm border border-zinc-300 dark:border-zinc-600 rounded-lg
                                      bg-white dark:bg-zinc-900 text-zinc-900 dark:text-white focus:ring-2 focus:ring-blue-500" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1">From Date</label>
                        <input wire:model.live="dateFrom" type="date"
                               class="px-3 py-2 text-sm border border-zinc-300 dark:border-zinc-600 rounded-lg
                                      bg-white dark:bg-zinc-900 text-zinc-900 dark:text-white focus:ring-2 focus:ring-blue-500" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1">To Date</label>
                        <input wire:model.live="dateTo" type="date"
                               class="px-3 py-2 text-sm border border-zinc-300 dark:border-zinc-600 rounded-lg
                                      bg-white dark:bg-zinc-900 text-zinc-900 dark:text-white focus:ring-2 focus:ring-blue-500" />
                    </div>
                </div>
                {{-- Threshold --}}
                <div class="flex flex-wrap items-center gap-3 pt-1 border-t border-zinc-100 dark:border-zinc-700">
                    <span class="text-sm font-medium text-zinc-600 dark:text-zinc-400">Show students</span>
                    <select wire:model.live="thresholdDirection"
                            class="px-3 py-1.5 text-sm border border-zinc-300 dark:border-zinc-600 rounded-lg
                                   bg-white dark:bg-zinc-900 text-zinc-900 dark:text-white focus:ring-2 focus:ring-blue-500">
                        <option value="below">below</option>
                        <option value="above">at or above</option>
                    </select>
                    <input wire:model.live="thresholdPercent" type="number" min="0" max="100"
                           class="w-20 px-3 py-1.5 text-sm border border-zinc-300 dark:border-zinc-600 rounded-lg
                                  bg-white dark:bg-zinc-900 text-zinc-900 dark:text-white focus:ring-2 focus:ring-blue-500" />
                    <span class="text-sm text-zinc-500 dark:text-zinc-400">% attendance</span>
                    <span class="text-xs text-zinc-400 dark:text-zinc-500">
                        ({{ $selectedUnitSessionCount }} closed session{{ $selectedUnitSessionCount !== 1 ? 's' : '' }})
                    </span>
                </div>
                <div class="flex gap-2 ml-auto">
                    <button wire:click="exportExcel('students')"
                            class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium rounded-lg border border-zinc-200 dark:border-zinc-600 text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-700 transition-colors">
                        <svg class="w-3.5 h-3.5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Excel
                    </button>
                </div>
            </div>

            @if($studentAttendance->isEmpty())
                <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 px-6 py-16 text-center">
                    <p class="text-sm text-zinc-400 dark:text-zinc-500">
                        @if($selectedUnitSessionCount === 0)
                            No closed sessions yet. Close sessions to generate attendance data.
                        @else
                            No students match the current filters.
                        @endif
                    </p>
                </div>
            @else
                <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 overflow-hidden">
                    <div class="px-5 py-3 bg-zinc-50 dark:bg-zinc-700/50 border-b border-zinc-100 dark:border-zinc-700">
                        <span class="text-xs font-medium text-zinc-500 dark:text-zinc-400">
                            {{ $studentAttendance->count() }} student{{ $studentAttendance->count() !== 1 ? 's' : '' }} shown
                            &middot; threshold: {{ $thresholdDirection === 'below' ? 'below' : 'at/above' }} {{ $thresholdPercent }}%
                        </span>
                    </div>
                    <table class="min-w-full divide-y divide-zinc-100 dark:divide-zinc-700">
                        <thead class="bg-zinc-50 dark:bg-zinc-700/50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase">#</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase">Student</th>
                                <th class="px-5 py-3 text-center text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase">Present</th>
                                <th class="px-5 py-3 text-center text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase">Absent</th>
                                <th class="px-5 py-3 text-center text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase hidden sm:table-cell">Late</th>
                                <th class="px-5 py-3 text-center text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase hidden sm:table-cell">Excused</th>
                                <th class="px-5 py-3 text-center text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase">Sessions</th>
                                <th class="px-5 py-3 text-center text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase">Attendance %</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100 dark:divide-zinc-700">
                            @foreach($studentAttendance as $i => $row)
                                @php
                                    $pct = $row['percentage'];
                                    $pctColor = $pct >= 75 ? 'text-teal-700 dark:text-teal-400'
                                        : ($pct >= 50 ? 'text-amber-600 dark:text-amber-400'
                                        : 'text-red-600 dark:text-red-400');
                                    $barColor = $pct >= 75 ? 'bg-teal-500'
                                        : ($pct >= 50 ? 'bg-amber-500' : 'bg-red-500');
                                @endphp
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-700/30 transition-colors">
                                    <td class="px-5 py-3.5 text-sm text-zinc-400 tabular-nums">{{ $i + 1 }}</td>
                                    <td class="px-5 py-3.5">
                                        <p class="text-sm font-medium text-zinc-800 dark:text-white">{{ $row['name'] }}</p>
                                        <p class="text-xs font-mono text-zinc-400 dark:text-zinc-500">{{ $row['registration_number'] }}</p>
                                    </td>
                                    <td class="px-5 py-3.5 text-center text-sm font-semibold text-teal-700 dark:text-teal-400">{{ $row['present'] }}</td>
                                    <td class="px-5 py-3.5 text-center text-sm font-semibold text-red-600 dark:text-red-400">{{ $row['absent'] }}</td>
                                    <td class="px-5 py-3.5 text-center text-sm text-amber-600 dark:text-amber-400 hidden sm:table-cell">{{ $row['late'] }}</td>
                                    <td class="px-5 py-3.5 text-center text-sm text-blue-600 dark:text-blue-400 hidden sm:table-cell">{{ $row['excused'] }}</td>
                                    <td class="px-5 py-3.5 text-center text-sm text-zinc-500 dark:text-zinc-400">{{ $row['total_sessions'] }}</td>
                                    <td class="px-5 py-3.5">
                                        <div class="flex flex-col items-center gap-1">
                                            <span class="text-sm font-bold {{ $pctColor }}">{{ $pct }}%</span>
                                            <div class="w-full max-w-24 bg-zinc-100 dark:bg-zinc-700 rounded-full h-1.5">
                                                <div class="h-1.5 rounded-full {{ $barColor }} transition-all"
                                                     style="width: {{ min($pct, 100) }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        @endif
    @endif

</div>
