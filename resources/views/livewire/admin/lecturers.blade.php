<div>

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Lecturers</h2>
            <p class="text-sm text-gray-500 dark:text-neutral-400">Manage all lecturers including substitutes.</p>
        </div>
        <button wire:click="openCreate"
            class="py-2 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg
                       bg-blue-600 text-white hover:bg-blue-700 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add Lecturer
        </button>
    </div>

    {{-- Filters --}}
    <div class="flex flex-wrap gap-3 mb-4">
        <input wire:model.live.debounce.300ms="search" type="text"
            placeholder="Search by name, staff no. or email..."
            class="py-2 px-3 border border-gray-200 rounded-lg text-sm w-full sm:w-72
                      focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                      dark:border-neutral-700 dark:text-neutral-400" />

        <select wire:model.live="filterDept"
            class="py-2 px-3 border border-gray-200 rounded-lg text-sm
                       focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                       dark:border-neutral-700 dark:text-neutral-400">
            <option value="">All Departments</option>
            @foreach ($departments as $dept)
                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
            @endforeach
        </select>
    </div>

    {{-- Table --}}
    <div
        class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden dark:bg-neutral-800 dark:border-neutral-700">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
            <thead class="bg-gray-50 dark:bg-neutral-700">
                <tr>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">
                        Lecturer</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">
                        Staff No.</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">
                        Department</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">
                        Sessions</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">
                        Status</th>
                    <th class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">
                        Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                @forelse ($lecturers as $lec)
                    <tr class="hover:bg-gray-50 dark:hover:bg-neutral-700/50">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-8 h-8 rounded-full bg-blue-100 dark:bg-blue-900/40 flex items-center justify-center shrink-0">
                                    <span class="text-xs font-semibold text-blue-600 dark:text-blue-400">
                                        {{ strtoupper(substr($lec->name, 0, 2)) }}
                                    </span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-800 dark:text-white">{{ $lec->name }}</p>
                                    <p class="text-xs text-gray-400 dark:text-neutral-500">{{ $lec->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span
                                class="inline-flex items-center py-1 px-2 rounded-md text-xs font-medium
                                         bg-gray-100 text-gray-700 dark:bg-neutral-700 dark:text-neutral-300">
                                {{ $lec->staff_number }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-neutral-400">
                            {{ $lec->department?->name ?? '—' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-neutral-400">
                            {{ $lec->lecture_sessions_count }}
                        </td>
                        <td class="px-6 py-4">
                            @if ($lec->is_active)
                                <span
                                    class="inline-flex items-center gap-x-1 py-1 px-2 rounded-full text-xs font-medium bg-teal-100 text-teal-800 dark:bg-teal-900/30 dark:text-teal-400">
                                    <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span> Active
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center gap-x-1 py-1 px-2 rounded-full text-xs font-medium bg-gray-100 text-gray-600 dark:bg-neutral-700 dark:text-neutral-400">
                                    Inactive
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-end">
                            <div class="flex justify-end gap-2">
                                <button wire:click="toggleActive({{ $lec->id }})"
                                    class="py-1 px-2 text-xs font-medium rounded-lg border border-gray-200
                                               text-gray-700 hover:bg-gray-100 dark:border-neutral-700
                                               dark:text-neutral-400 dark:hover:bg-neutral-700 transition-colors">
                                    {{ $lec->is_active ? 'Deactivate' : 'Activate' }}
                                </button>
                                <button wire:click="openEdit({{ $lec->id }})"
                                    class="py-1 px-2 text-xs font-medium rounded-lg border border-gray-200
                                               text-gray-700 hover:bg-gray-100 dark:border-neutral-700
                                               dark:text-neutral-400 dark:hover:bg-neutral-700 transition-colors">
                                    Edit
                                </button>
                                <button wire:click="delete({{ $lec->id }})" wire:confirm="Delete this lecturer?"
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
                        <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500 dark:text-neutral-400">
                            No lecturers found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4 border-t border-gray-200 dark:border-neutral-700">
            {{ $lecturers->links() }}
        </div>
    </div>

    {{-- Modal --}}
    <flux:modal name="lec-modal">
        <div class="space-y-4">
            <h3 class="font-semibold text-gray-800 dark:text-white text-sm">
                {{ $editingId ? 'Edit Lecturer' : 'Add Lecturer' }}
            </h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                        Staff Number <span class="text-red-500">*</span>
                    </label>
                    <input wire:model="staff_number" type="text" placeholder="e.g. UICT/ST/001"
                        class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                                  focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                                  dark:border-neutral-700 dark:text-white" />
                    @error('staff_number')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                        Department
                    </label>
                    <select wire:model="department_id"
                        class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                                   focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                                   dark:border-neutral-700 dark:text-white">
                        <option value="0">None</option>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                    Full Name <span class="text-red-500">*</span>
                </label>
                <input wire:model="name" type="text" placeholder="e.g. Dr. John Ssemanda"
                    class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                              focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                              dark:border-neutral-700 dark:text-white" />
                @error('name')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input wire:model="email" type="email" placeholder="lecturer@uict.ac.ug"
                        class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                                  focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                                  dark:border-neutral-700 dark:text-white" />
                    @error('email')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">Phone</label>
                    <input wire:model="phone" type="text" placeholder="+256 7XX XXX XXX"
                        class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                                  focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                                  dark:border-neutral-700 dark:text-white" />
                </div>
            </div>

            <div class="flex items-center gap-2">
                <input wire:model="is_active" type="checkbox" id="lec_active"
                    class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" />
                <label for="lec_active" class="text-sm text-gray-700 dark:text-neutral-300">Active lecturer</label>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" x-on:click="$flux.modal('lec-modal').close()"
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
