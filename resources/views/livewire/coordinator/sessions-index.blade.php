<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-zinc-900 dark:text-white">Sessions</h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-0.5">
                @if($activeYear && $activeSem)
                    {{ $activeYear->name }} — {{ $activeSem->name }}
                @else
                    All sessions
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

    {{-- Filters --}}
    <div class="flex flex-wrap gap-3">
        <input wire:model.live.debounce.300ms="search"
               type="text" placeholder="Search by course unit..."
               class="block px-3 py-2 text-sm border border-zinc-300 dark:border-zinc-600
                      rounded-lg bg-white dark:bg-zinc-900 text-zinc-900 dark:text-white
                      focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-full sm:w-64" />

        <select wire:model.live="filterStatus"
                class="px-3 py-2 text-sm border border-zinc-300 dark:border-zinc-600 rounded-lg
                       bg-white dark:bg-zinc-900 text-zinc-900 dark:text-white
                       focus:ring-2 focus:ring-blue-500">
            <option value="">All Statuses</option>
            <option value="open">Open</option>
            <option value="closed">Closed</option>
        </select>

        <select wire:model.live="filterSlot"
                class="px-3 py-2 text-sm border border-zinc-300 dark:border-zinc-600 rounded-lg
                       bg-white dark:bg-zinc-900 text-zinc-900 dark:text-white
                       focus:ring-2 focus:ring-blue-500">
            <option value="">All Slots</option>
            <option value="morning">Morning</option>
            <option value="afternoon">Afternoon</option>
            <option value="evening">Evening</option>
        </select>

        <select wire:model.live="filterUnit"
                class="px-3 py-2 text-sm border border-zinc-300 dark:border-zinc-600 rounded-lg
                       bg-white dark:bg-zinc-900 text-zinc-900 dark:text-white
                       focus:ring-2 focus:ring-blue-500">
            <option value="">All Units</option>
            @foreach($myUnits as $unit)
                <option value="{{ $unit->id }}">{{ $unit->code }}</option>
            @endforeach
        </select>
    </div>

    {{-- Table --}}
    <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 overflow-hidden">
        <table class="min-w-full divide-y divide-zinc-100 dark:divide-zinc-700">
            <thead class="bg-zinc-50 dark:bg-zinc-700/50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase">Course Unit</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase hidden sm:table-cell">Date</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase hidden md:table-cell">Lecturer</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase hidden lg:table-cell">Mode</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase">Status</th>
                    <th class="px-5 py-3 text-right text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100 dark:divide-zinc-700">
                @forelse($sessions as $session)
                    <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-700/30 transition-colors">
                        <td class="px-5 py-4">
                            <div>
                                <p class="text-sm font-medium text-zinc-800 dark:text-white">
                                    {{ $session->courseUnit->name }}
                                </p>
                                <p class="text-xs text-zinc-400 dark:text-zinc-500 mt-0.5 sm:hidden">
                                    {{ $session->date->format('d M Y') }}
                                    &middot; {{ ucfirst($session->session_slot) }}
                                </p>
                                @if($session->topic)
                                    <p class="text-xs italic text-zinc-400 mt-0.5">{{ $session->topic }}</p>
                                @endif
                            </div>
                        </td>
                        <td class="px-5 py-4 hidden sm:table-cell">
                            <p class="text-sm text-zinc-700 dark:text-zinc-300">{{ $session->date->format('d M Y') }}</p>
                            <p class="text-xs text-zinc-400 dark:text-zinc-500 mt-0.5">{{ ucfirst($session->session_slot) }}</p>
                        </td>
                        <td class="px-5 py-4 hidden md:table-cell">
                            <p class="text-sm text-zinc-600 dark:text-zinc-400">{{ $session->lecturer->name }}</p>
                        </td>
                        <td class="px-5 py-4 hidden lg:table-cell">
                            <span @class([
                                'inline-flex items-center px-2 py-0.5 rounded text-xs font-medium',
                                'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-400' => $session->mode === 'online',
                                'bg-zinc-100 text-zinc-600 dark:bg-zinc-700 dark:text-zinc-400' => $session->mode === 'physical',
                            ])>
                                {{ ucfirst($session->mode) }}
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            @if($session->status === 'open')
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold
                                             bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                    Open
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold
                                             bg-teal-100 text-teal-800 dark:bg-teal-900/30 dark:text-teal-400">
                                    <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span>
                                    Closed
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right">
                            <a href="{{ route('coordinator.sessions.mark', $session->id) }}"
                               @class([
                                   'inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg border transition-colors',
                                   'border-amber-300 dark:border-amber-700 text-amber-700 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-900/20' => $session->status === 'open',
                                   'border-zinc-200 dark:border-zinc-600 text-zinc-600 dark:text-zinc-400 hover:bg-zinc-50 dark:hover:bg-zinc-700' => $session->status === 'closed',
                               ])>
                                {{ $session->status === 'open' ? 'Continue' : 'View' }}
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-16 text-center">
                            <svg class="w-10 h-10 text-zinc-300 dark:text-zinc-600 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">No sessions found.</p>
                            <a href="{{ route('coordinator.sessions.create') }}"
                               class="text-xs text-blue-600 dark:text-blue-400 hover:underline mt-1 inline-block">
                                Create your first session →
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="px-5 py-4 border-t border-zinc-100 dark:border-zinc-700">
            {{ $sessions->links() }}
        </div>
    </div>

</div>
