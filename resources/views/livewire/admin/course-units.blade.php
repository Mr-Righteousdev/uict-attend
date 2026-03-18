<div>

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Course Units</h2>
            <p class="text-sm text-gray-500 dark:text-neutral-400">Manage course units across all programmes.</p>
        </div>
        <button wire:click="openCreate"
                class="py-2 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg
                       bg-blue-600 text-white hover:bg-blue-700 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Course Unit
        </button>
    </div>

    {{-- Filters --}}
    <div class="flex flex-wrap gap-3 mb-4">
        <input wire:model.live.debounce.300ms="search"
               type="text" placeholder="Search by name or code..."
               class="py-2 px-3 border border-gray-200 rounded-lg text-sm w-full sm:w-64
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
    </div>

    {{-- Table --}}
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden dark:bg-neutral-800 dark:border-neutral-700">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
            <thead class="bg-gray-50 dark:bg-neutral-700">
                <tr>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Unit</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Programme</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Year / Sem</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Credits</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Enrollments</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Flags</th>
                    <th class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                @forelse ($units as $unit)
                    <tr class="hover:bg-gray-50 dark:hover:bg-neutral-700/50">
                        <td class="px-6 py-4">
                            <div>
                                <p class="text-sm font-medium text-gray-800 dark:text-white">{{ $unit->name }}</p>
                                <p class="text-xs text-gray-400 dark:text-neutral-500">{{ $unit->code }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-neutral-400">
                            {{ $unit->programme->code }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-neutral-400">
                            Y{{ $unit->year_of_study }} / S{{ $unit->semester_number }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-neutral-400">
                            {{ $unit->credit_units }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-neutral-400">
                            {{ $unit->enrollments_count }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex gap-1 flex-wrap">
                                @if($unit->is_cross_cutting)
                                    <span class="inline-flex items-center py-0.5 px-2 rounded-full text-xs font-medium
                                                 bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400">
                                        Cross-cutting
                                    </span>
                                @endif
                                @if(!$unit->is_active)
                                    <span class="inline-flex items-center py-0.5 px-2 rounded-full text-xs font-medium
                                                 bg-gray-100 text-gray-500 dark:bg-neutral-700 dark:text-neutral-400">
                                        Inactive
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 text-end">
                            <div class="flex justify-end gap-2">
                                @if($unit->is_cross_cutting)
                                    <button wire:click="openCrossLinks({{ $unit->id }})"
                                            class="py-1 px-2 text-xs font-medium rounded-lg border border-amber-200
                                                   text-amber-700 hover:bg-amber-50 dark:border-amber-800
                                                   dark:text-amber-400 dark:hover:bg-amber-900/20 transition-colors">
                                        Links
                                    </button>
                                @endif
                                <button wire:click="openEdit({{ $unit->id }})"
                                        class="py-1 px-2 text-xs font-medium rounded-lg border border-gray-200
                                               text-gray-700 hover:bg-gray-100 dark:border-neutral-700
                                               dark:text-neutral-400 dark:hover:bg-neutral-700 transition-colors">
                                    Edit
                                </button>
                                <button wire:click="delete({{ $unit->id }})"
                                        wire:confirm="Delete this course unit?"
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
                            No course units found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4 border-t border-gray-200 dark:border-neutral-700">
            {{ $units->links() }}
        </div>
    </div>

    {{-- Create / Edit Modal --}}
    <flux:modal name="cu-modal">

        <div class="space-y-4">
                <h3
                    class="font-semibold text-gray-800 dark:text-white text-sm">
                    {{ $editingId ? 'Edit Course Unit' : 'Add Course Unit' }}
                </h3>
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

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                    Unit Name <span class="text-red-500">*</span>
                </label>
                <input wire:model="name" type="text" placeholder="e.g. Introduction to Programming"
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
                    <input wire:model="code" type="text" placeholder="e.g. CSC101"
                           class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                                  focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                                  dark:border-neutral-700 dark:text-white uppercase" />
                    @error('code') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                        Credit Units <span class="text-red-500">*</span>
                    </label>
                    <input wire:model="credit_units" type="number" min="1" max="10"
                           class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                                  focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                                  dark:border-neutral-700 dark:text-white" />
                    @error('credit_units') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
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
                        Semester <span class="text-red-500">*</span>
                    </label>
                    <select wire:model="semester_number"
                            class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                                   focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                                   dark:border-neutral-700 dark:text-white">
                        <option value="1">Semester 1</option>
                        <option value="2">Semester 2</option>
                    </select>
                </div>
            </div>

            <div class="flex flex-col gap-2 pt-1">
                <div class="flex items-center gap-2">
                    <input wire:model="is_cross_cutting" type="checkbox" id="cu_cross"
                           class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" />
                    <label for="cu_cross" class="text-sm text-gray-700 dark:text-neutral-300">
                        Cross-cutting unit <span class="text-gray-400 text-xs">(spans multiple programmes)</span>
                    </label>
                </div>
                <div class="flex items-center gap-2">
                    <input wire:model="is_active" type="checkbox" id="cu_active"
                           class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" />
                    <label for="cu_active" class="text-sm text-gray-700 dark:text-neutral-300">Active</label>
                </div>
            </div>

            @if($is_cross_cutting)
                <div class="p-3 bg-amber-50 border border-amber-200 rounded-lg dark:bg-amber-900/20 dark:border-amber-800">
                    <p class="text-xs text-amber-700 dark:text-amber-400">
                        After saving, use the <strong>Links</strong> button on the table to assign this unit to additional programmes.
                    </p>
                </div>
            @endif

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" x-on:click="$flux.modal('cu-modal').close()"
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

    {{-- Cross-cutting Links Modal --}}
    <flux:modal name="cross-modal" size="md">
        <div class="space-y-4">
            <h3
                    class="font-semibold text-gray-800 dark:text-white text-sm">
                    {{ "'Cross-cutting Links — ' . $managingCrossUnitName" }}
                </h3>
            <p class="text-sm text-gray-500 dark:text-neutral-400">
                Select the additional programmes this unit should be available to.
                The unit's own programme is always included and cannot be deselected.
            </p>

            <div class="space-y-2 max-h-72 overflow-y-auto pr-1">
                @foreach($allProgrammes as $prog)
                    @php
                        $isOwn = $managingCrossUnitId &&
                            \App\Models\CourseUnit::find($managingCrossUnitId)?->programme_id === $prog->id;
                    @endphp
                    <label class="flex items-center gap-3 p-2 rounded-lg border border-gray-200
                                  dark:border-neutral-700 cursor-pointer
                                  {{ $isOwn ? 'opacity-50 cursor-not-allowed' : 'hover:bg-gray-50 dark:hover:bg-neutral-700/50' }}">
                        <input type="checkbox"
                               value="{{ $prog->id }}"
                               wire:model="newCrossLinks"
                               {{ $isOwn ? 'disabled checked' : '' }}
                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" />
                        <div>
                            <p class="text-sm font-medium text-gray-800 dark:text-white">{{ $prog->name }}</p>
                            <p class="text-xs text-gray-400 dark:text-neutral-500">{{ $prog->code }} &middot; {{ ucfirst($prog->level) }}</p>
                        </div>
                        @if($isOwn)
                            <span class="ml-auto text-xs text-gray-400 dark:text-neutral-500">Own programme</span>
                        @endif
                    </label>
                @endforeach
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" x-on:click="$flux.modal('cross-modal').close()"
                        class="py-2 px-4 text-sm font-medium rounded-lg border border-gray-200
                               text-gray-700 hover:bg-gray-100 dark:border-neutral-700
                               dark:text-neutral-400 dark:hover:bg-neutral-700">
                    Cancel
                </button>
                <button wire:click="saveCrossLinks"
                        class="py-2 px-4 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition-colors">
                    Save Links
                </button>
            </div>
        </div>
    </flux:modal>

</div>
