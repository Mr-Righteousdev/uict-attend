<div>

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Academic Years</h2>
            <p class="text-sm text-gray-500 dark:text-neutral-400">Manage academic years and their semesters.</p>
        </div>
        <flux:modal.trigger name="academic-year">
            <flux:button>Add Academic year</flux:button>
        </flux:modal.trigger>

        {{-- <button wire:click="openCreate"
            class="py-2 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg
                       bg-blue-600 text-white hover:bg-blue-700 focus:outline-none transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add Academic Year
        </button> --}}
    </div>

    {{-- Search --}}
    <div class="mb-4">
        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search academic years..."
            class="py-2 px-3 block w-full sm:w-72 border border-gray-200 rounded-lg text-sm
                      focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                      dark:border-neutral-700 dark:text-neutral-400" />
    </div>

    {{-- Table --}}
    <div
        class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden dark:bg-neutral-800 dark:border-neutral-700">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
            <thead class="bg-gray-50 dark:bg-neutral-700">
                <tr>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">
                        Name</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">
                        Start Date</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">
                        End Date</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">
                        Semesters</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">
                        Status</th>
                    <th class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">
                        Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                @forelse ($years as $year)
                    <tr class="hover:bg-gray-50 dark:hover:bg-neutral-700/50">
                        <td class="px-6 py-4 text-sm font-medium text-gray-800 dark:text-white">
                            {{ $year->name }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-neutral-400">
                            {{ $year->start_date->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-neutral-400">
                            {{ $year->end_date->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-neutral-400">
                            {{ $year->semesters_count }}
                        </td>
                        <td class="px-6 py-4">
                            @if ($year->is_active)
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
                                <button wire:click="openSemesters({{ $year->id }})"
                                    class="py-1 px-2 text-xs font-medium rounded-lg border border-gray-200
                                               text-gray-700 hover:bg-gray-100 dark:border-neutral-700
                                               dark:text-neutral-400 dark:hover:bg-neutral-700 transition-colors">
                                    Semesters
                                </button>
                                <button wire:click="openEdit({{ $year->id }})"
                                    class="py-1 px-2 text-xs font-medium rounded-lg border border-gray-200
                                               text-gray-700 hover:bg-gray-100 dark:border-neutral-700
                                               dark:text-neutral-400 dark:hover:bg-neutral-700 transition-colors">
                                    Edit
                                </button>
                                <button wire:click="delete({{ $year->id }})"
                                    wire:confirm="Delete this academic year?"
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
                            No academic years found. Add one to get started.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4 border-t border-gray-200 dark:border-neutral-700">
            {{ $years->links() }}
        </div>
    </div>

    {{-- Academic Year Modal --}}
    <flux:modal name="academic-year" class="md:w-96">
        <div class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                    Name <span class="text-red-500">*</span>
                </label>
                <input wire:model="name" type="text" placeholder="e.g. 2024/2025"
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
                        Start Date <span class="text-red-500">*</span>
                    </label>
                    <input wire:model="start_date" type="date"
                        class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                                  focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                                  dark:border-neutral-700 dark:text-white" />
                    @error('start_date')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                        End Date <span class="text-red-500">*</span>
                    </label>
                    <input wire:model="end_date" type="date"
                        class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                                  focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                                  dark:border-neutral-700 dark:text-white" />
                    @error('end_date')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center gap-2">
                <input wire:model="is_active" type="checkbox" id="ay_is_active"
                    class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 dark:border-neutral-600" />
                <label for="ay_is_active" class="text-sm text-gray-700 dark:text-neutral-300">
                    Set as active academic year
                </label>
            </div>
            <p class="text-xs text-amber-600 dark:text-amber-400">
                Setting this as active will deactivate all other academic years.
            </p>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" data-hs-overlay="#ay-modal"
                    class="py-2 px-4 text-sm font-medium rounded-lg border border-gray-200
                               text-gray-700 hover:bg-gray-100 dark:border-neutral-700 dark:text-neutral-400 dark:hover:bg-neutral-700">
                    Cancel
                </button>
                <flux:modal.close>
                    <flux:button variant="ghost">Cancel</flux:button>
                </flux:modal.close>
                <button wire:click="save"
                    class="py-2 px-4 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition-colors">
                    {{ $editingId ? 'Update' : 'Create' }}
                </button>
            </div>
        </div>
    </flux:modal>


    {{-- Semesters Modal --}}
    <flux:modal name="semester-modal" class="md:w-96">
        <div class="space-y-4">

            {{-- Semester list --}}
            @if ($semesters->count())
                <div class="space-y-2">
                    @foreach ($semesters as $sem)
                        <div
                            class="flex items-center justify-between p-3 border border-gray-200 rounded-lg dark:border-neutral-700">
                            <div>
                                <p class="text-sm font-medium text-gray-800 dark:text-white">{{ $sem->name }}</p>
                                <p class="text-xs text-gray-500 dark:text-neutral-400">
                                    {{ $sem->start_date->format('d M Y') }} — {{ $sem->end_date->format('d M Y') }}
                                </p>
                            </div>
                            <div class="flex items-center gap-2">
                                @if ($sem->is_active)
                                    <span
                                        class="text-xs bg-teal-100 text-teal-700 px-2 py-0.5 rounded-full dark:bg-teal-900/30 dark:text-teal-400">Active</span>
                                @endif
                                <button wire:click="openEditSemester({{ $sem->id }})"
                                    class="text-xs text-blue-600 hover:underline dark:text-blue-400">Edit</button>
                                <button wire:click="deleteSemester({{ $sem->id }})"
                                    wire:confirm="Delete this semester?"
                                    class="text-xs text-red-600 hover:underline dark:text-red-400">Delete</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500 dark:text-neutral-400 text-center py-4">No semesters yet.</p>
            @endif

            {{-- Divider --}}
            <div class="border-t border-gray-200 dark:border-neutral-700 pt-4">
                <p class="text-xs font-semibold text-gray-500 uppercase mb-3 dark:text-neutral-400">
                    {{ $semesterEditingId ? 'Edit Semester' : 'Add Semester' }}
                </p>
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">Name</label>
                        <input wire:model="semester_name" type="text" placeholder="e.g. Semester 1"
                            class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                                      focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                                      dark:border-neutral-700 dark:text-white" />
                        @error('semester_name')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">Start
                                Date</label>
                            <input wire:model="semester_start_date" type="date"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                                          focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                                          dark:border-neutral-700 dark:text-white" />
                            @error('semester_start_date')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">End
                                Date</label>
                            <input wire:model="semester_end_date" type="date"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                                          focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                                          dark:border-neutral-700 dark:text-white" />
                            @error('semester_end_date')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <input wire:model="semester_is_active" type="checkbox" id="sem_active"
                            class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" />
                        <label for="sem_active" class="text-sm text-gray-700 dark:text-neutral-300">Active
                            semester</label>
                    </div>
                    <div class="flex justify-end gap-2">
                        @if ($semesterEditingId)
                            <button wire:click="resetSemesterForm"
                                class="py-2 px-3 text-xs font-medium rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50">
                                Cancel Edit
                            </button>
                        @endif
                        <button wire:click="saveSemester"
                            class="py-2 px-4 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition-colors">
                            {{ $semesterEditingId ? 'Update Semester' : 'Add Semester' }}
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </flux:modal>

</div>
