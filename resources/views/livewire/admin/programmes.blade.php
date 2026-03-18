<div>

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Programmes</h2>
            <p class="text-sm text-gray-500 dark:text-neutral-400">Manage certificate and diploma programmes.</p>
        </div>
        <button wire:click="openCreate"
                class="py-2 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg
                       bg-blue-600 text-white hover:bg-blue-700 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Programme
        </button>
    </div>

    {{-- Filters --}}
    <div class="flex flex-wrap gap-3 mb-4">
        <input wire:model.live.debounce.300ms="search"
               type="text" placeholder="Search programmes..."
               class="py-2 px-3 border border-gray-200 rounded-lg text-sm w-full sm:w-64
                      focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                      dark:border-neutral-700 dark:text-neutral-400" />

        <select wire:model.live="filterDept"
                class="py-2 px-3 border border-gray-200 rounded-lg text-sm
                       focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                       dark:border-neutral-700 dark:text-neutral-400">
            <option value="">All Departments</option>
            @foreach($departments as $dept)
                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
            @endforeach
        </select>
    </div>

    {{-- Table --}}
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden dark:bg-neutral-800 dark:border-neutral-700">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
            <thead class="bg-gray-50 dark:bg-neutral-700">
                <tr>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Programme</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Department</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Level</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Duration</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Units</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Students</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Status</th>
                    <th class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                @forelse ($programmes as $prog)
                    <tr class="hover:bg-gray-50 dark:hover:bg-neutral-700/50">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-medium text-gray-800 dark:text-white">{{ $prog->name }}</span>
                                <span class="text-xs text-gray-400 dark:text-neutral-500">({{ $prog->code }})</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-neutral-400">
                            {{ $prog->department->name }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center py-1 px-2 rounded-md text-xs font-medium
                                         {{ $prog->level === 'diploma' ? 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400' : 'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-400' }}">
                                {{ ucfirst($prog->level) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-neutral-400">
                            {{ $prog->duration_years }} yr{{ $prog->duration_years > 1 ? 's' : '' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-neutral-400">
                            {{ $prog->course_units_count }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-neutral-400">
                            {{ $prog->students_count }}
                        </td>
                        <td class="px-6 py-4">
                            @if($prog->is_active)
                                <span class="inline-flex items-center gap-x-1 py-1 px-2 rounded-full text-xs font-medium bg-teal-100 text-teal-800 dark:bg-teal-900/30 dark:text-teal-400">
                                    <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span> Active
                                </span>
                            @else
                                <span class="inline-flex items-center gap-x-1 py-1 px-2 rounded-full text-xs font-medium bg-gray-100 text-gray-600 dark:bg-neutral-700 dark:text-neutral-400">
                                    Inactive
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-end">
                            <div class="flex justify-end gap-2">
                                <button wire:click="openEdit({{ $prog->id }})"
                                        class="py-1 px-2 text-xs font-medium rounded-lg border border-gray-200
                                               text-gray-700 hover:bg-gray-100 dark:border-neutral-700
                                               dark:text-neutral-400 dark:hover:bg-neutral-700 transition-colors">
                                    Edit
                                </button>
                                <button wire:click="delete({{ $prog->id }})"
                                        wire:confirm="Delete this programme?"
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
                        <td colspan="8" class="px-6 py-10 text-center text-sm text-gray-500 dark:text-neutral-400">
                            No programmes found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4 border-t border-gray-200 dark:border-neutral-700">
            {{ $programmes->links() }}
        </div>
    </div>

    {{-- Modal --}}


        <flux:modal name="prog-modal" class="md:w-96">

        <div class="space-y-4">
                <h3
                    class="font-semibold text-gray-800 dark:text-white text-sm">
                    {{ $editingId ? 'Edit Programme' : 'Add Programme' }}
                </h3>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                    Department <span class="text-red-500">*</span>
                </label>
                <select wire:model="department_id"
                        class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                               focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                               dark:border-neutral-700 dark:text-white">
                    <option value="0">Select department...</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                    @endforeach
                </select>
                @error('department_id') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                    Programme Name <span class="text-red-500">*</span>
                </label>
                <input wire:model="name" type="text" placeholder="e.g. Diploma in Software Engineering"
                       class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                              focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                              dark:border-neutral-700 dark:text-white" />
                @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                        Code <span class="text-red-500">*</span>
                    </label>
                    <input wire:model="code" type="text" placeholder="e.g. DSWE"
                           class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                                  focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                                  dark:border-neutral-700 dark:text-white uppercase" />
                    @error('code') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                        Level <span class="text-red-500">*</span>
                    </label>
                    <select wire:model="level"
                            class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                                   focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                                   dark:border-neutral-700 dark:text-white">
                        <option value="diploma">Diploma</option>
                        <option value="certificate">Certificate</option>
                    </select>
                    @error('level') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                    Duration (Years) <span class="text-red-500">*</span>
                </label>
                <select wire:model="duration_years"
                        class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                               focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                               dark:border-neutral-700 dark:text-white">
                    @foreach([1,2,3,4,5] as $y)
                        <option value="{{ $y }}">{{ $y }} Year{{ $y > 1 ? 's' : '' }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <input wire:model="is_active" type="checkbox" id="prog_active"
                       class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" />
                <label for="prog_active" class="text-sm text-gray-700 dark:text-neutral-300">Active programme</label>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" x-on:click="$flux.modal('prog-modal').close()"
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
    </flux:modal >

</div>
