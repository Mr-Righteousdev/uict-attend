<div>

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Enrollments</h2>
            <p class="text-sm text-gray-500 dark:text-neutral-400">Manage student-to-unit enrollments individually or in bulk.</p>
        </div>
        <div class="flex gap-2">
            <button wire:click="openBulk"
                    class="py-2 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg
                           border border-blue-600 text-blue-600 hover:bg-blue-50
                           dark:border-blue-500 dark:text-blue-400 dark:hover:bg-blue-900/20 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Bulk Enroll
            </button>
            <button wire:click="openCreate"
                    class="py-2 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg
                           bg-blue-600 text-white hover:bg-blue-700 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Enrollment
            </button>
        </div>
    </div>

    {{-- Filters --}}
    <div class="flex flex-wrap gap-3 mb-4">
        <input wire:model.live.debounce.300ms="search"
               type="text" placeholder="Search student name or reg. no..."
               class="py-2 px-3 border border-gray-200 rounded-lg text-sm w-full sm:w-64
                      focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                      dark:border-neutral-700 dark:text-neutral-400" />

        <select wire:model.live="filterAcYear"
                class="py-2 px-3 border border-gray-200 rounded-lg text-sm
                       focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                       dark:border-neutral-700 dark:text-neutral-400">
            <option value="">All Academic Years</option>
            @foreach($academicYears as $ay)
                <option value="{{ $ay->id }}">{{ $ay->name }}</option>
            @endforeach
        </select>

        @if($filterAcYear)
            <select wire:model.live="filterSemester"
                    class="py-2 px-3 border border-gray-200 rounded-lg text-sm
                           focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                           dark:border-neutral-700 dark:text-neutral-400">
                <option value="">All Semesters</option>
                @foreach($filterSemesters as $sem)
                    <option value="{{ $sem->id }}">{{ $sem->name }}</option>
                @endforeach
            </select>
        @endif

        <select wire:model.live="filterProgramme"
                class="py-2 px-3 border border-gray-200 rounded-lg text-sm
                       focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                       dark:border-neutral-700 dark:text-neutral-400">
            <option value="">All Programmes</option>
            @foreach($programmes as $prog)
                <option value="{{ $prog->id }}">{{ $prog->code }}</option>
            @endforeach
        </select>

        @if($filterProgramme && count($availableUnitsForFilter))
            <select wire:model.live="filterUnit"
                    class="py-2 px-3 border border-gray-200 rounded-lg text-sm
                           focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                           dark:border-neutral-700 dark:text-neutral-400">
                <option value="">All Units</option>
                @foreach($availableUnitsForFilter as $unit)
                    <option value="{{ $unit['id'] }}">{{ $unit['name'] }}</option>
                @endforeach
            </select>
        @endif

        <select wire:model.live="filterType"
                class="py-2 px-3 border border-gray-200 rounded-lg text-sm
                       focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                       dark:border-neutral-700 dark:text-neutral-400">
            <option value="">All Types</option>
            @foreach(['regular','retake','deferral','cross_cutting'] as $t)
                <option value="{{ $t }}">{{ ucfirst(str_replace('_', '-', $t)) }}</option>
            @endforeach
        </select>
    </div>

    {{-- Table --}}
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden dark:bg-neutral-800 dark:border-neutral-700">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
            <thead class="bg-gray-50 dark:bg-neutral-700">
                <tr>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Student</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Course Unit</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Period</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Type</th>
                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Added By</th>
                    <th class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                @forelse ($enrollments as $enrollment)
                    <tr class="hover:bg-gray-50 dark:hover:bg-neutral-700/50">
                        <td class="px-6 py-4">
                            <div>
                                <p class="text-sm font-medium text-gray-800 dark:text-white">
                                    {{ $enrollment->student->name }}
                                </p>
                                <p class="text-xs text-gray-400 dark:text-neutral-500">
                                    {{ $enrollment->student->registration_number }}
                                </p>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div>
                                <p class="text-sm text-gray-700 dark:text-neutral-300">
                                    {{ $enrollment->courseUnit->name }}
                                </p>
                                <p class="text-xs text-gray-400 dark:text-neutral-500">
                                    {{ $enrollment->courseUnit->programme->code }}
                                    &middot; {{ $enrollment->courseUnit->code }}
                                </p>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-neutral-400">
                            {{ $enrollment->academicYear->name }}<br>
                            <span class="text-xs">{{ $enrollment->semester->name }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $typeColors = [
                                    'regular'       => 'bg-teal-100 text-teal-700 dark:bg-teal-900/30 dark:text-teal-400',
                                    'retake'        => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
                                    'deferral'      => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
                                    'cross_cutting' => 'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-400',
                                ];
                            @endphp
                            <span class="inline-flex items-center py-1 px-2 rounded-full text-xs font-medium {{ $typeColors[$enrollment->enrollment_type] ?? '' }}">
                                {{ ucfirst(str_replace('_', '-', $enrollment->enrollment_type)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-neutral-400">
                            {{ $enrollment->addedBy->name }}
                        </td>
                        <td class="px-6 py-4 text-end">
                            <div class="flex justify-end gap-2">
                                <button wire:click="openEdit({{ $enrollment->id }})"
                                        class="py-1 px-2 text-xs font-medium rounded-lg border border-gray-200
                                               text-gray-700 hover:bg-gray-100 dark:border-neutral-700
                                               dark:text-neutral-400 dark:hover:bg-neutral-700 transition-colors">
                                    Edit
                                </button>
                                <button wire:click="delete({{ $enrollment->id }})"
                                        wire:confirm="Remove this enrollment?"
                                        class="py-1 px-2 text-xs font-medium rounded-lg border border-red-200
                                               text-red-600 hover:bg-red-50 dark:border-red-800
                                               dark:text-red-400 dark:hover:bg-red-900/20 transition-colors">
                                    Remove
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500 dark:text-neutral-400">
                            No enrollments found. Use <strong>Bulk Enroll</strong> to get started.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4 border-t border-gray-200 dark:border-neutral-700">
            {{ $enrollments->links() }}
        </div>
    </div>

    {{-- Single Enrollment Modal --}}
    <flux:modal name="enroll-modal" size="lg">
        <div class="space-y-4">

            <h3
                    class="font-semibold text-gray-800 dark:text-white text-sm">
                    {{ $editingId ? 'Edit Enrollment' : 'Add Enrollment' }}
                </h3>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                    Student <span class="text-red-500">*</span>
                </label>
                <select wire:model="student_id"
                        class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                               focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                               dark:border-neutral-700 dark:text-white">
                    <option value="0">Select student...</option>
                    @foreach($allStudents as $student)
                        <option value="{{ $student->id }}">
                            {{ $student->name }} ({{ $student->registration_number }})
                        </option>
                    @endforeach
                </select>
                @error('student_id') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                    Course Unit <span class="text-red-500">*</span>
                </label>
                <select wire:model="course_unit_id"
                        class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                               focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                               dark:border-neutral-700 dark:text-white">
                    <option value="0">Select unit...</option>
                    @foreach($allUnits as $unit)
                        <option value="{{ $unit->id }}">
                            {{ $unit->name }} — {{ $unit->programme->code }} ({{ $unit->code }})
                        </option>
                    @endforeach
                </select>
                @error('course_unit_id') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                        Academic Year <span class="text-red-500">*</span>
                    </label>
                    <select wire:model.live="academic_year_id"
                            class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                                   focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                                   dark:border-neutral-700 dark:text-white">
                        <option value="0">Select year...</option>
                        @foreach($academicYears as $ay)
                            <option value="{{ $ay->id }}">{{ $ay->name }}</option>
                        @endforeach
                    </select>
                    @error('academic_year_id') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                        Semester <span class="text-red-500">*</span>
                    </label>
                    <select wire:model="semester_id"
                            class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                                   focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                                   dark:border-neutral-700 dark:text-white"
                            {{ !$academic_year_id ? 'disabled' : '' }}>
                        <option value="0">{{ $academic_year_id ? 'Select semester...' : 'Select year first' }}</option>
                        @foreach($availableSemesters as $sem)
                            <option value="{{ $sem['id'] }}">{{ $sem['name'] }}</option>
                        @endforeach
                    </select>
                    @error('semester_id') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                    Enrollment Type <span class="text-red-500">*</span>
                </label>
                <select wire:model="enrollment_type"
                        class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                               focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                               dark:border-neutral-700 dark:text-white">
                    <option value="regular">Regular</option>
                    <option value="retake">Retake</option>
                    <option value="deferral">Deferral</option>
                    <option value="cross_cutting">Cross-cutting</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">Notes</label>
                <textarea wire:model="notes" rows="2"
                          placeholder="e.g. Retake from 2023/2024 Semester 2"
                          class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                                 focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                                 dark:border-neutral-700 dark:text-white resize-none"></textarea>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" x-on:click="$flux.modal('enroll-modal').close()"
                        class="py-2 px-4 text-sm font-medium rounded-lg border border-gray-200
                               text-gray-700 hover:bg-gray-100 dark:border-neutral-700
                               dark:text-neutral-400 dark:hover:bg-neutral-700">
                    Cancel
                </button>
                <button wire:click="save"
                        class="py-2 px-4 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition-colors">
                    {{ $editingId ? 'Update' : 'Enroll' }}
                </button>
            </div>
        </div>
    </flux:modal>

    {{-- Bulk Enrollment Modal --}}
    <flux:modal name="bulk-modal" size="lg">
        <div class="space-y-4">

            <h3
                    class="font-semibold text-gray-800 dark:text-white text-sm">
                    Bulk Enroll Students
                </h3>

            @if(!$bulkPreviewing)
                <p class="text-sm text-gray-500 dark:text-neutral-400">
                    Select a programme, year of study, and semester. The system will auto-enroll
                    all active students in that cohort into all matching course units.
                </p>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                            Programme <span class="text-red-500">*</span>
                        </label>
                        <select wire:model="bulk_programme_id"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                                       focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                                       dark:border-neutral-700 dark:text-white">
                            <option value="0">Select programme...</option>
                            @foreach($programmes as $prog)
                                <option value="{{ $prog->id }}">{{ $prog->name }} ({{ $prog->code }})</option>
                            @endforeach
                        </select>
                        @error('bulk_programme_id') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                            Year of Study <span class="text-red-500">*</span>
                        </label>
                        <select wire:model="bulk_year_of_study"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                                       focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                                       dark:border-neutral-700 dark:text-white">
                            @foreach([1,2,3,4,5] as $y)
                                <option value="{{ $y }}">Year {{ $y }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                            Academic Year <span class="text-red-500">*</span>
                        </label>
                        <select wire:model.live="bulk_academic_year_id"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                                       focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                                       dark:border-neutral-700 dark:text-white">
                            <option value="0">Select year...</option>
                            @foreach($academicYears as $ay)
                                <option value="{{ $ay->id }}">{{ $ay->name }}</option>
                            @endforeach
                        </select>
                        @error('bulk_academic_year_id') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                            Semester <span class="text-red-500">*</span>
                        </label>
                        <select wire:model="bulk_semester_id"
                                class="py-2 px-3 block w-full border border-gray-200 rounded-lg text-sm
                                       focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-800
                                       dark:border-neutral-700 dark:text-white"
                                {{ !$bulk_academic_year_id ? 'disabled' : '' }}>
                            <option value="0">{{ $bulk_academic_year_id ? 'Select semester...' : 'Select year first' }}</option>
                            @foreach($availableBulkSemesters as $sem)
                                <option value="{{ $sem['id'] }}">{{ $sem['name'] }}</option>
                            @endforeach
                        </select>
                        @error('bulk_semester_id') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" x-on:click="$flux.modal('bulk-modal').close()"
                            class="py-2 px-4 text-sm font-medium rounded-lg border border-gray-200
                                   text-gray-700 hover:bg-gray-100 dark:border-neutral-700
                                   dark:text-neutral-400 dark:hover:bg-neutral-700">
                        Cancel
                    </button>
                    <button wire:click="previewBulk"
                            class="py-2 px-4 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition-colors">
                        Preview
                    </button>
                </div>

            @else
                {{-- Bulk Preview --}}
                <div class="p-4 bg-gray-50 border border-gray-200 rounded-lg dark:bg-neutral-700/40 dark:border-neutral-600 space-y-3">
                    <p class="text-sm font-semibold text-gray-800 dark:text-white">Enrollment Preview</p>
                    <div class="grid grid-cols-2 gap-2 text-sm">
                        <div class="text-gray-500 dark:text-neutral-400">Programme</div>
                        <div class="font-medium text-gray-800 dark:text-white">{{ $bulkPreview['programme'] }}</div>

                        <div class="text-gray-500 dark:text-neutral-400">Academic Year</div>
                        <div class="font-medium text-gray-800 dark:text-white">{{ $bulkPreview['academic_year'] }}</div>

                        <div class="text-gray-500 dark:text-neutral-400">Semester</div>
                        <div class="font-medium text-gray-800 dark:text-white">{{ $bulkPreview['semester'] }}</div>

                        <div class="text-gray-500 dark:text-neutral-400">Students found</div>
                        <div class="font-medium text-gray-800 dark:text-white">{{ $bulkPreview['students_count'] }}</div>

                        <div class="text-gray-500 dark:text-neutral-400">Course units found</div>
                        <div class="font-medium text-gray-800 dark:text-white">{{ $bulkPreview['units_count'] }}</div>
                    </div>

                    <div class="border-t border-gray-200 dark:border-neutral-600 pt-3 grid grid-cols-2 gap-2">
                        <div class="p-3 bg-teal-50 border border-teal-200 rounded-lg text-center dark:bg-teal-900/20 dark:border-teal-800">
                            <p class="text-2xl font-bold text-teal-700 dark:text-teal-400">{{ $bulkPreview['to_create'] }}</p>
                            <p class="text-xs text-teal-600 dark:text-teal-500 mt-1">To be created</p>
                        </div>
                        <div class="p-3 bg-gray-100 border border-gray-200 rounded-lg text-center dark:bg-neutral-700 dark:border-neutral-600">
                            <p class="text-2xl font-bold text-gray-500 dark:text-neutral-300">{{ $bulkPreview['skipped'] }}</p>
                            <p class="text-xs text-gray-400 dark:text-neutral-500 mt-1">Already enrolled (skip)</p>
                        </div>
                    </div>
                </div>

                @if($bulkPreview['to_create'] === 0)
                    <div class="p-3 bg-amber-50 border border-amber-200 rounded-lg dark:bg-amber-900/20 dark:border-amber-800">
                        <p class="text-sm text-amber-700 dark:text-amber-400">
                            All students are already enrolled. Nothing to create.
                        </p>
                    </div>
                @endif

                <div class="flex justify-end gap-3 pt-2">
                    <button wire:click="$set('bulkPreviewing', false)"
                            class="py-2 px-4 text-sm font-medium rounded-lg border border-gray-200
                                   text-gray-700 hover:bg-gray-100 dark:border-neutral-700
                                   dark:text-neutral-400 dark:hover:bg-neutral-700">
                        Back
                    </button>
                    <button wire:click="executeBulkEnroll"
                            @disabled($bulkPreview['to_create'] === 0)
                            class="py-2 px-4 text-sm font-medium rounded-lg bg-teal-600 text-white hover:bg-teal-700
                                   disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                        Confirm &amp; Enroll {{ $bulkPreview['to_create'] }} Records
                    </button>
                </div>
            @endif

        </div>
    </flux:modal>

</div>
