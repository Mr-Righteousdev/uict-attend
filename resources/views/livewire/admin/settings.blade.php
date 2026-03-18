<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout :heading="__('System Settings')" :subheading="__('Configure institute details, active semester, and attendance defaults.')">

        {{-- Break out of the max-w-lg constraint the layout imposes --}}
        <div class="-mx-0 w-full max-w-none space-y-6">

            {{-- ── SECTION: Active Semester ── --}}
            <div class="bg-white border border-gray-200 rounded-xl dark:bg-zinc-800 dark:border-zinc-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 dark:border-zinc-700 bg-gray-50 dark:bg-zinc-700/50">
                    <h3 class="text-sm font-semibold text-gray-800 dark:text-white">Active Academic Period</h3>
                    <p class="text-xs text-gray-500 dark:text-zinc-400 mt-0.5">
                        Default year and semester for all new sessions, enrollments, and reports.
                    </p>
                </div>
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-zinc-300 mb-1.5">
                                Academic Year <span class="text-red-500">*</span>
                            </label>
                            <select wire:model.live="active_academic_year_id"
                                    class="block w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg
                                           bg-white dark:bg-zinc-900 dark:border-zinc-600 dark:text-white
                                           focus:ring-2 focus:ring-blue-500">
                                <option value="">Select year...</option>
                                @foreach($academicYears as $ay)
                                    <option value="{{ $ay->id }}">{{ $ay->name }}</option>
                                @endforeach
                            </select>
                            @error('active_academic_year_id')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-zinc-300 mb-1.5">
                                Semester <span class="text-red-500">*</span>
                            </label>
                            <select wire:model="active_semester_id"
                                    {{ !$active_academic_year_id ? 'disabled' : '' }}
                                    class="block w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg
                                           bg-white dark:bg-zinc-900 dark:border-zinc-600 dark:text-white
                                           focus:ring-2 focus:ring-blue-500 disabled:opacity-50">
                                <option value="">{{ $active_academic_year_id ? 'Select semester...' : 'Select year first' }}</option>
                                @foreach($availableSemesters as $sem)
                                    <option value="{{ $sem['id'] }}">{{ $sem['name'] }}</option>
                                @endforeach
                            </select>
                            @error('active_semester_id')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="p-3 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
                        <p class="text-xs text-amber-700 dark:text-amber-400">
                            Changing the active semester affects all coordinators immediately. New sessions created after this change will default to the new semester.
                        </p>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button wire:click="saveActiveSemester"
                                wire:loading.attr="disabled"
                                class="px-4 py-2 text-sm font-medium rounded-lg bg-blue-600 text-white
                                       hover:bg-blue-700 disabled:opacity-60 transition-colors">
                            <span wire:loading.remove wire:target="saveActiveSemester">Save Active Semester</span>
                            <span wire:loading wire:target="saveActiveSemester">Saving...</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- ── SECTION: Institute Details ── --}}
            <div class="bg-white border border-gray-200 rounded-xl dark:bg-zinc-800 dark:border-zinc-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 dark:border-zinc-700 bg-gray-50 dark:bg-zinc-700/50">
                    <h3 class="text-sm font-semibold text-gray-800 dark:text-white">Institute Details</h3>
                    <p class="text-xs text-gray-500 dark:text-zinc-400 mt-0.5">
                        Used in PDF report headers and export documents.
                    </p>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-zinc-300 mb-1.5">
                            Institute Name <span class="text-red-500">*</span>
                        </label>
                        <input wire:model="institute_name" type="text"
                               class="block w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg
                                      bg-white dark:bg-zinc-900 dark:border-zinc-600 dark:text-white
                                      focus:ring-2 focus:ring-blue-500" />
                        @error('institute_name')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-zinc-300 mb-1.5">Email</label>
                            <input wire:model="institute_email" type="email"
                                   class="block w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg
                                          bg-white dark:bg-zinc-900 dark:border-zinc-600 dark:text-white
                                          focus:ring-2 focus:ring-blue-500" />
                            @error('institute_email')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-zinc-300 mb-1.5">Phone</label>
                            <input wire:model="institute_phone" type="text"
                                   class="block w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg
                                          bg-white dark:bg-zinc-900 dark:border-zinc-600 dark:text-white
                                          focus:ring-2 focus:ring-blue-500" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-zinc-300 mb-1.5">Address</label>
                        <input wire:model="institute_address" type="text"
                               class="block w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg
                                      bg-white dark:bg-zinc-900 dark:border-zinc-600 dark:text-white
                                      focus:ring-2 focus:ring-blue-500" />
                    </div>

                    <div class="flex justify-end pt-2">
                        <button wire:click="saveInstituteDetails"
                                wire:loading.attr="disabled"
                                class="px-4 py-2 text-sm font-medium rounded-lg bg-blue-600 text-white
                                       hover:bg-blue-700 disabled:opacity-60 transition-colors">
                            <span wire:loading.remove wire:target="saveInstituteDetails">Save Details</span>
                            <span wire:loading wire:target="saveInstituteDetails">Saving...</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- ── SECTION: Logo ── --}}
            <div class="bg-white border border-gray-200 rounded-xl dark:bg-zinc-800 dark:border-zinc-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 dark:border-zinc-700 bg-gray-50 dark:bg-zinc-700/50">
                    <h3 class="text-sm font-semibold text-gray-800 dark:text-white">Institute Logo</h3>
                    <p class="text-xs text-gray-500 dark:text-zinc-400 mt-0.5">Appears in PDF report headers. PNG or JPG, max 2MB.</p>
                </div>
                <div class="p-6">
                    <div class="flex items-start gap-6">
                        <div class="shrink-0">
                            @if($currentLogoUrl)
                                <img src="{{ $currentLogoUrl }}" alt="Logo"
                                     class="w-24 h-16 object-contain border border-gray-200 dark:border-zinc-600 rounded-lg p-1 bg-white" />
                            @else
                                <div class="w-24 h-16 border-2 border-dashed border-gray-300 dark:border-zinc-600 rounded-lg
                                            flex items-center justify-center">
                                    <svg class="w-6 h-6 text-gray-300 dark:text-zinc-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                                    </svg>
                                </div>
                            @endif
                            <p class="text-xs text-gray-400 dark:text-zinc-500 mt-1 text-center">Current</p>
                        </div>

                        <div class="flex-1 space-y-3">
                            <input wire:model="logo" type="file" accept="image/*"
                                   class="block w-full text-sm text-gray-500 dark:text-zinc-400
                                          file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0
                                          file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700
                                          hover:file:bg-blue-100 dark:file:bg-blue-900/30 dark:file:text-blue-400" />
                            @error('logo')
                                <p class="text-xs text-red-500">{{ $message }}</p>
                            @enderror

                            @if($logo)
                                <div class="flex items-center gap-2 p-2 bg-teal-50 dark:bg-teal-900/20 rounded-lg border border-teal-200 dark:border-teal-800">
                                    <svg class="w-4 h-4 text-teal-600 dark:text-teal-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <p class="text-xs text-teal-700 dark:text-teal-400">File ready to upload</p>
                                </div>
                                <button wire:click="saveLogo"
                                        wire:loading.attr="disabled"
                                        class="px-4 py-2 text-sm font-medium rounded-lg bg-blue-600 text-white
                                               hover:bg-blue-700 disabled:opacity-60 transition-colors">
                                    <span wire:loading.remove wire:target="saveLogo">Upload Logo</span>
                                    <span wire:loading wire:target="saveLogo">Uploading...</span>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── SECTION: Attendance Defaults ── --}}
            <div class="bg-white border border-gray-200 rounded-xl dark:bg-zinc-800 dark:border-zinc-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 dark:border-zinc-700 bg-gray-50 dark:bg-zinc-700/50">
                    <h3 class="text-sm font-semibold text-gray-800 dark:text-white">Attendance Defaults</h3>
                    <p class="text-xs text-gray-500 dark:text-zinc-400 mt-0.5">Default values used across all reports.</p>
                </div>
                <div class="p-6 space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-zinc-300 mb-1.5">
                            Default Attendance Threshold (%)
                        </label>
                        <div class="flex items-center gap-4">
                            <input wire:model.live="default_threshold"
                                   type="range" min="50" max="100" step="5"
                                   class="w-48 accent-blue-600" />
                            <span class="text-lg font-bold text-blue-700 dark:text-blue-400 tabular-nums w-12">
                                {{ $default_threshold }}%
                            </span>
                        </div>
                        <p class="text-xs text-gray-400 dark:text-zinc-500 mt-1">
                            Reports default to showing students below this threshold.
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-zinc-300 mb-2">
                            "Late" counts as
                        </label>
                        <div class="flex gap-3">
                            @foreach(['present' => 'Present (counts toward attendance)', 'absent' => 'Absent (does not count)'] as $val => $label)
                                <label @class([
                                    'flex items-center gap-2.5 px-4 py-3 rounded-lg border-2 cursor-pointer transition-colors flex-1',
                                    'border-blue-500 bg-blue-50 dark:bg-blue-900/30' => $late_counts_as === $val,
                                    'border-gray-200 dark:border-zinc-600 hover:border-gray-300' => $late_counts_as !== $val,
                                ])>
                                    <input type="radio" wire:model="late_counts_as" value="{{ $val }}" class="sr-only" />
                                    <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0
                                                {{ $late_counts_as === $val ? 'border-blue-600' : 'border-gray-300 dark:border-zinc-500' }}">
                                        @if($late_counts_as === $val)
                                            <div class="w-2 h-2 rounded-full bg-blue-600"></div>
                                        @endif
                                    </div>
                                    <span @class([
                                        'text-sm',
                                        'font-medium text-blue-700 dark:text-blue-400' => $late_counts_as === $val,
                                        'text-gray-600 dark:text-zinc-400' => $late_counts_as !== $val,
                                    ])>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button wire:click="saveAttendanceDefaults"
                                wire:loading.attr="disabled"
                                class="px-4 py-2 text-sm font-medium rounded-lg bg-blue-600 text-white
                                       hover:bg-blue-700 disabled:opacity-60 transition-colors">
                            <span wire:loading.remove wire:target="saveAttendanceDefaults">Save Defaults</span>
                            <span wire:loading wire:target="saveAttendanceDefaults">Saving...</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- ── SECTION: System Maintenance ── --}}
            <div class="bg-white border border-gray-200 rounded-xl dark:bg-zinc-800 dark:border-zinc-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 dark:border-zinc-700 bg-gray-50 dark:bg-zinc-700/50">
                    <h3 class="text-sm font-semibold text-gray-800 dark:text-white">System Maintenance</h3>
                    <p class="text-xs text-gray-500 dark:text-zinc-400 mt-0.5">Utilities for keeping the system running cleanly.</p>
                </div>
                <div class="p-6">
                    <div class="flex items-center justify-between p-4 border border-gray-200 dark:border-zinc-600 rounded-lg">
                        <div>
                            <p class="text-sm font-medium text-gray-800 dark:text-white">Clear Application Cache</p>
                            <p class="text-xs text-gray-400 dark:text-zinc-500 mt-0.5">
                                Clears view cache, config cache, and all cached settings. Use after config changes.
                            </p>
                        </div>
                        <button wire:click="clearCache"
                                wire:confirm="Clear all application cache?"
                                wire:loading.attr="disabled"
                                class="shrink-0 ml-4 px-4 py-2 text-sm font-medium rounded-lg border border-gray-200
                                       dark:border-zinc-600 text-gray-700 dark:text-zinc-300
                                       hover:bg-gray-100 dark:hover:bg-zinc-700 disabled:opacity-60 transition-colors">
                            <span wire:loading.remove wire:target="clearCache">Clear Cache</span>
                            <span wire:loading wire:target="clearCache">Clearing...</span>
                        </button>
                    </div>
                </div>
            </div>

        </div>{{-- end space-y-6 --}}

    </x-settings.layout>
</section>
