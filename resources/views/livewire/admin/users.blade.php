<div>

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Users</h2>
            <p class="text-sm text-gray-500 dark:text-neutral-400">Manage coordinator and registrar accounts.</p>
        </div>
        <button wire:click="openCreate"
                class="py-2 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg
                       bg-blue-600 text-white hover:bg-blue-700 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Add User
        </button>
    </div>

    {{-- Filters --}}
    <div class="flex flex-wrap gap-3 mb-4">
        <input wire:model.live.debounce.300ms="search"
               type="text" placeholder="Search by name or email..."
               class="py-2 px-3 border border-gray-200 rounded-lg text-sm w-full sm:w-72
                      focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                      dark:border-neutral-700 dark:text-neutral-400" />

        <select wire:model.live="filterRole"
                class="py-2 px-3 border border-gray-200 rounded-lg text-sm
                       focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                       dark:border-neutral-700 dark:text-neutral-400">
            <option value="">All Roles</option>
            <option value="coordinator">Coordinator</option>
            <option value="registrar">Registrar</option>
            <option value="super_admin">Super Admin</option>
        </select>
    </div>

    {{-- Table --}}
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden dark:bg-neutral-800 dark:border-neutral-700">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
            <thead class="bg-gray-50 dark:bg-neutral-700">
                <tr>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">User</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Role</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400 hidden md:table-cell">Programmes</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Status</th>
                    <th class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                @forelse($users as $user)
                    @php $userRole = $user->getRoleNames()->first(); @endphp
                    <tr class="hover:bg-gray-50 dark:hover:bg-neutral-700/50 transition-colors">

                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-blue-100 dark:bg-blue-900/40
                                            flex items-center justify-center shrink-0">
                                    <span class="text-xs font-bold text-blue-700 dark:text-blue-400">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-800 dark:text-white flex items-center gap-2">
                                        {{ $user->name }}
                                        @if($user->id === auth()->id())
                                            <span class="text-xs text-gray-400 dark:text-neutral-500">(you)</span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-gray-400 dark:text-neutral-500">{{ $user->email }}</p>
                                </div>
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            @php
                                $roleColors = [
                                    'super_admin' => 'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-400',
                                    'registrar'   => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400',
                                    'coordinator' => 'bg-teal-100 text-teal-700 dark:bg-teal-900/30 dark:text-teal-400',
                                ];
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                         {{ $roleColors[$userRole] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ ucfirst(str_replace('_', ' ', $userRole ?? '—')) }}
                            </span>
                        </td>

                        <td class="px-6 py-4 hidden md:table-cell">
                            @if($user->programmes->isNotEmpty())
                                <div class="flex flex-wrap gap-1">
                                    @foreach($user->programmes as $prog)
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium
                                                     bg-gray-100 text-gray-700 dark:bg-neutral-700 dark:text-neutral-300">
                                            {{ $prog->code }}
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-xs text-gray-400 dark:text-neutral-500">
                                    {{ $userRole === 'coordinator' ? 'None assigned' : '—' }}
                                </span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            @if($user->is_active ?? true)
                                <span class="inline-flex items-center gap-x-1 py-1 px-2 rounded-full text-xs font-medium
                                             bg-teal-100 text-teal-800 dark:bg-teal-900/30 dark:text-teal-400">
                                    <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span> Active
                                </span>
                            @else
                                <span class="inline-flex items-center gap-x-1 py-1 px-2 rounded-full text-xs font-medium
                                             bg-gray-100 text-gray-600 dark:bg-neutral-700 dark:text-neutral-400">
                                    Inactive
                                </span>
                            @endif
                        </td>

                        <td class="px-6 py-4 text-end">
                            <div class="flex justify-end gap-2">
                                <button wire:click="openResetPassword({{ $user->id }})"
                                        class="py-1 px-2 text-xs font-medium rounded-lg border border-gray-200
                                               text-gray-700 hover:bg-gray-100 dark:border-neutral-700
                                               dark:text-neutral-400 dark:hover:bg-neutral-700 transition-colors">
                                    Reset PW
                                </button>
                                <button wire:click="openEdit({{ $user->id }})"
                                        class="py-1 px-2 text-xs font-medium rounded-lg border border-gray-200
                                               text-gray-700 hover:bg-gray-100 dark:border-neutral-700
                                               dark:text-neutral-400 dark:hover:bg-neutral-700 transition-colors">
                                    Edit
                                </button>
                                @if($user->id !== auth()->id())
                                    <button wire:click="toggleActive({{ $user->id }})"
                                            class="py-1 px-2 text-xs font-medium rounded-lg border
                                                   {{ ($user->is_active ?? true)
                                                        ? 'border-amber-200 text-amber-600 hover:bg-amber-50 dark:border-amber-800 dark:text-amber-400'
                                                        : 'border-teal-200 text-teal-600 hover:bg-teal-50 dark:border-teal-800 dark:text-teal-400' }}
                                                   transition-colors">
                                        {{ ($user->is_active ?? true) ? 'Deactivate' : 'Activate' }}
                                    </button>
                                    <button wire:click="delete({{ $user->id }})"
                                            wire:confirm="Delete this user? This cannot be undone."
                                            class="py-1 px-2 text-xs font-medium rounded-lg border border-red-200
                                                   text-red-600 hover:bg-red-50 dark:border-red-800
                                                   dark:text-red-400 dark:hover:bg-red-900/20 transition-colors">
                                        Delete
                                    </button>
                                @endif
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-neutral-400">
                            No users found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4 border-t border-gray-200 dark:border-neutral-700">
            {{ $users->links() }}
        </div>
    </div>

    {{-- ── Create / Edit Modal ── --}}
    <flux:modal name="user-modal" class="w-full max-w-2xl">
        <div class="space-y-5 p-1">

            <div>
                <h3 class="text-sm font-semibold text-gray-800 dark:text-white">
                    {{ $editingId ? 'Edit User' : 'Add User' }}
                </h3>
                <p class="text-xs text-gray-500 dark:text-neutral-400 mt-0.5">
                    {{ $editingId ? 'Update account details and programme assignments.' : 'Create a new coordinator or admin account.' }}
                </p>
            </div>

            {{-- Name + Email --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1.5">
                        Full Name <span class="text-red-500">*</span>
                    </label>
                    <input wire:model="name" type="text" placeholder="e.g. Sarah Nakayima"
                           class="block w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg
                                  bg-white dark:bg-neutral-900 dark:border-neutral-700 dark:text-white
                                  focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
                    @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1.5">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input wire:model="email" type="email" placeholder="user@uict.ac.ug"
                           class="block w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg
                                  bg-white dark:bg-neutral-900 dark:border-neutral-700 dark:text-white
                                  focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
                    @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Role --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1.5">
                    Role <span class="text-red-500">*</span>
                </label>
                <div class="grid grid-cols-3 gap-3">
                    @foreach(['coordinator' => 'Coordinator', 'registrar' => 'Registrar', 'super_admin' => 'Super Admin'] as $val => $label)
                        <label @class([
                            'flex flex-col gap-1 p-3 rounded-lg border-2 cursor-pointer transition-colors',
                            'border-blue-500 bg-blue-50 dark:bg-blue-900/30' => $role === $val,
                            'border-gray-200 dark:border-neutral-700 hover:border-gray-300' => $role !== $val,
                        ])>
                            <input type="radio" wire:model.live="role" value="{{ $val }}" class="sr-only" />
                            <span @class([
                                'text-sm font-medium',
                                'text-blue-700 dark:text-blue-400' => $role === $val,
                                'text-gray-700 dark:text-neutral-300' => $role !== $val,
                            ])>{{ $label }}</span>
                            <span class="text-xs text-gray-400 dark:text-neutral-500">
                                @if($val === 'coordinator') Records sessions & marks attendance
                                @elseif($val === 'registrar') Manages master data & reports
                                @else Full system access
                                @endif
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('role') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Programme assignment — only for coordinators --}}
            @if($role === 'coordinator')
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1.5">
                        Assigned Programmes
                    </label>
                    <p class="text-xs text-gray-400 dark:text-neutral-500 mb-3">
                        Select all programmes this coordinator will manage. They can only record sessions for these.
                    </p>

                    @if($programmes->isEmpty())
                        <p class="text-xs text-amber-600 dark:text-amber-400">
                            No active programmes found. Add programmes first.
                        </p>
                    @else
                        <div class="space-y-3 max-h-64 overflow-y-auto pr-1">
                            @foreach($programmes as $deptId => $deptProgrammes)
                                <div>
                                    <p class="text-xs font-semibold text-gray-400 dark:text-neutral-500 uppercase tracking-wide mb-1.5">
                                        {{ $departments[$deptId]?->name ?? 'Department' }}
                                    </p>
                                    <div class="space-y-1.5">
                                        @foreach($deptProgrammes as $prog)
                                            <label class="flex items-center gap-3 px-3 py-2.5 rounded-lg border
                                                          cursor-pointer transition-colors
                                                          {{ in_array($prog->id, $assignedProgrammeIds)
                                                              ? 'border-blue-300 bg-blue-50 dark:border-blue-700 dark:bg-blue-900/20'
                                                              : 'border-gray-200 dark:border-neutral-700 hover:bg-gray-50 dark:hover:bg-neutral-700/50' }}">
                                                <input type="checkbox"
                                                       value="{{ $prog->id }}"
                                                       wire:model.live="assignedProgrammeIds"
                                                       class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" />
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-sm font-medium text-gray-800 dark:text-white truncate">
                                                        {{ $prog->name }}
                                                    </p>
                                                </div>
                                                <span class="text-xs font-bold text-blue-600 dark:text-blue-400
                                                             bg-blue-50 dark:bg-blue-900/30 px-1.5 py-0.5 rounded shrink-0">
                                                    {{ $prog->code }}
                                                </span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if(!empty($assignedProgrammeIds))
                            <p class="text-xs text-teal-600 dark:text-teal-400 mt-2">
                                {{ count($assignedProgrammeIds) }} programme{{ count($assignedProgrammeIds) !== 1 ? 's' : '' }} selected
                            </p>
                        @endif
                    @endif
                </div>
            @endif

            {{-- Password --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1 border-t border-gray-100 dark:border-neutral-700">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1.5">
                        Password {{ $editingId ? '' : '*' }}
                    </label>
                    @if($editingId)
                        <p class="text-xs text-gray-400 dark:text-neutral-500 mb-1.5">
                            Leave blank to keep existing password.
                        </p>
                    @endif
                    <input wire:model="password" type="password"
                           placeholder="{{ $editingId ? 'Leave blank to keep current' : 'Min. 8 characters' }}"
                           class="block w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg
                                  bg-white dark:bg-neutral-900 dark:border-neutral-700 dark:text-white
                                  focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
                    @error('password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1.5">
                        Confirm Password {{ $editingId ? '' : '*' }}
                    </label>
                    @if($editingId)
                        <p class="text-xs text-gray-400 dark:text-neutral-500 mb-1.5">&nbsp;</p>
                    @endif
                    <input wire:model="password_confirmation" type="password" placeholder="Repeat password"
                           class="block w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg
                                  bg-white dark:bg-neutral-900 dark:border-neutral-700 dark:text-white
                                  focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex justify-end gap-3 pt-2">
                <flux:modal.close>
                    <button type="button"
                            class="py-2 px-4 text-sm font-medium rounded-lg border border-gray-200
                                   text-gray-700 hover:bg-gray-100 dark:border-neutral-700
                                   dark:text-neutral-400 dark:hover:bg-neutral-700">
                        Cancel
                    </button>
                </flux:modal.close>
                <button wire:click="save"
                        wire:loading.attr="disabled"
                        class="py-2 px-4 text-sm font-medium rounded-lg bg-blue-600 text-white
                               hover:bg-blue-700 disabled:opacity-60 transition-colors">
                    <span wire:loading.remove wire:target="save">
                        {{ $editingId ? 'Update User' : 'Create User' }}
                    </span>
                    <span wire:loading wire:target="save">Saving...</span>
                </button>
            </div>

        </div>
    </flux:modal>

    {{-- ── Reset Password Modal ── --}}
    <flux:modal name="reset-modal" class="w-full max-w-md">
        <div class="space-y-4 p-1">

            <div>
                <h3 class="text-sm font-semibold text-gray-800 dark:text-white">Reset Password</h3>
                <p class="text-xs text-gray-500 dark:text-neutral-400 mt-0.5">
                    Set a new temporary password for this user.
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1.5">
                    New Password <span class="text-red-500">*</span>
                </label>
                <input wire:model="newPassword" type="password" placeholder="Min. 8 characters"
                       class="block w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg
                              bg-white dark:bg-neutral-900 dark:border-neutral-700 dark:text-white
                              focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
                @error('newPassword') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1.5">
                    Confirm New Password <span class="text-red-500">*</span>
                </label>
                <input wire:model="newPassword_confirmation" type="password" placeholder="Repeat password"
                       class="block w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg
                              bg-white dark:bg-neutral-900 dark:border-neutral-700 dark:text-white
                              focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <flux:modal.close>
                    <button type="button"
                            class="py-2 px-4 text-sm font-medium rounded-lg border border-gray-200
                                   text-gray-700 hover:bg-gray-100 dark:border-neutral-700
                                   dark:text-neutral-400 dark:hover:bg-neutral-700">
                        Cancel
                    </button>
                </flux:modal.close>
                <button wire:click="saveNewPassword"
                        wire:loading.attr="disabled"
                        class="py-2 px-4 text-sm font-medium rounded-lg bg-blue-600 text-white
                               hover:bg-blue-700 disabled:opacity-60 transition-colors">
                    <span wire:loading.remove wire:target="saveNewPassword">Update Password</span>
                    <span wire:loading wire:target="saveNewPassword">Saving...</span>
                </button>
            </div>

        </div>
    </flux:modal>

</div>
