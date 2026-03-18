<div class="max-w-3xl mx-auto space-y-6">

    {{-- Page header --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('coordinator.sessions.index') }}"
           class="text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-300 transition-colors">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-xl font-bold text-zinc-900 dark:text-white">New Lecture Session</h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-0.5">Fill in session details then proceed to mark attendance.</p>
        </div>
    </div>

    {{-- Retroactive warning --}}
    @if($isRetroactive)
        <div class="flex items-start gap-3 p-4 bg-amber-50 dark:bg-amber-900/20
                    border border-amber-200 dark:border-amber-800 rounded-xl">
            <svg class="w-5 h-5 text-amber-600 dark:text-amber-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <p class="text-sm font-semibold text-amber-800 dark:text-amber-300">Retroactive Session</p>
                <p class="text-sm text-amber-700 dark:text-amber-400 mt-0.5">
                    The date you selected is in the past. This session will be flagged as retroactive in reports.
                </p>
            </div>
        </div>
    @endif

    {{-- Duplicate warning --}}
    @if($duplicateWarning)
        <div class="flex items-start gap-3 p-4 bg-red-50 dark:bg-red-900/20
                    border border-red-200 dark:border-red-800 rounded-xl">
            <svg class="w-5 h-5 text-red-600 dark:text-red-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <p class="text-sm font-semibold text-red-800 dark:text-red-300">Possible Duplicate</p>
                <p class="text-sm text-red-700 dark:text-red-400 mt-0.5">
                    A session for this unit on this date and slot already exists. You can still proceed if this is intentional.
                </p>
            </div>
        </div>
    @endif

    {{-- Form card --}}
    <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 divide-y divide-zinc-100 dark:divide-zinc-700">

        {{-- Section: Unit --}}
        <div class="p-6 space-y-5">
            <h2 class="text-sm font-semibold text-zinc-700 dark:text-zinc-300 uppercase tracking-wide">
                Course Unit
            </h2>

            {{-- Programme --}}
            @if($userProgrammes->count() > 1)
                <div>
                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">
                        Programme <span class="text-red-500">*</span>
                    </label>
                    <select wire:model.live="programme_id"
                            class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-zinc-900
                                   border border-zinc-300 dark:border-zinc-600 rounded-lg
                                   text-zinc-900 dark:text-white
                                   focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="">Select programme...</option>
                        @foreach($userProgrammes as $prog)
                            <option value="{{ $prog->id }}">{{ $prog->name }} ({{ $prog->code }})</option>
                        @endforeach
                    </select>
                    @error('programme_id') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
            @else
                {{-- Single programme — show as read-only info --}}
                @php $prog = $userProgrammes->first(); @endphp
                <div class="flex items-center gap-3 p-3 bg-zinc-50 dark:bg-zinc-700/40 rounded-lg border border-zinc-200 dark:border-zinc-600">
                    <span class="text-xs font-bold text-blue-700 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/30 px-2 py-1 rounded border border-blue-100 dark:border-blue-800">
                        {{ $prog->code }}
                    </span>
                    <span class="text-sm font-medium text-zinc-800 dark:text-white">{{ $prog->name }}</span>
                </div>
            @endif

            {{-- Course unit --}}
            <div>
                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">
                    Course Unit <span class="text-red-500">*</span>
                </label>
                <select wire:model.live="course_unit_id"
                        {{ !$programme_id ? 'disabled' : '' }}
                        class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-zinc-900
                               border border-zinc-300 dark:border-zinc-600 rounded-lg
                               text-zinc-900 dark:text-white
                               focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition
                               disabled:opacity-50 disabled:cursor-not-allowed">
                    <option value="">{{ $programme_id ? 'Select course unit...' : 'Select programme first' }}</option>
                    @foreach($availableUnits as $unit)
                        <option value="{{ $unit['id'] }}">{{ $unit['name'] }} ({{ $unit['code'] }})</option>
                    @endforeach
                </select>
                @error('course_unit_id') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                @if($programme_id && empty($availableUnits))
                    <p class="text-xs text-amber-600 dark:text-amber-400 mt-1">
                        No active course units found for the current semester.
                    </p>
                @endif
            </div>

            {{-- Lecturer --}}
            <div>
                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">
                    Lecturer <span class="text-red-500">*</span>
                </label>
                <select wire:model="lecturer_id"
                        class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-zinc-900
                               border border-zinc-300 dark:border-zinc-600 rounded-lg
                               text-zinc-900 dark:text-white
                               focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    <option value="">Select lecturer...</option>
                    @foreach($lecturers as $lec)
                        <option value="{{ $lec->id }}">{{ $lec->name }} ({{ $lec->staff_number }})</option>
                    @endforeach
                </select>
                <p class="text-xs text-zinc-400 dark:text-zinc-500 mt-1">
                    Select the lecturer who actually taught — substitute lecturers can be selected here.
                </p>
                @error('lecturer_id') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Section: Date & Time --}}
        <div class="p-6 space-y-5">
            <h2 class="text-sm font-semibold text-zinc-700 dark:text-zinc-300 uppercase tracking-wide">
                Date &amp; Time
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">
                        Date <span class="text-red-500">*</span>
                    </label>
                    <input wire:model.live="date" type="date"
                           class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-zinc-900
                                  border border-zinc-300 dark:border-zinc-600 rounded-lg
                                  text-zinc-900 dark:text-white
                                  focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
                    @error('date') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">
                        Start Time <span class="text-red-500">*</span>
                    </label>
                    <input wire:model.live="start_time" type="time"
                           class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-zinc-900
                                  border border-zinc-300 dark:border-zinc-600 rounded-lg
                                  text-zinc-900 dark:text-white
                                  focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
                    @error('start_time') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">
                        End Time
                    </label>
                    <input wire:model="end_time" type="time"
                           class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-zinc-900
                                  border border-zinc-300 dark:border-zinc-600 rounded-lg
                                  text-zinc-900 dark:text-white
                                  focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
                    <p class="text-xs text-zinc-400 mt-1">Used for duration reports</p>
                </div>
            </div>

            {{-- Session slot (auto-detected but editable) --}}
            <div>
                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">
                    Session Slot <span class="text-red-500">*</span>
                </label>
                <div class="grid grid-cols-3 gap-3">
                    @foreach(['morning', 'afternoon', 'evening'] as $slot)
                        <label wire:key="slot-{{ $slot }}"
                               @class([
                                   'flex items-center gap-2 px-4 py-3 rounded-lg border-2 cursor-pointer transition-colors',
                                   'border-blue-500 bg-blue-50 dark:bg-blue-900/30' => $session_slot === $slot,
                                   'border-zinc-200 dark:border-zinc-600 hover:border-zinc-300 dark:hover:border-zinc-500' => $session_slot !== $slot,
                               ])>
                            <input type="radio" wire:model.live="session_slot" value="{{ $slot }}" class="sr-only" />
                            <div class="flex flex-col">
                                <span @class([
                                    'text-sm font-medium',
                                    'text-blue-700 dark:text-blue-400' => $session_slot === $slot,
                                    'text-zinc-700 dark:text-zinc-300' => $session_slot !== $slot,
                                ])>{{ ucfirst($slot) }}</span>
                                <span class="text-xs text-zinc-400">
                                    @if($slot === 'morning') 6am – 12pm
                                    @elseif($slot === 'afternoon') 12pm – 5pm
                                    @else 5pm – late
                                    @endif
                                </span>
                            </div>
                        </label>
                    @endforeach
                </div>
                @error('session_slot') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Section: Mode & Venue --}}
        <div class="p-6 space-y-5">
            <h2 class="text-sm font-semibold text-zinc-700 dark:text-zinc-300 uppercase tracking-wide">
                Mode &amp; Location
            </h2>

            <div class="grid grid-cols-2 gap-3">
                @foreach(['physical', 'online'] as $m)
                    <label wire:key="mode-{{ $m }}"
                           @class([
                               'flex items-center gap-3 px-4 py-3 rounded-lg border-2 cursor-pointer transition-colors',
                               'border-blue-500 bg-blue-50 dark:bg-blue-900/30' => $mode === $m,
                               'border-zinc-200 dark:border-zinc-600 hover:border-zinc-300 dark:hover:border-zinc-500' => $mode !== $m,
                           ])>
                        <input type="radio" wire:model.live="mode" value="{{ $m }}" class="sr-only" />
                        <div>
                            @if($m === 'physical')
                                <svg class="w-5 h-5 {{ $mode === $m ? 'text-blue-600 dark:text-blue-400' : 'text-zinc-400' }}"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 00-1-1h-2a1 1 0 00-1 1v5m4 0H9"/>
                                </svg>
                            @else
                                <svg class="w-5 h-5 {{ $mode === $m ? 'text-blue-600 dark:text-blue-400' : 'text-zinc-400' }}"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            @endif
                        </div>
                        <span @class([
                            'text-sm font-medium',
                            'text-blue-700 dark:text-blue-400' => $mode === $m,
                            'text-zinc-700 dark:text-zinc-300' => $mode !== $m,
                        ])>{{ ucfirst($m) }}</span>
                    </label>
                @endforeach
            </div>

            @if($mode === 'physical')
                <div>
                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">
                        Venue
                    </label>
                    <input wire:model="venue" type="text" placeholder="e.g. Block A, Room 101"
                           class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-zinc-900
                                  border border-zinc-300 dark:border-zinc-600 rounded-lg
                                  text-zinc-900 dark:text-white
                                  focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
                </div>
            @else
                <div class="flex items-start gap-3 p-3 bg-zinc-50 dark:bg-zinc-700/40 rounded-lg border border-zinc-200 dark:border-zinc-600">
                    <svg class="w-4 h-4 text-zinc-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">
                        Online session — the lecturer will share the attendance sheet with you.
                        Mark attendance manually on the next screen.
                    </p>
                </div>
            @endif
        </div>

        {{-- Section: Optional details --}}
        <div class="p-6 space-y-5">
            <h2 class="text-sm font-semibold text-zinc-700 dark:text-zinc-300 uppercase tracking-wide">
                Optional Details
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">
                        Topic / Title
                    </label>
                    <input wire:model="topic" type="text" placeholder="e.g. Introduction to SQL Joins"
                           class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-zinc-900
                                  border border-zinc-300 dark:border-zinc-600 rounded-lg
                                  text-zinc-900 dark:text-white
                                  focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">
                        Week Number
                    </label>
                    <input wire:model="week_number" type="number" min="1" max="52" placeholder="e.g. 3"
                           class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-zinc-900
                                  border border-zinc-300 dark:border-zinc-600 rounded-lg
                                  text-zinc-900 dark:text-white
                                  focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">Notes</label>
                <textarea wire:model="notes" rows="3"
                          placeholder="Any additional notes about this session..."
                          class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-zinc-900
                                 border border-zinc-300 dark:border-zinc-600 rounded-lg
                                 text-zinc-900 dark:text-white
                                 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition resize-none"></textarea>
            </div>
        </div>

        {{-- Footer: actions --}}
        <div class="px-6 py-4 bg-zinc-50 dark:bg-zinc-800/60 flex items-center justify-between rounded-b-xl">
            <a href="{{ route('coordinator.sessions.index') }}"
               class="text-sm font-medium text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200 transition-colors">
                Cancel
            </a>
            <button wire:click="save"
                    wire:loading.attr="disabled"
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700
                           disabled:opacity-60 text-white text-sm font-medium rounded-lg transition-colors">
                <span wire:loading.remove wire:target="save">
                    Start Session &amp; Mark Attendance →
                </span>
                <span wire:loading wire:target="save" class="flex items-center gap-2">
                    <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                    </svg>
                    Creating session...
                </span>
            </button>
        </div>

    </div>

</div>
