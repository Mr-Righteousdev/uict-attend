<?php

// ============================================================
// COORDINATOR REPORTS HUB
// app/Livewire/Coordinator/Reports.php
// ============================================================
// This is a tabbed component covering all 3 coordinator reports:
//   Tab 1 — Session History (all sessions for a unit)
//   Tab 2 — Student Attendance (per student per unit)
//   Tab 3 — Programme Overview (all units this semester)
// ============================================================

namespace App\Livewire\Coordinator;

use App\Exports\CoordinatorStudentExport;
use App\Exports\SessionHistoryExport;
use App\Helpers\Settings;
use App\Models\AcademicYear;
use App\Models\AttendanceRecord;
use App\Models\CourseUnit;
use App\Models\Enrollment;
use App\Models\LectureSession;
use App\Models\Semester;
use App\Models\Student;
use Filament\Notifications\Notification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Reports extends Component
{
    use WithPagination;

    // ── Active tab ────────────────────────────────────────────────
    public string $activeTab = 'overview';

    // ── Shared filters ────────────────────────────────────────────
    public ?int $filterAcademicYear = null;

    public ?int $filterSemester = null;

    public ?int $filterCourseUnit = null;

    // ── Tab 2: Student attendance filters ─────────────────────────
    public string $studentSearch = '';

    public int $thresholdPercent = 75;

    public string $thresholdDirection = 'below'; // 'below' | 'above'

    public string $dateFrom = '';

    public string $dateTo = '';

    // ── Dependent dropdown ────────────────────────────────────────
    public array $availableSemesters = [];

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
        $this->filterCourseUnit = null;
        $this->resetPage();

        $this->availableSemesters = $this->filterAcademicYear
            ? Semester::where('academic_year_id', $this->filterAcademicYear)
                ->orderBy('name')->get(['id', 'name'])->toArray()
            : [];
    }

    public function updatedFilterSemester(): void
    {
        $this->filterCourseUnit = null;
        $this->resetPage();
    }

    public function updatedFilterCourseUnit(): void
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

    public function switchTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    // ── Helpers ───────────────────────────────────────────────────

    private function myProgrammeIds(): Collection
    {
        return Auth::user()->programmes()->pluck('programmes.id');
    }

    private function myUnitIds(): Collection
    {
        return CourseUnit::whereIn('programme_id', $this->myProgrammeIds())->pluck('id');
    }

    // ── Tab 1: Session History data ───────────────────────────────

    private function sessionHistoryData()
    {
        return LectureSession::with(['courseUnit', 'lecturer'])
            ->whereIn('course_unit_id', $this->myUnitIds())
            ->where('coordinator_id', Auth::id())
            ->when($this->filterAcademicYear, fn ($q) => $q->where('academic_year_id', $this->filterAcademicYear))
            ->when($this->filterSemester, fn ($q) => $q->where('semester_id', $this->filterSemester))
            ->when($this->filterCourseUnit, fn ($q) => $q->where('course_unit_id', $this->filterCourseUnit))
            ->withCount([
                'attendanceRecords as present_count' => fn ($q) => $q->whereIn('status', Settings::lateCountsAsPresent()
    ? ['present', 'late'] : ['present']),
                'attendanceRecords as absent_count' => fn ($q) => $q->where('status', 'absent'),
                'attendanceRecords as total_count',
            ])
            ->orderByDesc('date')
            ->paginate(20);
    }

    // ── Tab 2: Student Attendance data ────────────────────────────

    private function studentAttendanceData()
    {
        if (! $this->filterCourseUnit || ! $this->filterAcademicYear || ! $this->filterSemester) {
            return collect();
        }

        // All closed sessions for this unit
        $sessionIds = LectureSession::where('course_unit_id', $this->filterCourseUnit)
            ->where('academic_year_id', $this->filterAcademicYear)
            ->where('semester_id', $this->filterSemester)
            ->where('status', 'closed')
            ->when($this->dateFrom, fn ($q) => $q->whereDate('date', '>=', $this->dateFrom))
            ->when($this->dateTo, fn ($q) => $q->whereDate('date', '<=', $this->dateTo))
            ->pluck('id');

        $totalSessions = $sessionIds->count();

        if ($totalSessions === 0) {
            return collect();
        }

        // All enrolled students for this unit
        $enrolledStudentIds = Enrollment::where('course_unit_id', $this->filterCourseUnit)
            ->where('academic_year_id', $this->filterAcademicYear)
            ->where('semester_id', $this->filterSemester)
            ->pluck('student_id');

        $students = Student::whereIn('id', $enrolledStudentIds)
            ->when($this->studentSearch, fn ($q) => $q->where('name', 'like', "%{$this->studentSearch}%")
                ->orWhere('registration_number', 'like', "%{$this->studentSearch}%"))
            ->orderBy('name')
            ->get();

        // Build attendance summary per student
        $records = AttendanceRecord::whereIn('lecture_session_id', $sessionIds)
            ->whereIn('student_id', $enrolledStudentIds)
            ->get()
            ->groupBy('student_id');

        $results = $students->map(function ($student) use ($records, $totalSessions) {
            $studentRecords = $records->get($student->id, collect());

            $present = $studentRecords->whereIn('status', Settings::lateCountsAsPresent()
    ? ['present', 'late'] : ['present'])->count();
            $absent = $studentRecords->where('status', 'absent')->count();
            $late = $studentRecords->where('status', 'late')->count();
            $excused = $studentRecords->where('status', 'excused')->count();
            $pct = $totalSessions > 0 ? round(($present / $totalSessions) * 100, 1) : 0;

            return [
                'id' => $student->id,
                'name' => $student->name,
                'registration_number' => $student->registration_number,
                'present' => $present,
                'absent' => $absent,
                'late' => $late,
                'excused' => $excused,
                'total_sessions' => $totalSessions,
                'percentage' => $pct,
            ];
        });

        // Apply threshold filter
        return $results->filter(function ($row) {
            return $this->thresholdDirection === 'below'
                ? $row['percentage'] < $this->thresholdPercent
                : $row['percentage'] >= $this->thresholdPercent;
        })->values();
    }

    // ── Tab 3: Programme Overview data ────────────────────────────

    private function programmeOverviewData()
    {
        $unitIds = $this->myUnitIds();

        return CourseUnit::with('programme')
            ->whereIn('id', $unitIds)
            ->where('is_active', true)
            ->get()
            ->map(function ($unit) {
                $sessionsQuery = LectureSession::where('course_unit_id', $unit->id)
                    ->where('coordinator_id', Auth::id())
                    ->when($this->filterAcademicYear, fn ($q) => $q->where('academic_year_id', $this->filterAcademicYear))
                    ->when($this->filterSemester, fn ($q) => $q->where('semester_id', $this->filterSemester));

                $totalSessions = (clone $sessionsQuery)->count();
                $closedSessions = (clone $sessionsQuery)->where('status', 'closed')->count();
                $openSessions = (clone $sessionsQuery)->where('status', 'open')->count();
                $lastSession = (clone $sessionsQuery)->latest('date')->first();

                // Avg attendance across closed sessions
                $closedIds = (clone $sessionsQuery)->where('status', 'closed')->pluck('id');
                $avgAttendance = null;

                if ($closedIds->isNotEmpty()) {
                    $totalPresent = AttendanceRecord::whereIn('lecture_session_id', $closedIds)
                        ->whereIn('status', Settings::lateCountsAsPresent()
    ? ['present', 'late'] : ['present'])->count();
                    $totalRecords = AttendanceRecord::whereIn('lecture_session_id', $closedIds)->count();
                    $avgAttendance = $totalRecords > 0
                        ? round(($totalPresent / $totalRecords) * 100, 1)
                        : null;
                }

                $enrolledCount = Enrollment::where('course_unit_id', $unit->id)
                    ->when($this->filterAcademicYear, fn ($q) => $q->where('academic_year_id', $this->filterAcademicYear))
                    ->when($this->filterSemester, fn ($q) => $q->where('semester_id', $this->filterSemester))
                    ->count();

                return [
                    'id' => $unit->id,
                    'name' => $unit->name,
                    'code' => $unit->code,
                    'programme' => $unit->programme->code,
                    'total_sessions' => $totalSessions,
                    'closed_sessions' => $closedSessions,
                    'open_sessions' => $openSessions,
                    'enrolled' => $enrolledCount,
                    'avg_attendance' => $avgAttendance,
                    'last_session' => $lastSession?->date?->format('d M Y'),
                    'no_sessions_yet' => $totalSessions === 0,
                ];
            })
            ->sortByDesc('total_sessions')
            ->values();
    }

    public function exportExcel(string $report): void
    {
        $filters = $this->coordinatorExportFilters($report);

        $class = match ($report) {
            'sessions' => SessionHistoryExport::class,
            'students' => CoordinatorStudentExport::class,
            default => null,
        };

        if (! $class) {
            Notification::make()->title('Export not available for this report.')->warning()->send();

            return;
        }

        Notification::make()->title('Downloading Excel...')->success()->send();

        $query = http_build_query(array_filter($filters, fn ($v) => ! is_null($v) && $v !== ''));
        $this->redirect(route("coordinator.excel.{$report}").'?'.$query);
    }

    private function coordinatorExportFilters(string $report): array
    {
        return [
            'academic_year_id' => $this->filterAcademicYear,
            'semester_id' => $this->filterSemester,
            'course_unit_id' => $this->filterCourseUnit,
            'coordinator_id' => Auth::id(),
            'date_from' => $this->dateFrom ?: null,
            'date_to' => $this->dateTo ?: null,
            'threshold_percent' => $this->thresholdPercent,
            'threshold_direction' => $this->thresholdDirection,
        ];
    }

    // ── Render ────────────────────────────────────────────────────

    public function render()
    {
        $academicYears = AcademicYear::orderByDesc('start_date')->get();
        $myUnits = CourseUnit::whereIn('id', $this->myUnitIds())
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'code']);

        $sessionHistory = $this->activeTab === 'sessions' ? $this->sessionHistoryData() : null;
        $studentAttendance = $this->activeTab === 'students' ? $this->studentAttendanceData() : collect();
        $overviewData = $this->activeTab === 'overview' ? $this->programmeOverviewData() : collect();

        // For student tab — selected unit's session count
        $selectedUnitSessionCount = 0;
        if ($this->activeTab === 'students' && $this->filterCourseUnit && $this->filterSemester) {
            $selectedUnitSessionCount = LectureSession::where('course_unit_id', $this->filterCourseUnit)
                ->where('semester_id', $this->filterSemester)
                ->where('status', 'closed')
                ->count();
        }

        return view('livewire.coordinator.reports', compact(
            'academicYears', 'myUnits',
            'sessionHistory', 'studentAttendance', 'overviewData',
            'selectedUnitSessionCount'
        ))->title('Reports');
    }
}
