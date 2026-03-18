<div class="space-y-5">

    {{-- Session header --}}
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
        <div class="flex items-start gap-3">
            <a href="{{ route('coordinator.sessions.index') }}"
               class="mt-1 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-300 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-lg font-bold text-zinc-900 dark:text-white">
                    {{ $session->courseUnit->name }}
                </h1>
                <div class="flex flex-wrap items-center gap-2 mt-1">
                    <span class="text-sm text-zinc-500 dark:text-zinc-400">
                        {{ $session->date->format('D, d M Y') }}
                    </span>
                    <span class="text-zinc-300 dark:text-zinc-600">·</span>
                    <span class="text-sm text-zinc-500 dark:text-zinc-400">{{ ucfirst($session->session_slot) }}</span>
                    <span class="text-zinc-300 dark:text-zinc-600">·</span>
                    <span class="text-sm text-zinc-500 dark:text-zinc-400">{{ $session->lecturer->name }}</span>
                    <span class="text-zinc-300 dark:text-zinc-600">·</span>
                    <span class="text-sm text-zinc-500 dark:text-zinc-400">{{ ucfirst($session->mode) }}</span>
                    @if($session->topic)
                        <span class="text-zinc-300 dark:text-zinc-600">·</span>
                        <span class="text-sm italic text-zinc-400">{{ $session->topic }}</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Status badge + close button --}}
        <div class="flex items-center gap-3 shrink-0">
            @if($session->status === 'open')
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold
                             bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400
                             border border-amber-200 dark:border-amber-800">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                    Open
                </span>
                <button wire:click="closeSession"
                        wire:confirm="Close this session? This will lock attendance records."
                        class="inline-flex items-center gap-2 px-4 py-2 bg-teal-600 hover:bg-teal-700
                               text-white text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Close Session
                </button>
            @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold
                             bg-teal-100 text-teal-800 dark:bg-teal-900/30 dark:text-teal-400
                             border border-teal-200 dark:border-teal-800">
                    <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span>
                    Closed
                </span>
                @if(auth()->user()->hasRole(['super_admin', 'registrar']))
                    <span class="text-xs text-zinc-400">Admin can reopen from reports.</span>
                @endif
            @endif
        </div>
    </div>

    {{-- Stats bar --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        @php
            $stats = [
                ['label' => 'Present',  'count' => $presentCount,  'color' => 'teal'],
                ['label' => 'Absent',   'count' => $absentCount,   'color' => 'red'],
                ['label' => 'Late',     'count' => $lateCount,     'color' => 'amber'],
                ['label' => 'Excused',  'count' => $excusedCount,  'color' => 'blue'],
            ];
            $colorMap = [
                'teal'  => 'bg-teal-50 dark:bg-teal-900/20 border-teal-200 dark:border-teal-800 text-teal-700 dark:text-teal-400',
                'red'   => 'bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800 text-red-700 dark:text-red-400',
                'amber' => 'bg-amber-50 dark:bg-amber-900/20 border-amber-200 dark:border-amber-800 text-amber-700 dark:text-amber-400',
                'blue'  => 'bg-blue-50 dark:bg-blue-900/20 border-blue-200 dark:border-blue-800 text-blue-700 dark:text-blue-400',
            ];
        @endphp
        @foreach($stats as $stat)
            <div class="flex items-center justify-between p-3 rounded-lg border {{ $colorMap[$stat['color']] }}">
                <span class="text-sm font-medium">{{ $stat['label'] }}</span>
                <span class="text-2xl font-bold">{{ $stat['count'] }}</span>
            </div>
        @endforeach
    </div>

    {{-- Progress bar --}}
    <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 p-4">
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm font-medium text-zinc-700 dark:text-zinc-300">
                {{ $presentCount + $lateCount + $excusedCount }} / {{ $totalStudents }} accounted for
            </span>
            <span class="text-sm font-semibold text-zinc-900 dark:text-white">
                @if($totalStudents > 0)
                    {{ round((($presentCount + $lateCount) / $totalStudents) * 100) }}% present
                @else
                    0%
                @endif
            </span>
        </div>
        <div class="w-full bg-zinc-100 dark:bg-zinc-700 rounded-full h-2.5 overflow-hidden">
            @if($totalStudents > 0)
                <div class="h-full rounded-full bg-teal-500 transition-all duration-300"
                     style="width: {{ round((($presentCount + $lateCount) / $totalStudents) * 100) }}%">
                </div>
            @endif
        </div>
    </div>

    {{-- Bulk actions + Add student --}}
    @if($session->status === 'open')
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="text-sm font-medium text-zinc-600 dark:text-zinc-400">Mark all:</span>
                <button wire:click="markAll('present')"
                        wire:confirm="Mark ALL students as present?"
                        class="px-3 py-1.5 text-xs font-semibold rounded-lg
                               bg-teal-600 hover:bg-teal-700 text-white transition-colors">
                    All Present
                </button>
                <button wire:click="markAll('absent')"
                        wire:confirm="Mark ALL students as absent?"
                        class="px-3 py-1.5 text-xs font-semibold rounded-lg
                               bg-red-600 hover:bg-red-700 text-white transition-colors">
                    All Absent
                </button>
            </div>

            <button wire:click="$toggle('showOverrideSearch')"
                    class="inline-flex items-center gap-2 px-3 py-1.5 text-xs font-semibold rounded-lg
                           border border-zinc-300 dark:border-zinc-600 text-zinc-700 dark:text-zinc-300
                           hover:bg-zinc-100 dark:hover:bg-zinc-700 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Add Student
            </button>
        </div>
    @endif

    {{-- Override search panel --}}
    @if($showOverrideSearch && $session->status === 'open')
        <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 p-5 space-y-4">
            <h3 class="text-sm font-semibold text-zinc-800 dark:text-white">Add Student to This Session</h3>

            @if(!$selectedOverrideStudent)
                <div class="relative">
                    <input wire:model.live.debounce.300ms="overrideSearch"
                           type="text"
                           placeholder="Search by name or registration number..."
                           class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-zinc-900
                                  border border-zinc-300 dark:border-zinc-600 rounded-lg
                                  text-zinc-900 dark:text-white
                                  focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />

                    @if(!empty($overrideResults))
                        <div class="absolute top-full left-0 right-0 mt-1 bg-white dark:bg-zinc-800
                                    border border-zinc-200 dark:border-zinc-700 rounded-lg shadow-lg z-10
                                    divide-y divide-zinc-100 dark:divide-zinc-700 overflow-hidden">
                            @foreach($overrideResults as $result)
                                <button wire:click="selectOverrideStudent({{ $result['id'] }})"
                                        class="w-full flex items-center justify-between px-4 py-3
                                               hover:bg-zinc-50 dark:hover:bg-zinc-700 transition-colors text-left">
                                    <div>
                                        <p class="text-sm font-medium text-zinc-800 dark:text-white">{{ $result['name'] }}</p>
                                        <p class="text-xs text-zinc-400 dark:text-zinc-500">{{ $result['registration_number'] }}</p>
                                    </div>
                                    <svg class="w-4 h-4 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                    </svg>
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                @php $selectedStudent = \App\Models\Student::find($selectedOverrideStudent); @endphp
                <div class="flex items-center gap-3 p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                    <svg class="w-4 h-4 text-blue-600 dark:text-blue-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-blue-800 dark:text-blue-300">{{ $selectedStudent?->name }}</p>
                        <p class="text-xs text-blue-600 dark:text-blue-400">{{ $selectedStudent?->registration_number }}</p>
                    </div>
                    <button wire:click="$set('selectedOverrideStudent', null)"
                            class="text-blue-400 hover:text-blue-600 dark:hover:text-blue-300">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">Reason</label>
                        <select wire:model="overrideReason"
                                class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-zinc-900
                                       border border-zinc-300 dark:border-zinc-600 rounded-lg
                                       text-zinc-900 dark:text-white focus:ring-2 focus:ring-blue-500">
                            <option value="retake">Retake</option>
                            <option value="cross_cutting">Cross-cutting unit</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="flex items-end pb-0.5">
                        <label class="flex items-start gap-2 cursor-pointer">
                            <input wire:model="persistOverride" type="checkbox"
                                   class="mt-0.5 w-4 h-4 text-blue-600 border-zinc-300 rounded focus:ring-blue-500" />
                            <div>
                                <p class="text-sm font-medium text-zinc-700 dark:text-zinc-300">Enroll for all future sessions</p>
                                <p class="text-xs text-zinc-400 dark:text-zinc-500">Creates a permanent enrollment record</p>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end gap-3">
                    <button wire:click="cancelOverride"
                            class="px-4 py-2 text-sm font-medium rounded-lg border border-zinc-200 dark:border-zinc-600
                                   text-zinc-700 dark:text-zinc-300 hover:bg-zinc-100 dark:hover:bg-zinc-700 transition-colors">
                        Cancel
                    </button>
                    <button wire:click="addOverrideStudent"
                            class="px-4 py-2 text-sm font-medium rounded-lg bg-blue-600 hover:bg-blue-700 text-white transition-colors">
                        Add to Session
                    </button>
                </div>
            @endif
        </div>
    @endif

    {{-- Student attendance table --}}
    <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 overflow-hidden">

        @if($students->isEmpty())
            <div class="px-6 py-16 text-center">
                <svg class="w-10 h-10 text-zinc-300 dark:text-zinc-600 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">No students enrolled in this unit.</p>
                <p class="text-xs text-zinc-400 dark:text-zinc-500 mt-1">Use "Add Student" to add someone manually.</p>
            </div>
        @else
            <table class="min-w-full divide-y divide-zinc-100 dark:divide-zinc-700">
                <thead class="bg-zinc-50 dark:bg-zinc-700/50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase tracking-wide w-8">#</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase tracking-wide">Student</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase tracking-wide hidden sm:table-cell">Reg. No.</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase tracking-wide hidden md:table-cell">Programme</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase tracking-wide">Attendance</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-700">
                    @foreach($students as $index => $student)
                        @php
                            $status = $attendance[$student->id] ?? 'absent';
                            $rowColors = [
                                'present' => 'bg-teal-50/40 dark:bg-teal-900/10',
                                'late'    => 'bg-amber-50/40 dark:bg-amber-900/10',
                                'excused' => 'bg-blue-50/40 dark:bg-blue-900/10',
                                'absent'  => '',
                            ];
                        @endphp
                        <tr wire:key="student-{{ $student->id }}"
                            class="{{ $rowColors[$status] ?? '' }} transition-colors">

                            <td class="px-5 py-3.5 text-sm text-zinc-400 dark:text-zinc-500 tabular-nums">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-5 py-3.5">
                                <p class="text-sm font-medium text-zinc-800 dark:text-white">{{ $student->name }}</p>
                            </td>

                            <td class="px-5 py-3.5 hidden sm:table-cell">
                                <span class="text-xs font-mono text-zinc-500 dark:text-zinc-400">
                                    {{ $student->registration_number }}
                                </span>
                            </td>

                            <td class="px-5 py-3.5 hidden md:table-cell">
                                <span class="text-xs text-zinc-400 dark:text-zinc-500">
                                    {{ $student->programme->code }}
                                </span>
                            </td>

                            <td class="px-5 py-3.5">
                                @if($session->status === 'open')
                                    <div class="flex items-center justify-end gap-1.5">
                                        @php
                                            $buttons = [
                                                'present' => ['label' => 'P', 'title' => 'Present',
                                                    'active' => 'bg-teal-600 text-white border-teal-600',
                                                    'inactive' => 'bg-white dark:bg-zinc-900 text-zinc-500 dark:text-zinc-400 border-zinc-300 dark:border-zinc-600 hover:border-teal-400 hover:text-teal-600'],
                                                'late'    => ['label' => 'L', 'title' => 'Late',
                                                    'active' => 'bg-amber-500 text-white border-amber-500',
                                                    'inactive' => 'bg-white dark:bg-zinc-900 text-zinc-500 dark:text-zinc-400 border-zinc-300 dark:border-zinc-600 hover:border-amber-400 hover:text-amber-600'],
                                                'excused' => ['label' => 'E', 'title' => 'Excused',
                                                    'active' => 'bg-blue-600 text-white border-blue-600',
                                                    'inactive' => 'bg-white dark:bg-zinc-900 text-zinc-500 dark:text-zinc-400 border-zinc-300 dark:border-zinc-600 hover:border-blue-400 hover:text-blue-600'],
                                                'absent'  => ['label' => 'A', 'title' => 'Absent',
                                                    'active' => 'bg-red-600 text-white border-red-600',
                                                    'inactive' => 'bg-white dark:bg-zinc-900 text-zinc-500 dark:text-zinc-400 border-zinc-300 dark:border-zinc-600 hover:border-red-400 hover:text-red-600'],
                                            ];
                                        @endphp

                                        @foreach($buttons as $btnStatus => $btn)
                                            <button
                                                wire:click="mark({{ $student->id }}, '{{ $btnStatus }}')"
                                                title="{{ $btn['title'] }}"
                                                class="w-8 h-8 text-xs font-bold rounded-lg border transition-colors
                                                       {{ $status === $btnStatus ? $btn['active'] : $btn['inactive'] }}">
                                                {{ $btn['label'] }}
                                            </button>
                                        @endforeach
                                    </div>
                                @else
                                    {{-- Read-only badge when session is closed --}}
                                    @php
                                        $badgeColors = [
                                            'present' => 'bg-teal-100 text-teal-700 dark:bg-teal-900/30 dark:text-teal-400',
                                            'absent'  => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
                                            'late'    => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
                                            'excused' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400',
                                        ];
                                    @endphp
                                    <div class="flex justify-end">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $badgeColors[$status] ?? '' }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </div>
                                @endif
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    {{-- Sticky close button at bottom (open sessions only, mobile UX) --}}
    @if($session->status === 'open' && $totalStudents > 10)
        <div class="sticky bottom-4 flex justify-end">
            <button wire:click="closeSession"
                    wire:confirm="Close this session? Attendance will be locked."
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-teal-600 hover:bg-teal-700
                           text-white text-sm font-semibold rounded-xl shadow-lg transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                Close &amp; Lock Session
            </button>
        </div>
    @endif

</div>
