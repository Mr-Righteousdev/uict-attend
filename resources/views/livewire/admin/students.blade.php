<div>

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Students</h2>
            <p class="text-sm text-gray-500 dark:text-neutral-400">Manage all registered students.</p>
        </div>
        <button wire:click="openCreate"
                class="py-2 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg
                       bg-blue-600 text-white hover:bg-blue-700 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Student
        </button>
    </div>

    {{-- Filters --}}
    <div class="flex flex-wrap gap-3 mb-4">
        <input wire:model.live.debounce.300ms="search"
               type="text" placeholder="Search by name or reg. number..."
               class="py-2 px-3 border border-gray-200 rounded-lg text-sm w-full sm:w-72
                      focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                      dark:border-neutral-700 dark:text-neutral-400" />

        <select wire:model.live="filterProg"
                class="py-2 px-3 border border-gray-200 rounded-lg text-sm
                       focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                       dark:border-neutral-700 dark:text-neutral-400">
            <option value="">All Programmes</option>
            @foreach($programmes as $prog)
                <option value="{{ $prog->id }}">{{ $prog->code }}</option>
            @endforeach
        </select>

        <select wire:model.live="filterYear"
                class="py-2 px-3 border border-gray-200 rounded-lg text-sm
                       focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                       dark:border-neutral-700 dark:text-neutral-400">
            <option value="">All Years</option>
            @foreach([1,2,3,4,5] as $y)
                <option value="{{ $y }}">Year {{ $y }}</option>
            @endforeach
        </select>

        <select wire:model.live="filterStatus"
                class="py-2 px-3 border border-gray-200 rounded-lg text-sm
                       focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                       dark:border-neutral-700 dark:text-neutral-400">
            <option value="">All Statuses</option>
            @foreach(['active','deferred','suspended','completed','withdrawn'] as $s)
                <option value="{{ $s }}">{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </div>

    {{-- Table --}}
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden dark:bg-neutral-800 dark:border-neutral-700">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
            <thead class="bg-gray-50 dark:bg-neutral-700">
                <tr>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Student</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Reg. No.</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Programme</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Year</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Intake</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Status</th>
                    <th class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                @forelse ($students as $student)
                    <tr class="hover:bg-gray-50 dark:hover:bg-neutral-700/50">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-900/40 flex items-center justify-center shrink-0">
                                    <span class="text-xs font-semibold text-indigo-600 dark:text-indigo-400">
                                        {{ strtoupper(substr($student->name, 0, 2)) }}
                                    </span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-800 dark:text-white">{{ $student->name }}</p>
                                    <p class="text-xs text-gray-400 dark:text-neutral-500">{{ $student->email ?? '—' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center py-1 px-2 rounded-md text-xs font-medium
                                         bg-gray-100 text-gray-700 dark:bg-neutral-700 dark:text-neutral-300">
                                {{ $student->registration_number }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-neutral-400">
                            {{ $student->programme->code }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-neutral-400">
                            Year {{ $student->year_of_study }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-neutral-400">
                            {{ $student->intake }}
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $statusColors = [
                                    'active'    => 'bg-teal-100 text-teal-800 dark:bg-teal-900/30 dark:text-teal-400',
                                    'deferred'  => 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400',
                                    'suspended' => 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400',
                                    'completed' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400',
                                    'withdrawn' => 'bg-gray-100 text-gray-600 dark:bg-neutral-700 dark:text-neutral-400',
                                ];
                            @endphp
                            <span class="inline-flex items-center py-1 px-2 rounded-full text-xs font-medium {{ $statusColors[$student->status] ?? '' }}">
                                {{ ucfirst($student->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-end">
                            <div class="flex justify-end gap-2">
                                <button wire:click="openEdit({{ $student->id }})"
                                        class="py-1 px-2 text-xs font-medium rounded-lg border border-gray-200
                                               text-gray-700 hover:bg-gray-100 dark:border-neutral-700
                                               dark:text-neutral-400 dark:hover:bg-neutral-700 transition-colors">
                                    Edit
                                </button>
                                <button wire:click="delete({{ $student->id }})"
                                        wire:confirm="Delete this student? This cannot be undone."
                                        class="py-1 px-2 text-xs font-medium rounded-lg border border-red-200
                                               text-red-600 hover:bg-red-50 dark:border-red-800
                                               dark:text-red-400 dark:hover:bg-red-900/20 transition-colors">
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-sm text-gray-500 dark:text-neutral-400">
                            No students found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4 border-t border-gray-200 dark:border-neutral-700">
            {{ $students->links() }}
        </div>
    </div>

    {{-- Modal --}}
    <flux:modal name="student-modal">
        <div class="space-y-4">
            <h3
                    class="font-semibold text-gray-800 dark:text-white text-sm">
                     {{ $editingId ? 'Edit Student' : 'Add Student' }}
                </h3>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                        Registration Number <span class="text-red-500">*</span>
                    </label>
                    <input wire:model="registration_number" type="text" placeholder="e.g. UICT/DCS/24/001"
                           class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                                  focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                                  dark:border-neutral-700 dark:text-white uppercase" />
                    @error('registration_number') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                        Programme <span class="text-red-500">*</span>
                    </label>
                    <select wire:model="programme_id"
                            class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                                   focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                                   dark:border-neutral-700 dark:text-white">
                        <option value="0">Select programme...</option>
                        @foreach($programmes as $prog)
                            <option value="{{ $prog->id }}">{{ $prog->name }} ({{ $prog->code }})</option>
                        @endforeach
                    </select>
                    @error('programme_id') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                    Full Name <span class="text-red-500">*</span>
                </label>
                <input wire:model="name" type="text" placeholder="e.g. Aisha Nakato"
                       class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                              focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                              dark:border-neutral-700 dark:text-white" />
                @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">Email</label>
                    <input wire:model="email" type="email" placeholder="student@email.com"
                           class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                                  focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                                  dark:border-neutral-700 dark:text-white" />
                    @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">Phone</label>
                    <input wire:model="phone" type="text" placeholder="+256 7XX XXX XXX"
                           class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                                  focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                                  dark:border-neutral-700 dark:text-white" />
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                        Year of Study <span class="text-red-500">*</span>
                    </label>
                    <select wire:model="year_of_study"
                            class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                                   focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                                   dark:border-neutral-700 dark:text-white">
                        @foreach([1,2,3,4,5] as $y)
                            <option value="{{ $y }}">Year {{ $y }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                        Intake <span class="text-red-500">*</span>
                    </label>
                    <input wire:model="intake" type="text" placeholder="e.g. August 2024"
                           class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                                  focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                                  dark:border-neutral-700 dark:text-white" />
                    @error('intake') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                        Status <span class="text-red-500">*</span>
                    </label>
                    <select wire:model="status"
                            class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                                   focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                                   dark:border-neutral-700 dark:text-white">
                        @foreach(['active','deferred','suspended','completed','withdrawn'] as $s)
                            <option value="{{ $s }}">{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" x-on:click="$flux.modal('student-modal').close()"
                        class="py-2 px-4 text-sm font-medium rounded-lg border border-gray-200
                               text-gray-700 hover:bg-gray-100 dark:border-neutral-700
                               dark:text-neutral-400 dark:hover:bg-neutral-700">
                    Cancel
                </button>
                <button wire:click="save"
                        class="py-2 px-4 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition-colors">
                    {{ $editingId ? 'Update' : 'Create' }}
                </button>
            </div>
        </div>
    </flux:modal>

</div>
