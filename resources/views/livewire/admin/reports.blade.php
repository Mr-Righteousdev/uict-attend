<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Reports</h2>
            <p class="text-sm text-gray-500 dark:text-neutral-400">System-wide attendance analytics and audit tools.</p>
        </div>
    </div>

    {{-- Global filters --}}
    <div class="bg-white border border-gray-200 rounded-xl p-4 dark:bg-neutral-800 dark:border-neutral-700">
        <div class="flex flex-wrap gap-3 items-end">
            <div>
                <label class="block text-xs font-medium text-gray-500 dark:text-neutral-400 mb-1">Academic Year</label>
                <select wire:model.live="filterAcademicYear"
                        class="px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white dark:bg-neutral-900
                               dark:border-neutral-700 dark:text-white focus:ring-2 focus:ring-blue-500">
                    <option value="">All Years</option>
                    @foreach($academicYears as $ay)
                        <option value="{{ $ay->id }}">{{ $ay->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 dark:text-neutral-400 mb-1">Semester</label>
                <select wire:model.live="filterSemester"
                        {{ !$filterAcademicYear ? 'disabled' : '' }}
                        class="px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white dark:bg-neutral-900
                               dark:border-neutral-700 dark:text-white focus:ring-2 focus:ring-blue-500 disabled:opacity-50">
                    <option value="">All Semesters</option>
                    @foreach($availableSemesters as $sem)
                        <option value="{{ $sem['id'] }}">{{ $sem['name'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    {{-- Tabs --}}
    <div class="border-b border-gray-200 dark:border-neutral-700">
        <nav class="-mb-px flex gap-1 overflow-x-auto">
            @php
                $tabs = [
                    'lecturer'  => 'Lecturer Summary',
                    'cross'     => 'Cross-Programme',
                    'student'   => 'Student Lookup',
                    'threshold' => 'Threshold Report',
                    'audit'     => 'Audit Log',
                ];
            @endphp
            @foreach($tabs as $key => $label)
                <button wire:click="switchTab('{{ $key }}')"
                        @class([
                            'px-4 pb-3 text-sm font-medium border-b-2 transition-colors whitespace-nowrap',
                            'border-blue-600 text-blue-600 dark:text-blue-400 dark:border-blue-400' => $activeTab === $key,
                            'border-transparent text-gray-500 dark:text-neutral-400 hover:text-gray-700 dark:hover:text-neutral-300' => $activeTab !== $key,
                        ])>
                    {{ $label }}
                </button>
            @endforeach
        </nav>
    </div>

    {{-- ══════════════════════════════════════════ --}}
    {{-- TAB 1: LECTURER TEACHING SUMMARY          --}}
    {{-- ══════════════════════════════════════════ --}}
    @if($activeTab === 'lecturer')
        <div class="flex flex-wrap gap-3 items-end">
            <div>
                <label class="block text-xs font-medium text-gray-500 dark:text-neutral-400 mb-1">Department</label>
                <select wire:model.live="filterDepartment"
                        class="px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white dark:bg-neutral-900 dark:border-neutral-700 dark:text-white focus:ring-2 focus:ring-blue-500">
                    <option value="">All Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 dark:text-neutral-400 mb-1">From Date</label>
                <input wire:model.live="lecturerDateFrom" type="date"
                       class="px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white dark:bg-neutral-900 dark:border-neutral-700 dark:text-white focus:ring-2 focus:ring-blue-500" />
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 dark:text-neutral-400 mb-1">To Date</label>
                <input wire:model.live="lecturerDateTo" type="date"
                       class="px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white dark:bg-neutral-900 dark:border-neutral-700 dark:text-white focus:ring-2 focus:ring-blue-500" />
            </div>
            <div class="flex gap-2 ml-auto">
                <button wire:click="exportExcel('lecturer')"
                        class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium rounded-lg border border-gray-200 dark:border-neutral-700 text-gray-700 dark:text-neutral-300 hover:bg-gray-50 dark:hover:bg-neutral-700 transition-colors">
                    <svg class="w-3.5 h-3.5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Excel
                </button>
                <button wire:click="exportPdf('lecturer')"
                        class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium rounded-lg border border-gray-200 dark:border-neutral-700 text-gray-700 dark:text-neutral-300 hover:bg-gray-50 dark:hover:bg-neutral-700 transition-colors">
                    <svg class="w-3.5 h-3.5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    PDF
                </button>
            </div>
        </div>

        @if($lecturerSummary->isEmpty())
            <x-admin.empty-state message="No session data found for the selected filters." />
        @else
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden dark:bg-neutral-800 dark:border-neutral-700">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
                    <thead class="bg-gray-50 dark:bg-neutral-700">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400">Lecturer</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400 hidden md:table-cell">Department</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400">Sessions</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400">Closed</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400">Hours</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400 hidden sm:table-cell">Units</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400 hidden lg:table-cell">Programmes</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                        @foreach($lecturerSummary as $row)
                            <tr class="hover:bg-gray-50 dark:hover:bg-neutral-700/50 transition-colors">
                                <td class="px-5 py-4">
                                    <p class="text-sm font-medium text-gray-800 dark:text-white">{{ $row['lecturer_name'] }}</p>
                                    <p class="text-xs font-mono text-gray-400 dark:text-neutral-500 mt-0.5">{{ $row['staff_number'] }}</p>
                                </td>
                                <td class="px-5 py-4 text-sm text-gray-500 dark:text-neutral-400 hidden md:table-cell">{{ $row['department'] }}</td>
                                <td class="px-5 py-4 text-center text-sm font-semibold text-gray-700 dark:text-neutral-300">{{ $row['total_sessions'] }}</td>
                                <td class="px-5 py-4 text-center text-sm text-teal-700 dark:text-teal-400">{{ $row['closed_sessions'] }}</td>
                                <td class="px-5 py-4 text-center">
                                    <span class="text-sm font-bold text-blue-700 dark:text-blue-400">{{ $row['total_hours'] }}h</span>
                                </td>
                                <td class="px-5 py-4 text-center text-sm text-gray-500 dark:text-neutral-400 hidden sm:table-cell">{{ $row['units_taught'] }}</td>
                                <td class="px-5 py-4 text-sm text-gray-400 dark:text-neutral-500 hidden lg:table-cell">{{ $row['programmes'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    @endif

    {{-- ══════════════════════════════════════════ --}}
    {{-- TAB 2: CROSS-PROGRAMME ATTENDANCE         --}}
    {{-- ══════════════════════════════════════════ --}}
    @if($activeTab === 'cross')
        <div class="flex justify-end gap-2 mb-2">
            <button wire:click="exportExcel('cross')"
                    class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium rounded-lg border border-gray-200 dark:border-neutral-700 text-gray-700 dark:text-neutral-300 hover:bg-gray-50 dark:hover:bg-neutral-700">
                <svg class="w-3.5 h-3.5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Excel
            </button>
            <button wire:click="exportPdf('cross')"
                    class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium rounded-lg border border-gray-200 dark:border-neutral-700 text-gray-700 dark:text-neutral-300 hover:bg-gray-50 dark:hover:bg-neutral-700">
                <svg class="w-3.5 h-3.5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                PDF
            </button>
        </div>

        @if($crossProgramme->isEmpty())
            <x-admin.empty-state message="No programme data found." />
        @else
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden dark:bg-neutral-800 dark:border-neutral-700">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
                    <thead class="bg-gray-50 dark:bg-neutral-700">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400">Programme</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400 hidden md:table-cell">Department</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400">Enrolled</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400">Sessions</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400">Closed</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400">Avg Attendance</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                        @foreach($crossProgramme as $row)
                            @php
                                $pct = $row['avg_attendance'];
                                $pctColor = is_null($pct) ? 'text-gray-400' :
                                    ($pct >= 75 ? 'text-teal-700 dark:text-teal-400' :
                                    ($pct >= 50 ? 'text-amber-600 dark:text-amber-400' :
                                    'text-red-600 dark:text-red-400'));
                            @endphp
                            <tr class="hover:bg-gray-50 dark:hover:bg-neutral-700/50 transition-colors">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-bold text-blue-700 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/30 px-1.5 py-0.5 rounded border border-blue-100 dark:border-blue-800">{{ $row['programme_code'] }}</span>
                                        <div>
                                            <p class="text-sm font-medium text-gray-800 dark:text-white">{{ $row['programme_name'] }}</p>
                                            <p class="text-xs text-gray-400 dark:text-neutral-500 mt-0.5">{{ ucfirst($row['level']) }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-sm text-gray-500 dark:text-neutral-400 hidden md:table-cell">{{ $row['department'] }}</td>
                                <td class="px-5 py-4 text-center text-sm text-gray-700 dark:text-neutral-300">{{ $row['enrolled'] }}</td>
                                <td class="px-5 py-4 text-center text-sm text-gray-700 dark:text-neutral-300">{{ $row['total_sessions'] }}</td>
                                <td class="px-5 py-4 text-center text-sm text-teal-700 dark:text-teal-400">{{ $row['closed_sessions'] }}</td>
                                <td class="px-5 py-4 text-center">
                                    @if(!is_null($pct))
                                        <div class="flex flex-col items-center gap-1">
                                            <span class="text-sm font-bold {{ $pctColor }}">{{ $pct }}%</span>
                                            <div class="w-20 bg-gray-100 dark:bg-neutral-700 rounded-full h-1.5">
                                                <div class="h-1.5 rounded-full {{ $pct >= 75 ? 'bg-teal-500' : ($pct >= 50 ? 'bg-amber-500' : 'bg-red-500') }}"
                                                     style="width: {{ min($pct, 100) }}%"></div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-xs text-gray-400 italic">No data</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    @endif

    {{-- ══════════════════════════════════════════ --}}
    {{-- TAB 3: STUDENT LOOKUP                     --}}
    {{-- ══════════════════════════════════════════ --}}
    @if($activeTab === 'student')
        {{-- Student search --}}
        @if(!$studentId)
            <div class="bg-white border border-gray-200 rounded-xl p-5 dark:bg-neutral-800 dark:border-neutral-700">
                <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-2">
                    Search Student
                </label>
                <div class="relative">
                    <input wire:model.live.debounce.300ms="studentSearch"
                           type="text" placeholder="Name or registration number..."
                           class="block w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg bg-white dark:bg-neutral-900 dark:border-neutral-700 dark:text-white focus:ring-2 focus:ring-blue-500" />

                    @if(!empty($studentResults))
                        <div class="absolute top-full left-0 right-0 mt-1 bg-white dark:bg-neutral-800 border border-gray-200 dark:border-neutral-700 rounded-lg shadow-lg z-10 overflow-hidden divide-y divide-gray-100 dark:divide-neutral-700">
                            @foreach($studentResults as $result)
                                <button wire:click="selectStudent({{ $result['id'] }})"
                                        class="w-full flex items-center justify-between px-4 py-3 hover:bg-gray-50 dark:hover:bg-neutral-700 transition-colors text-left">
                                    <div>
                                        <p class="text-sm font-medium text-gray-800 dark:text-white">{{ $result['name'] }}</p>
                                        <p class="text-xs text-gray-400 dark:text-neutral-500">{{ $result['registration_number'] }}</p>
                                    </div>
                                    <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
                <p class="text-xs text-gray-400 dark:text-neutral-500 mt-2">Type at least 2 characters to search.</p>
            </div>
        @else
            {{-- Student selected --}}
            <div class="flex items-center justify-between p-4 bg-blue-50 dark:bg-blue-900/20 rounded-xl border border-blue-200 dark:border-blue-800">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-blue-100 dark:bg-blue-900/50 flex items-center justify-center">
                        <span class="text-sm font-bold text-blue-700 dark:text-blue-400">
                            {{ strtoupper(substr($selectedStudent->name, 0, 2)) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-blue-800 dark:text-blue-300">{{ $selectedStudent->name }}</p>
                        <p class="text-xs text-blue-600 dark:text-blue-400">
                            {{ $selectedStudent->registration_number }} &middot; {{ $selectedStudent->programme->name }}
                        </p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button wire:click="exportExcel('student')"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium rounded-lg border border-blue-200 dark:border-blue-700 text-blue-700 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900/30">
                        Excel
                    </button>
                    <button wire:click="clearStudent"
                            class="text-blue-500 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            @if($studentSystemWide->isEmpty())
                <x-admin.empty-state message="No enrollment records found for this student with the selected filters." />
            @else
                <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden dark:bg-neutral-800 dark:border-neutral-700">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
                        <thead class="bg-gray-50 dark:bg-neutral-700">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400">Course Unit</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400 hidden md:table-cell">Period</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400 hidden sm:table-cell">Type</th>
                                <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400">Present</th>
                                <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400">Absent</th>
                                <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400">Sessions</th>
                                <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400">%</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                            @foreach($studentSystemWide as $row)
                                @php
                                    $pct = $row['percentage'];
                                    $pctColor = $pct >= 75 ? 'text-teal-700 dark:text-teal-400'
                                        : ($pct >= 50 ? 'text-amber-600 dark:text-amber-400'
                                        : 'text-red-600 dark:text-red-400');
                                @endphp
                                <tr class="hover:bg-gray-50 dark:hover:bg-neutral-700/50">
                                    <td class="px-5 py-4">
                                        <p class="text-sm font-medium text-gray-800 dark:text-white">{{ $row['unit_name'] }}</p>
                                        <p class="text-xs text-gray-400 dark:text-neutral-500 mt-0.5">{{ $row['programme'] }} · {{ $row['unit_code'] }}</p>
                                    </td>
                                    <td class="px-5 py-4 text-sm text-gray-500 dark:text-neutral-400 hidden md:table-cell">
                                        {{ $row['academic_year'] }}<br>
                                        <span class="text-xs">{{ $row['semester'] }}</span>
                                    </td>
                                    <td class="px-5 py-4 hidden sm:table-cell">
                                        @php
                                            $typeColors = [
                                                'regular'       => 'bg-teal-100 text-teal-700 dark:bg-teal-900/30 dark:text-teal-400',
                                                'retake'        => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
                                                'deferral'      => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
                                                'cross_cutting' => 'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-400',
                                            ];
                                        @endphp
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $typeColors[$row['type']] ?? '' }}">
                                            {{ ucfirst(str_replace('_', '-', $row['type'])) }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-center text-sm font-semibold text-teal-700 dark:text-teal-400">{{ $row['present'] }}</td>
                                    <td class="px-5 py-4 text-center text-sm font-semibold text-red-600 dark:text-red-400">{{ $row['absent'] }}</td>
                                    <td class="px-5 py-4 text-center text-sm text-gray-500 dark:text-neutral-400">{{ $row['total_sessions'] }}</td>
                                    <td class="px-5 py-4 text-center text-sm font-bold {{ $pctColor }}">{{ $pct }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        @endif
    @endif

    {{-- ══════════════════════════════════════════ --}}
    {{-- TAB 4: THRESHOLD REPORT                   --}}
    {{-- ══════════════════════════════════════════ --}}
    @if($activeTab === 'threshold')
        <div class="bg-white border border-gray-200 rounded-xl p-4 dark:bg-neutral-800 dark:border-neutral-700 space-y-4">
            <div class="flex flex-wrap gap-3 items-end">
                <div>
                    <label class="block text-xs font-medium text-gray-500 dark:text-neutral-400 mb-1">Programme</label>
                    <select wire:model.live="thresholdProgramme"
                            class="px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white dark:bg-neutral-900 dark:border-neutral-700 dark:text-white focus:ring-2 focus:ring-blue-500">
                        <option value="">All Programmes</option>
                        @foreach($programmes as $prog)
                            <option value="{{ $prog->id }}">{{ $prog->name }} ({{ $prog->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 dark:text-neutral-400 mb-1">Course Unit</label>
                    <select wire:model.live="thresholdCourseUnit"
                            {{ !$filterAcademicYear || !$filterSemester ? 'disabled' : '' }}
                            class="px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white dark:bg-neutral-900 dark:border-neutral-700 dark:text-white focus:ring-2 focus:ring-blue-500 disabled:opacity-50">
                        <option value="">All Units</option>
                        @foreach($programmes->flatMap->courseUnits->sortBy('name') as $unit)
                            <option value="{{ $unit->id }}">{{ $unit->name }} ({{ $unit->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 dark:text-neutral-400 mb-1">From Date</label>
                    <input wire:model.live="thresholdDateFrom" type="date"
                           class="px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white dark:bg-neutral-900 dark:border-neutral-700 dark:text-white focus:ring-2 focus:ring-blue-500" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 dark:text-neutral-400 mb-1">To Date</label>
                    <input wire:model.live="thresholdDateTo" type="date"
                           class="px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white dark:bg-neutral-900 dark:border-neutral-700 dark:text-white focus:ring-2 focus:ring-blue-500" />
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-3 pt-1 border-t border-gray-100 dark:border-neutral-700">
                <span class="text-sm font-medium text-gray-600 dark:text-neutral-400">Show students</span>
                <select wire:model.live="thresholdDirection"
                        class="px-3 py-1.5 text-sm border border-gray-200 rounded-lg bg-white dark:bg-neutral-900 dark:border-neutral-700 dark:text-white focus:ring-2 focus:ring-blue-500">
                    <option value="below">below</option>
                    <option value="above">at or above</option>
                </select>
                <input wire:model.live="thresholdPercent" type="number" min="0" max="100"
                       class="w-20 px-3 py-1.5 text-sm border border-gray-200 rounded-lg bg-white dark:bg-neutral-900 dark:border-neutral-700 dark:text-white focus:ring-2 focus:ring-blue-500" />
                <span class="text-sm text-gray-500 dark:text-neutral-400">% attendance</span>
                <div class="flex gap-2 ml-auto">
                    <button wire:click="exportExcel('threshold')"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium rounded-lg border border-gray-200 dark:border-neutral-700 text-gray-700 dark:text-neutral-300 hover:bg-gray-50 dark:hover:bg-neutral-700">
                        <svg class="w-3.5 h-3.5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Excel
                    </button>
                    <button wire:click="exportPdf('threshold')"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium rounded-lg border border-gray-200 dark:border-neutral-700 text-gray-700 dark:text-neutral-300 hover:bg-gray-50 dark:hover:bg-neutral-700">
                        <svg class="w-3.5 h-3.5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                        PDF
                    </button>
                </div>
            </div>
        </div>

        @if(!$filterAcademicYear || !$filterSemester)
            <div class="bg-white border border-gray-200 rounded-xl px-6 py-16 text-center dark:bg-neutral-800 dark:border-neutral-700">
                <p class="text-sm text-gray-400 dark:text-neutral-500">Select an academic year and semester above to run this report.</p>
            </div>
        @elseif($thresholdData->isEmpty())
            <x-admin.empty-state message="No students match the selected threshold and filters." />
        @else
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden dark:bg-neutral-800 dark:border-neutral-700">
                <div class="px-5 py-3 bg-gray-50 dark:bg-neutral-700/50 border-b border-gray-100 dark:border-neutral-700">
                    <span class="text-xs font-medium text-gray-500 dark:text-neutral-400">
                        {{ $thresholdData->count() }} record{{ $thresholdData->count() !== 1 ? 's' : '' }}
                        &middot; {{ $thresholdDirection === 'below' ? 'below' : 'at/above' }} {{ $thresholdPercent }}%
                    </span>
                </div>
                <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
                    <thead class="bg-gray-50 dark:bg-neutral-700">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400">#</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400">Student</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400 hidden sm:table-cell">Programme</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400">Course Unit</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400">Present</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400">Sessions</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400">%</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                        @foreach($thresholdData as $i => $row)
                            @php
                                $pct = $row['percentage'];
                                $pctColor = $pct >= 75 ? 'text-teal-700 dark:text-teal-400'
                                    : ($pct >= 50 ? 'text-amber-600 dark:text-amber-400'
                                    : 'text-red-600 dark:text-red-400');
                                $barColor = $pct >= 75 ? 'bg-teal-500' : ($pct >= 50 ? 'bg-amber-500' : 'bg-red-500');
                            @endphp
                            <tr class="hover:bg-gray-50 dark:hover:bg-neutral-700/50 transition-colors">
                                <td class="px-5 py-3.5 text-sm text-gray-400 tabular-nums">{{ $i + 1 }}</td>
                                <td class="px-5 py-3.5">
                                    <p class="text-sm font-medium text-gray-800 dark:text-white">{{ $row['student_name'] }}</p>
                                    <p class="text-xs font-mono text-gray-400 dark:text-neutral-500">{{ $row['registration_number'] }}</p>
                                </td>
                                <td class="px-5 py-3.5 text-sm text-gray-500 dark:text-neutral-400 hidden sm:table-cell">{{ $row['programme'] }}</td>
                                <td class="px-5 py-3.5">
                                    <p class="text-sm text-gray-700 dark:text-neutral-300">{{ $row['unit_name'] }}</p>
                                    <p class="text-xs text-gray-400 dark:text-neutral-500">{{ $row['unit_code'] }}</p>
                                </td>
                                <td class="px-5 py-3.5 text-center text-sm font-semibold text-teal-700 dark:text-teal-400">{{ $row['present'] }}</td>
                                <td class="px-5 py-3.5 text-center text-sm text-gray-500 dark:text-neutral-400">{{ $row['total_sessions'] }}</td>
                                <td class="px-5 py-3.5">
                                    <div class="flex flex-col items-center gap-1">
                                        <span class="text-sm font-bold {{ $pctColor }}">{{ $pct }}%</span>
                                        <div class="w-16 bg-gray-100 dark:bg-neutral-700 rounded-full h-1.5">
                                            <div class="h-1.5 rounded-full {{ $barColor }}" style="width: {{ min($pct, 100) }}%"></div>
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

    {{-- ══════════════════════════════════════════ --}}
    {{-- TAB 5: AUDIT LOG                          --}}
    {{-- ══════════════════════════════════════════ --}}
    @if($activeTab === 'audit')
        <div class="flex flex-wrap gap-3 items-end mb-4">
            <div>
                <label class="block text-xs font-medium text-gray-500 dark:text-neutral-400 mb-1">Coordinator</label>
                <select wire:model.live="auditCoordinator"
                        class="px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white dark:bg-neutral-900 dark:border-neutral-700 dark:text-white focus:ring-2 focus:ring-blue-500">
                    <option value="">All Coordinators</option>
                    @foreach($coordinators as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 dark:text-neutral-400 mb-1">Mode</label>
                <select wire:model.live="auditMode"
                        class="px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white dark:bg-neutral-900 dark:border-neutral-700 dark:text-white focus:ring-2 focus:ring-blue-500">
                    <option value="">All Modes</option>
                    <option value="physical">Physical</option>
                    <option value="online">Online</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 dark:text-neutral-400 mb-1">From Date</label>
                <input wire:model.live="auditDateFrom" type="date"
                       class="px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white dark:bg-neutral-900 dark:border-neutral-700 dark:text-white focus:ring-2 focus:ring-blue-500" />
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 dark:text-neutral-400 mb-1">To Date</label>
                <input wire:model.live="auditDateTo" type="date"
                       class="px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white dark:bg-neutral-900 dark:border-neutral-700 dark:text-white focus:ring-2 focus:ring-blue-500" />
            </div>
        </div>

        @if(!$auditLog || $auditLog->isEmpty())
            <x-admin.empty-state message="No sessions found for the selected filters." />
        @else
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden dark:bg-neutral-800 dark:border-neutral-700">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
                    <thead class="bg-gray-50 dark:bg-neutral-700">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400">Session Date</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400">Course Unit</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400 hidden md:table-cell">Coordinator</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400 hidden md:table-cell">Lecturer</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400 hidden sm:table-cell">Mode</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400">Status</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400 hidden lg:table-cell">Recorded</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase dark:text-neutral-400">Retro</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                        @foreach($auditLog as $session)
                            <tr @class([
                                'hover:bg-gray-50 dark:hover:bg-neutral-700/50 transition-colors',
                                'bg-amber-50/50 dark:bg-amber-900/10' => $session->is_retroactive,
                            ])>
                                <td class="px-5 py-4">
                                    <p class="text-sm font-medium text-gray-800 dark:text-white">{{ $session->date->format('d M Y') }}</p>
                                    <p class="text-xs text-gray-400 dark:text-neutral-500 mt-0.5">{{ ucfirst($session->session_slot) }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="text-sm text-gray-700 dark:text-neutral-300">{{ $session->courseUnit->name }}</p>
                                    <p class="text-xs text-gray-400 dark:text-neutral-500">{{ $session->courseUnit->programme->code }}</p>
                                </td>
                                <td class="px-5 py-4 text-sm text-gray-500 dark:text-neutral-400 hidden md:table-cell">
                                    {{ $session->coordinator->name }}
                                </td>
                                <td class="px-5 py-4 text-sm text-gray-500 dark:text-neutral-400 hidden md:table-cell">
                                    {{ $session->lecturer->name }}
                                </td>
                                <td class="px-5 py-4 text-center hidden sm:table-cell">
                                    <span @class([
                                        'inline-flex items-center px-2 py-0.5 rounded text-xs font-medium',
                                        'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-400' => $session->mode === 'online',
                                        'bg-gray-100 text-gray-600 dark:bg-neutral-700 dark:text-neutral-400' => $session->mode === 'physical',
                                    ])>
                                        {{ ucfirst($session->mode) }}
                                    </span>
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
                                <td class="px-5 py-4 text-sm text-gray-400 dark:text-neutral-500 hidden lg:table-cell">
                                    {{ $session->created_at->format('d M Y H:i') }}
                                </td>
                                <td class="px-5 py-4 text-center">
                                    @if($session->is_retroactive)
                                        <span class="text-amber-500" title="Retroactive — recorded after session date">⚑</span>
                                    @else
                                        <span class="text-gray-200 dark:text-neutral-700">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="px-5 py-4 border-t border-gray-100 dark:border-neutral-700">
                    {{ $auditLog->links() }}
                </div>
            </div>
        @endif
    @endif

</div>
