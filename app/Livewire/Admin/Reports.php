<?php

// ============================================================
// ADMIN REPORTS  (app/Livewire/Admin/Reports.php)
// ============================================================
// Covers all 5 admin report types:
//   Tab 1 — Lecturer Teaching Summary
//   Tab 2 — Cross-Programme Attendance
//   Tab 3 — Student Attendance (system-wide)
//   Tab 4 — Below-Threshold Report
//   Tab 5 — Session Audit Log
// ============================================================

namespace App\Livewire\Admin;

use App\Exports\CrossProgrammeExport;
use App\Exports\LecturerSummaryExport;
use App\Exports\StudentAttendanceExport;
use App\Exports\ThresholdExport;
use App\Helpers\Settings;
use App\Models\AcademicYear;
use App\Models\AttendanceRecord;
use App\Models\CourseUnit;
use App\Models\Department;
use App\Models\Enrollment;
use App\Models\Lecturer;
use App\Models\LectureSession;
use App\Models\Programme;
use App\Models\Semester;
use App\Models\Student;
use App\Models\User;
use Filament\Notifications\Notification;
use Illuminate\Support\Collection;
use Livewire\Component;
use Livewire\WithPagination;

class Reports extends Component
{
    use WithPagination;

    // ── Active tab ────────────────────────────────────────────────
    public string $activeTab = 'lecturer';

    // ── Shared filters ────────────────────────────────────────────
    public ?int $filterAcademicYear = null;

    public ?int $filterSemester = null;

    public array $availableSemesters = [];

    // ── Tab 1: Lecturer summary filters ──────────────────────────
    public ?int $filterDepartment = null;

    public string $lecturerDateFrom = '';

    public string $lecturerDateTo = '';

    // ── Tab 2: Cross-programme filters ───────────────────────────
    // (uses shared year/sem filters only)

    // ── Tab 3: Student system-wide ───────────────────────────────
    public string $studentSearch = '';

    public ?int $studentId = null;

    // ── Tab 4: Below threshold ────────────────────────────────────
    public int $thresholdPercent = 75;

    public string $thresholdDirection = 'below';

    public ?int $thresholdProgramme = null;

    public ?int $thresholdCourseUnit = null;

    public string $thresholdDateFrom = '';

    public string $thresholdDateTo = '';

    // ── Tab 5: Audit log filters ──────────────────────────────────
    public string $auditDateFrom = '';

    public string $auditDateTo = '';

    public ?int $auditCoordinator = null;

    public string $auditMode = '';

    public function mount(): void
    {
        $activeYear = AcademicYear::where('is_active', true)->first();
        $activeSem = Semester::where('is_active', true)->first();

        $this->filterAcademicYear = $activeYear?->id;
        $this->filterSemester = $activeSem?->id;

        if ($activeYear) {
            $this->availableSemesters = Semester::where('academic_year_id', $activeYear->id)
                ->orderBy('name')->get(['id', 'name'])->toArray();
        }
    }

    public function updatedFilterAcademicYear(): void
    {
        $this->filterSemester = null;
        $this->resetPage();
        $this->availableSemesters = $this->filterAcademicYear
            ? Semester::where('academic_year_id', $this->filterAcademicYear)
                ->orderBy('name')->get(['id', 'name'])->toArray()
            : [];
    }

    public function updatedFilterSemester(): void
    {
        $this->resetPage();
    }

    public function updatedStudentSearch(): void
    {
        $this->resetPage();
    }

    public function updatedThresholdPercent(): void
    {
        $this->resetPage();
    }

    public function updatedThresholdDirection(): void
    {
        $this->resetPage();
    }

    public function updatedThresholdProgramme(): void
    {
        $this->thresholdCourseUnit = null;
        $this->resetPage();
    }

    public function updatedThresholdCourseUnit(): void
    {
        $this->resetPage();
    }

    public function switchTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    // ── Tab 1: Lecturer Teaching Summary ─────────────────────────

    private function lecturerSummaryData(): Collection
    {
        $sessions = LectureSession::with(['lecturer', 'courseUnit.programme'])
            ->when($this->filterAcademicYear, fn ($q) => $q->where('academic_year_id', $this->filterAcademicYear))
            ->when($this->filterSemester, fn ($q) => $q->where('semester_id', $this->filterSemester))
            ->when($this->filterDepartment, fn ($q) => $q->whereHas('lecturer', fn ($lq) => $lq->where('department_id', $this->filterDepartment)))
            ->when($this->lecturerDateFrom, fn ($q) => $q->whereDate('date', '>=', $this->lecturerDateFrom))
            ->when($this->lecturerDateTo, fn ($q) => $q->whereDate('date', '<=', $this->lecturerDateTo))
            ->get();

        return $sessions
            ->groupBy('lecturer_id')
            ->map(function ($lecSessions) {
                $lecturer = $lecSessions->first()->lecturer;
                $totalSessions = $lecSessions->count();
                $totalHours = $lecSessions->sum('duration_hours');
                $closedSessions = $lecSessions->where('status', 'closed')->count();

                // Count substitute sessions (sessions where assigned lecturer differs)
                // We track this simply by looking at cross-unit teaching
                $unitsTaught = $lecSessions->pluck('course_unit_id')->unique()->count();
                $programmesTaught = $lecSessions
                    ->pluck('courseUnit.programme.code')
                    ->filter()
                    ->unique()
                    ->implode(', ');

                return [
                    'lecturer_id' => $lecturer->id,
                    'lecturer_name' => $lecturer->name,
                    'staff_number' => $lecturer->staff_number,
                    'department' => $lecturer->department?->name ?? '—',
                    'total_sessions' => $totalSessions,
                    'closed_sessions' => $closedSessions,
                    'total_hours' => round($totalHours, 1),
                    'units_taught' => $unitsTaught,
                    'programmes' => $programmesTaught ?: '—',
                ];
            })
            ->sortByDesc('total_sessions')
            ->values();
    }

    // ── Tab 2: Cross-Programme Attendance ─────────────────────────

    private function crossProgrammeData(): Collection
    {
        return Programme::with('department')
            ->where('is_active', true)
            ->get()
            ->map(function ($programme) {
                // All units for this programme
                $unitIds = CourseUnit::where('programme_id', $programme->id)->pluck('id');

                $sessionsQuery = LectureSession::whereIn('course_unit_id', $unitIds)
                    ->when($this->filterAcademicYear, fn ($q) => $q->where('academic_year_id', $this->filterAcademicYear))
                    ->when($this->filterSemester, fn ($q) => $q->where('semester_id', $this->filterSemester));

                $totalSessions = (clone $sessionsQuery)->count();
                $closedSessions = (clone $sessionsQuery)->where('status', 'closed')->count();
                $closedIds = (clone $sessionsQuery)->where('status', 'closed')->pluck('id');

                $avgAttendance = null;
                if ($closedIds->isNotEmpty()) {
                    $present = AttendanceRecord::whereIn('lecture_session_id', $closedIds)
                        ->whereIn('status', Settings::lateCountsAsPresent()
    ? ['present', 'late'] : ['present'])->count();
                    $total = AttendanceRecord::whereIn('lecture_session_id', $closedIds)->count();
                    $avgAttendance = $total > 0 ? round(($present / $total) * 100, 1) : null;
                }

                $enrolledCount = Enrollment::whereIn('course_unit_id', $unitIds)
                    ->when($this->filterAcademicYear, fn ($q) => $q->where('academic_year_id', $this->filterAcademicYear))
                    ->when($this->filterSemester, fn ($q) => $q->where('semester_id', $this->filterSemester))
                    ->distinct('student_id')->count();

                return [
                    'programme_id' => $programme->id,
                    'programme_name' => $programme->name,
                    'programme_code' => $programme->code,
                    'department' => $programme->department->name,
                    'level' => $programme->level,
                    'enrolled' => $enrolledCount,
                    'total_sessions' => $totalSessions,
                    'closed_sessions' => $closedSessions,
                    'avg_attendance' => $avgAttendance,
                ];
            })
            ->sortByDesc('avg_attendance')
            ->values();
    }

    // ── Tab 3: Student System-Wide ────────────────────────────────

    private function studentSystemWideData()
    {
        if (! $this->studentId) {
            return collect();
        }

        $student = Student::with('programme')->find($this->studentId);
        if (! $student) {
            return collect();
        }

        // All enrollments for this student
        $enrollments = Enrollment::with(['courseUnit.programme', 'academicYear', 'semester'])
            ->where('student_id', $this->studentId)
            ->when($this->filterAcademicYear, fn ($q) => $q->where('academic_year_id', $this->filterAcademicYear))
            ->when($this->filterSemester, fn ($q) => $q->where('semester_id', $this->filterSemester))
            ->get();

        return $enrollments->map(function ($enrollment) {
            $sessionIds = LectureSession::where('course_unit_id', $enrollment->course_unit_id)
                ->where('academic_year_id', $enrollment->academic_year_id)
                ->where('semester_id', $enrollment->semester_id)
                ->where('status', 'closed')
                ->pluck('id');

            $totalSessions = $sessionIds->count();
            $records = AttendanceRecord::whereIn('lecture_session_id', $sessionIds)
                ->where('student_id', $this->studentId)
                ->get();

            $present = $records->whereIn('status', Settings::lateCountsAsPresent()
    ? ['present', 'late'] : ['present'])->count();
            $absent = $records->where('status', 'absent')->count();
            $late = $records->where('status', 'late')->count();
            $excused = $records->where('status', 'excused')->count();
            $pct = $totalSessions > 0 ? round(($present / $totalSessions) * 100, 1) : 0;

            return [
                'unit_name' => $enrollment->courseUnit->name,
                'unit_code' => $enrollment->courseUnit->code,
                'programme' => $enrollment->courseUnit->programme->code,
                'academic_year' => $enrollment->academicYear->name,
                'semester' => $enrollment->semester->name,
                'type' => $enrollment->enrollment_type,
                'present' => $present,
                'absent' => $absent,
                'late' => $late,
                'excused' => $excused,
                'total_sessions' => $totalSessions,
                'percentage' => $pct,
            ];
        })->sortBy('unit_name')->values();
    }

    public function selectStudent(int $id): void
    {
        $this->studentId = $id;
        $this->studentSearch = '';
    }

    public function clearStudent(): void
    {
        $this->studentId = null;
        $this->studentSearch = '';
    }

    // ── Tab 4: Below Threshold ────────────────────────────────────

    private function thresholdData(): Collection
    {
        if (! $this->filterAcademicYear || ! $this->filterSemester) {
            return collect();
        }

        // Get all closed sessions in scope
        $sessionsQuery = LectureSession::where('status', 'closed')
            ->where('academic_year_id', $this->filterAcademicYear)
            ->where('semester_id', $this->filterSemester)
            ->when($this->thresholdDateFrom, fn ($q) => $q->whereDate('date', '>=', $this->thresholdDateFrom))
            ->when($this->thresholdDateTo, fn ($q) => $q->whereDate('date', '<=', $this->thresholdDateTo));

        // Group sessions by course_unit_id
        $sessionsByUnit = (clone $sessionsQuery)->get()->groupBy('course_unit_id');

        // Get enrollments in scope
        $enrollmentQuery = Enrollment::with(['student.programme', 'courseUnit.programme'])
            ->where('academic_year_id', $this->filterAcademicYear)
            ->where('semester_id', $this->filterSemester)
            ->when($this->thresholdProgramme, fn ($q) => $q->whereHas('courseUnit', fn ($uq) => $uq->where('programme_id', $this->thresholdProgramme)))
            ->when($this->thresholdCourseUnit, fn ($q) => $q->where('course_unit_id', $this->thresholdCourseUnit));

        $enrollments = $enrollmentQuery->get();

        $results = collect();

        foreach ($enrollments as $enrollment) {
            $unitSessionIds = $sessionsByUnit->get($enrollment->course_unit_id, collect())->pluck('id');
            $totalSessions = $unitSessionIds->count();

            if ($totalSessions === 0) {
                continue;
            }

            $present = AttendanceRecord::whereIn('lecture_session_id', $unitSessionIds)
                ->where('student_id', $enrollment->student_id)
                ->whereIn('status', Settings::lateCountsAsPresent()
    ? ['present', 'late'] : ['present'])
                ->count();

            $pct = round(($present / $totalSessions) * 100, 1);

            $passes = $this->thresholdDirection === 'below'
                ? $pct < $this->thresholdPercent
                : $pct >= $this->thresholdPercent;

            if ($passes) {
                $results->push([
                    'student_name' => $enrollment->student->name,
                    'registration_number' => $enrollment->student->registration_number,
                    'programme' => $enrollment->student->programme->code,
                    'unit_name' => $enrollment->courseUnit->name,
                    'unit_code' => $enrollment->courseUnit->code,
                    'present' => $present,
                    'total_sessions' => $totalSessions,
                    'percentage' => $pct,
                ]);
            }
        }

        return $results->sortBy('student_name')->values();
    }

    // ── Tab 5: Audit Log ──────────────────────────────────────────

    private function auditLogData()
    {
        return LectureSession::with(['courseUnit.programme', 'coordinator', 'lecturer'])
            ->when($this->filterAcademicYear, fn ($q) => $q->where('academic_year_id', $this->filterAcademicYear))
            ->when($this->filterSemester, fn ($q) => $q->where('semester_id', $this->filterSemester))
            ->when($this->auditDateFrom, fn ($q) => $q->whereDate('date', '>=', $this->auditDateFrom))
            ->when($this->auditDateTo, fn ($q) => $q->whereDate('date', '<=', $this->auditDateTo))
            ->when($this->auditCoordinator, fn ($q) => $q->where('coordinator_id', $this->auditCoordinator))
            ->when($this->auditMode, fn ($q) => $q->where('mode', $this->auditMode))
            ->orderByDesc('created_at')
            ->paginate(25);
    }

    // ── Export triggers (Sprint 6 will handle actual generation) ──

    public function exportExcel(string $report): void
    {
        $filters = $this->exportFilters($report);

        $class = match ($report) {
            'lecturer' => LecturerSummaryExport::class,
            'cross' => CrossProgrammeExport::class,
            'student' => StudentAttendanceExport::class,
            'threshold' => ThresholdExport::class,
            default => null,
        };

        if (! $class) {
            Notification::make()->title('Export not available for this report.')->warning()->send();

            return;
        }

        Notification::make()->title('Downloading Excel...')->success()->send();

        $query = http_build_query(array_filter($filters, fn ($v) => ! is_null($v)));
        $this->redirect(route("admin.excel.{$report}").'?'.$query);
    }

    public function exportPdf(string $report): void
    {
        $filters = $this->exportFilters($report);

        $query = http_build_query(array_filter($filters, fn ($v) => ! is_null($v)));

        $this->redirect(route("admin.pdf.{$report}").'?'.$query);
    }

    private function exportFilters(string $report): array
    {
        return array_filter([
            'academic_year_id' => $this->filterAcademicYear,
            'semester_id' => $this->filterSemester,
            'department_id' => $this->filterDepartment ?? null,
            'programme_id' => $this->thresholdProgramme ?? null,
            'course_unit_id' => $this->thresholdCourseUnit ?? null,
            'student_id' => $this->studentId ?? null,
            'threshold_percent' => $this->thresholdPercent,
            'threshold_direction' => $this->thresholdDirection,
            'date_from' => match ($report) {
                'lecturer' => $this->lecturerDateFrom ?: null,
                'threshold' => $this->thresholdDateFrom ?: null,
                'audit' => $this->auditDateFrom ?: null,
                default => null,
            },
            'date_to' => match ($report) {
                'lecturer' => $this->lecturerDateTo ?: null,
                'threshold' => $this->thresholdDateTo ?: null,
                'audit' => $this->auditDateTo ?: null,
                default => null,
            },
        ], fn ($v) => ! is_null($v) && $v !== '');
    }

    // ── Render ────────────────────────────────────────────────────

    public function render()
    {
        $academicYears = AcademicYear::orderByDesc('start_date')->get();
        $departments = Department::orderBy('name')->get();
        $programmes = Programme::where('is_active', true)->with('courseUnits')->orderBy('name')->get(['id', 'name', 'code']);
        $coordinators = User::role('coordinator')->orderBy('name')->get(['id', 'name']);

        // Student search results (Tab 3)
        $studentResults = [];
        if (strlen($this->studentSearch) >= 2) {
            $studentResults = Student::with('programme')
                ->where(fn ($q) => $q->where('name', 'like', "%{$this->studentSearch}%")
                    ->orWhere('registration_number', 'like', "%{$this->studentSearch}%"))
                ->limit(8)
                ->get(['id', 'name', 'registration_number', 'programme_id'])
                ->toArray();
        }

        $selectedStudent = $this->studentId ? Student::with('programme')->find($this->studentId) : null;

        // Tab data — only load active tab
        $lecturerSummary = $this->activeTab === 'lecturer' ? $this->lecturerSummaryData() : collect();
        $crossProgramme = $this->activeTab === 'cross' ? $this->crossProgrammeData() : collect();
        $studentSystemWide = $this->activeTab === 'student' ? $this->studentSystemWideData() : collect();
        $thresholdData = $this->activeTab === 'threshold' ? $this->thresholdData() : collect();
        $auditLog = $this->activeTab === 'audit' ? $this->auditLogData() : null;

        return view('livewire.admin.reports', compact(
            'academicYears', 'departments', 'programmes', 'coordinators',
            'studentResults', 'selectedStudent',
            'lecturerSummary', 'crossProgramme', 'studentSystemWide',
            'thresholdData', 'auditLog'
        ))->title('Reports');
    }
}
