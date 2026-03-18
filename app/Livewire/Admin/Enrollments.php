<?php

// ============================================================
// ENROLLMENTS  (app/Livewire/Admin/Enrollments.php)
// ============================================================

namespace App\Livewire\Admin;

use App\Models\AcademicYear;
use App\Models\CourseUnit;
use App\Models\Enrollment;
use App\Models\Programme;
use App\Models\Semester;
use App\Models\Student;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Enrollments extends Component
{
    use WithPagination;

    // ── filters ──────────────────────────────────────────────────
    public string $search           = '';
    public string $filterAcYear     = '';
    public string $filterSemester   = '';
    public string $filterProgramme  = '';
    public string $filterUnit       = '';
    public string $filterType       = '';

    // ── manual single enrollment form ───────────────────────────
    public ?int   $editingId            = null;
    public int    $student_id           = 0;
    public int    $course_unit_id       = 0;
    public int    $academic_year_id     = 0;
    public int    $semester_id          = 0;
    public string $enrollment_type      = 'regular';
    public string $notes                = '';

    // ── bulk enrollment ─────────────────────────────────────────
    public int    $bulk_programme_id    = 0;
    public int    $bulk_year_of_study   = 1;
    public int    $bulk_academic_year_id = 0;
    public int    $bulk_semester_id     = 0;
    public array  $bulkPreview          = [];
    public bool   $bulkPreviewing       = false;

    // ── computed selects (dependent dropdowns) ───────────────────
    public array  $availableSemesters       = [];
    public array  $availableBulkSemesters   = [];
    public array  $availableUnitsForFilter  = [];

    protected function rules(): array
    {
        return [
            'student_id'       => 'required|exists:students,id',
            'course_unit_id'   => 'required|exists:course_units,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester_id'      => 'required|exists:semesters,id',
            'enrollment_type'  => 'required|in:regular,retake,deferral,cross_cutting',
            'notes'            => 'nullable|string|max:500',
        ];
    }

    // ── Dependent dropdown updates ───────────────────────────────

    public function updatedAcademicYearId(): void
    {
        $this->availableSemesters = Semester::where('academic_year_id', $this->academic_year_id)
            ->orderBy('name')->get(['id', 'name'])->toArray();
        $this->semester_id = 0;
    }

    public function updatedBulkAcademicYearId(): void
    {
        $this->availableBulkSemesters = Semester::where('academic_year_id', $this->bulk_academic_year_id)
            ->orderBy('name')->get(['id', 'name'])->toArray();
        $this->bulk_semester_id = 0;
        $this->bulkPreviewing   = false;
        $this->bulkPreview      = [];
    }

    public function updatedFilterAcYear(): void
    {
        $this->filterSemester = '';
        $this->resetPage();
    }

    public function updatedFilterProgramme(): void
    {
        $this->filterUnit = '';
        $this->availableUnitsForFilter = $this->filterProgramme
            ? CourseUnit::where('programme_id', $this->filterProgramme)
                ->orderBy('name')->get(['id', 'name'])->toArray()
            : [];
        $this->resetPage();
    }

    // ── Single Enrollment CRUD ───────────────────────────────────

    public function openCreate(): void
    {
        $this->resetSingleForm();
        // $this->dispatch('open-modal', id: 'enroll-modal');
        Flux::modal('enroll-modal')->show();
    }

    public function openEdit(int $id): void
    {
        $e = Enrollment::findOrFail($id);
        $this->editingId        = $e->id;
        $this->student_id       = $e->student_id;
        $this->course_unit_id   = $e->course_unit_id;
        $this->academic_year_id = $e->academic_year_id;
        $this->semester_id      = $e->semester_id;
        $this->enrollment_type  = $e->enrollment_type;
        $this->notes            = $e->notes ?? '';

        $this->availableSemesters = Semester::where('academic_year_id', $this->academic_year_id)
            ->orderBy('name')->get(['id', 'name'])->toArray();

        $this->resetErrorBag();
        // $this->dispatch('open-modal', id: 'enroll-modal');
        Flux::modal('enroll-modal')->show();
    }

    public function save(): void
    {
        $this->validate();

        // Check for duplicate before creating
        if (!$this->editingId) {
            $exists = Enrollment::where('student_id', $this->student_id)
                ->where('course_unit_id', $this->course_unit_id)
                ->where('academic_year_id', $this->academic_year_id)
                ->where('semester_id', $this->semester_id)
                ->exists();

            if ($exists) {
                $this->addError('student_id', 'This student is already enrolled in this unit for the selected semester.');
                return;
            }
        }

        Enrollment::updateOrCreate(
            ['id' => $this->editingId],
            [
                'student_id'       => $this->student_id,
                'course_unit_id'   => $this->course_unit_id,
                'academic_year_id' => $this->academic_year_id,
                'semester_id'      => $this->semester_id,
                'enrollment_type'  => $this->enrollment_type,
                'notes'            => $this->notes ?: null,
                'added_by'         => Auth::id(),
            ]
        );

        $this->resetSingleForm();
        // $this->dispatch('close-modal', id: 'enroll-modal');
        Flux::modal('enroll-modal')->close();
        $this->dispatch('notify', message: 'Enrollment saved.');
    }

    public function delete(int $id): void
    {
        Enrollment::findOrFail($id)->delete();
        $this->dispatch('notify', message: 'Enrollment removed.');
    }

    // ── Bulk Enrollment ──────────────────────────────────────────

    public function openBulk(): void
    {
        $this->resetBulkForm();
        // $this->dispatch('open-modal', id: 'bulk-modal');
        Flux::modal('bulk-modal')->show();
    }

    public function previewBulk(): void
    {
        $this->validate([
            'bulk_programme_id'     => 'required|exists:programmes,id',
            'bulk_year_of_study'    => 'required|integer|min:1|max:5',
            'bulk_academic_year_id' => 'required|exists:academic_years,id',
            'bulk_semester_id'      => 'required|exists:semesters,id',
        ]);

        // Students in this programme + year
        $students = Student::where('programme_id', $this->bulk_programme_id)
            ->where('year_of_study', $this->bulk_year_of_study)
            ->where('status', 'active')
            ->get();

        // Units for this programme + year + semester
        $semester = Semester::findOrFail($this->bulk_semester_id);
        $units = CourseUnit::where('programme_id', $this->bulk_programme_id)
            ->where('year_of_study', $this->bulk_year_of_study)
            ->where('semester_number', $semester->name === 'Semester 1' ? 1 : 2)
            ->where('is_active', true)
            ->get();

        // Calculate what's new vs already enrolled
        $existingEnrollments = Enrollment::where('academic_year_id', $this->bulk_academic_year_id)
            ->where('semester_id', $this->bulk_semester_id)
            ->whereIn('student_id', $students->pluck('id'))
            ->whereIn('course_unit_id', $units->pluck('id'))
            ->get()
            ->map(fn($e) => $e->student_id . '_' . $e->course_unit_id);

        $toCreate = 0;
        $skipped  = 0;

        foreach ($students as $student) {
            foreach ($units as $unit) {
                $key = $student->id . '_' . $unit->id;
                $existingEnrollments->contains($key) ? $skipped++ : $toCreate++;
            }
        }

        $this->bulkPreview = [
            'students_count' => $students->count(),
            'units_count'    => $units->count(),
            'to_create'      => $toCreate,
            'skipped'        => $skipped,
            'programme'      => Programme::find($this->bulk_programme_id)?->name,
            'academic_year'  => AcademicYear::find($this->bulk_academic_year_id)?->name,
            'semester'       => Semester::find($this->bulk_semester_id)?->name,
        ];

        $this->bulkPreviewing = true;
    }

    public function executeBulkEnroll(): void
    {
        $students = Student::where('programme_id', $this->bulk_programme_id)
            ->where('year_of_study', $this->bulk_year_of_study)
            ->where('status', 'active')
            ->get();

        $semester = Semester::findOrFail($this->bulk_semester_id);
        $units = CourseUnit::where('programme_id', $this->bulk_programme_id)
            ->where('year_of_study', $this->bulk_year_of_study)
            ->where('semester_number', $semester->name === 'Semester 1' ? 1 : 2)
            ->where('is_active', true)
            ->get();

        $created = 0;

        foreach ($students as $student) {
            foreach ($units as $unit) {
                $already = Enrollment::where([
                    'student_id'       => $student->id,
                    'course_unit_id'   => $unit->id,
                    'academic_year_id' => $this->bulk_academic_year_id,
                    'semester_id'      => $this->bulk_semester_id,
                ])->exists();

                if (!$already) {
                    Enrollment::create([
                        'student_id'       => $student->id,
                        'course_unit_id'   => $unit->id,
                        'academic_year_id' => $this->bulk_academic_year_id,
                        'semester_id'      => $this->bulk_semester_id,
                        'enrollment_type'  => 'regular',
                        'added_by'         => Auth::id(),
                    ]);
                    $created++;
                }
            }
        }

        $this->resetBulkForm();
        // $this->dispatch('close-modal', id: 'bulk-modal');
        Flux::modal('bulk-modal')->close();
        $this->dispatch('notify', message: "{$created} enrollment(s) created.");
    }

    // ── helpers ──────────────────────────────────────────────────

    private function resetSingleForm(): void
    {
        $this->editingId        = null;
        $this->student_id       = 0;
        $this->course_unit_id   = 0;
        $this->academic_year_id = 0;
        $this->semester_id      = 0;
        $this->enrollment_type  = 'regular';
        $this->notes            = '';
        $this->availableSemesters = [];
        $this->resetErrorBag();
    }

    private function resetBulkForm(): void
    {
        $this->bulk_programme_id     = 0;
        $this->bulk_year_of_study    = 1;
        $this->bulk_academic_year_id = 0;
        $this->bulk_semester_id      = 0;
        $this->bulkPreview           = [];
        $this->bulkPreviewing        = false;
        $this->availableBulkSemesters = [];
    }

    public function updatedSearch(): void { $this->resetPage(); }

    public function render()
    {
        $enrollments = Enrollment::with(['student', 'courseUnit.programme', 'academicYear', 'semester', 'addedBy'])
            ->when($this->search, fn($q) => $q->whereHas('student', fn($sq) =>
                $sq->where('name', 'like', "%{$this->search}%")
                   ->orWhere('registration_number', 'like', "%{$this->search}%")))
            ->when($this->filterAcYear, fn($q) => $q->where('academic_year_id', $this->filterAcYear))
            ->when($this->filterSemester, fn($q) => $q->where('semester_id', $this->filterSemester))
            ->when($this->filterProgramme, fn($q) => $q->whereHas('courseUnit', fn($sq) =>
                $sq->where('programme_id', $this->filterProgramme)))
            ->when($this->filterUnit, fn($q) => $q->where('course_unit_id', $this->filterUnit))
            ->when($this->filterType, fn($q) => $q->where('enrollment_type', $this->filterType))
            ->latest()->paginate(20);

        $academicYears = AcademicYear::orderByDesc('start_date')->get();
        $programmes    = Programme::where('is_active', true)->orderBy('name')->get();
        $allUnits      = CourseUnit::where('is_active', true)->with('programme')->orderBy('name')->get();
        $allStudents   = Student::where('status', 'active')->orderBy('name')->get();

        $filterSemesters = $this->filterAcYear
            ? Semester::where('academic_year_id', $this->filterAcYear)->get()
            : collect();

        return view('livewire.admin.enrollments', compact(
            'enrollments', 'academicYears', 'programmes', 'allUnits', 'allStudents', 'filterSemesters'
        ))->title('Enrollments');
    }
}
