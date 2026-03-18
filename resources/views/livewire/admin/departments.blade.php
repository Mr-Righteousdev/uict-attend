
<div>

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Departments</h2>
            <p class="text-sm text-gray-500 dark:text-neutral-400">Manage the institute's departments.</p>
        </div>
        <button wire:click="openCreate"
                class="py-2 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg
                       bg-blue-600 text-white hover:bg-blue-700 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Department
        </button>
    </div>

    {{-- Search --}}
    <div class="mb-4">
        <input wire:model.live.debounce.300ms="search"
               type="text" placeholder="Search departments..."
               class="py-2 px-3 block w-full sm:w-72 border border-gray-200 rounded-lg text-sm
                      focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                      dark:border-neutral-700 dark:text-neutral-400" />
    </div>

    {{-- Table --}}
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden dark:bg-neutral-800 dark:border-neutral-700">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
            <thead class="bg-gray-50 dark:bg-neutral-700">
                <tr>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Name</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Code</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Programmes</th>
                    <th class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                @forelse ($departments as $dept)
                    <tr class="hover:bg-gray-50 dark:hover:bg-neutral-700/50">
                        <td class="px-6 py-4 text-sm font-medium text-gray-800 dark:text-white">
                            {{ $dept->name }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center py-1 px-2 rounded-md text-xs font-medium
                                         bg-gray-100 text-gray-700 dark:bg-neutral-700 dark:text-neutral-300">
                                {{ $dept->code }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-neutral-400">
                            {{ $dept->programmes_count }}
                        </td>
                        <td class="px-6 py-4 text-end">
                            <div class="flex justify-end gap-2">
                                <button wire:click="openEdit({{ $dept->id }})"
                                        class="py-1 px-2 text-xs font-medium rounded-lg border border-gray-200
                                               text-gray-700 hover:bg-gray-100 dark:border-neutral-700
                                               dark:text-neutral-400 dark:hover:bg-neutral-700 transition-colors">
                                    Edit
                                </button>
                                <button wire:click="delete({{ $dept->id }})"
                                        wire:confirm="Delete this department?"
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
                        <td colspan="4" class="px-6 py-10 text-center text-sm text-gray-500 dark:text-neutral-400">
                            No departments yet. Add one to get started.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4 border-t border-gray-200 dark:border-neutral-700">
            {{ $departments->links() }}
        </div>
    </div>

    {{-- Modal --}}

        <flux:modal name="dept-modal" class="md:w-96">

        <div class="space-y-4">
                <h3
                    class="font-semibold text-gray-800 dark:text-white text-sm">
                    {{ $editingId ? 'Edit Department' : 'Add Department' }}
                </h3>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                    Name <span class="text-red-500">*</span>
                </label>
                <input wire:model="name" type="text" placeholder="e.g. ICT & Engineering"
                       class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                              focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                              dark:border-neutral-700 dark:text-white" />
                @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                    Code <span class="text-red-500">*</span>
                </label>
                <input wire:model="code" type="text" placeholder="e.g. ICT"
                       class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                              focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                              dark:border-neutral-700 dark:text-white uppercase" />
                @error('code') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button"  x-on:click="$flux.modal('dept-modal').close()"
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

