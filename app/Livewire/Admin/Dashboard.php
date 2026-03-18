<?php

namespace App\Livewire\Admin;

use App\Models\AcademicYear;
use App\Models\AttendanceRecord;
use App\Models\CourseUnit;
use App\Models\Enrollment;
use App\Models\Lecturer;
use App\Models\LectureSession;
use App\Models\Programme;
use App\Models\Semester;
use App\Models\Student;
use App\Models\User;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $activeYear = AcademicYear::where('is_active', true)->first();
        $activeSem  = Semester::where('is_active', true)->first();

        // ── Top stats ─────────────────────────────────────────────
        $totalStudents    = Student::where('status', 'active')->count();
        $totalLecturers   = Lecturer::where('is_active', true)->count();
        $totalProgrammes  = Programme::where('is_active', true)->count();
        $totalCoordinators = User::role('coordinator')->where('is_active', true)->count();

        // ── This semester stats ───────────────────────────────────
        $semesterStats = null;

        if ($activeYear && $activeSem) {
            $totalSessions  = LectureSession::where('academic_year_id', $activeYear->id)
                ->where('semester_id', $activeSem->id)->count();

            $openSessions   = LectureSession::where('academic_year_id', $activeYear->id)
                ->where('semester_id', $activeSem->id)
                ->where('status', 'open')->count();

            $closedSessions = LectureSession::where('academic_year_id', $activeYear->id)
                ->where('semester_id', $activeSem->id)
                ->where('status', 'closed')->count();

            $totalEnrollments = Enrollment::where('academic_year_id', $activeYear->id)
                ->where('semester_id', $activeSem->id)->count();

            // Overall attendance rate this semester
            $closedSessionIds = LectureSession::where('academic_year_id', $activeYear->id)
                ->where('semester_id', $activeSem->id)
                ->where('status', 'closed')
                ->pluck('id');

            $overallAttendance = null;
            if ($closedSessionIds->isNotEmpty()) {
                $present = AttendanceRecord::whereIn('lecture_session_id', $closedSessionIds)
                    ->whereIn('status', ['present', 'late'])->count();
                $total   = AttendanceRecord::whereIn('lecture_session_id', $closedSessionIds)->count();
                $overallAttendance = $total > 0 ? round(($present / $total) * 100, 1) : null;
            }

            $semesterStats = compact(
                'totalSessions', 'openSessions', 'closedSessions',
                'totalEnrollments', 'overallAttendance'
            );
        }

        // ── Programmes overview ───────────────────────────────────
        $programmesOverview = Programme::with('department')
            ->where('is_active', true)
            ->get()
            ->map(function($prog) use ($activeYear, $activeSem) {
                $unitIds = CourseUnit::where('programme_id', $prog->id)->pluck('id');

                $sessions = LectureSession::whereIn('course_unit_id', $unitIds)
                    ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
                    ->when($activeSem,  fn($q) => $q->where('semester_id', $activeSem->id));

                $openCount   = (clone $sessions)->where('status', 'open')->count();
                $closedCount = (clone $sessions)->where('status', 'closed')->count();
                $enrolled    = Enrollment::whereIn('course_unit_id', $unitIds)
                    ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
                    ->when($activeSem,  fn($q) => $q->where('semester_id', $activeSem->id))
                    ->distinct('student_id')->count();

                return [
                    'id'           => $prog->id,
                    'name'         => $prog->name,
                    'code'         => $prog->code,
                    'department'   => $prog->department->name,
                    'enrolled'     => $enrolled,
                    'open'         => $openCount,
                    'closed'       => $closedCount,
                    'total'        => $openCount + $closedCount,
                ];
            })
            ->sortByDesc('total')
            ->values();

        // ── Open sessions needing attention ───────────────────────
        $openSessions = LectureSession::with(['courseUnit.programme', 'coordinator', 'lecturer'])
            ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
            ->when($activeSem,  fn($q) => $q->where('semester_id', $activeSem->id))
            ->where('status', 'open')
            ->orderBy('date')
            ->take(8)
            ->get();

        // ── Recent activity (last 10 closed sessions) ─────────────
        $recentSessions = LectureSession::with(['courseUnit', 'coordinator', 'lecturer'])
            ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
            ->when($activeSem,  fn($q) => $q->where('semester_id', $activeSem->id))
            ->where('status', 'closed')
            ->orderByDesc('closed_at')
            ->take(6)
            ->get();

        // ── Coordinators with no sessions this semester ───────────
        $inactiveCoordinators = User::role('coordinator')
            ->where('is_active', true)
            ->whereDoesntHave('recordedSessions', function($q) use ($activeYear, $activeSem) {
                $q->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
                  ->when($activeSem,  fn($q) => $q->where('semester_id', $activeSem->id));
            })
            ->with('programmes')
            ->get();

        return view('livewire.admin.dashboard', compact(
            'activeYear', 'activeSem',
            'totalStudents', 'totalLecturers', 'totalProgrammes', 'totalCoordinators',
            'semesterStats', 'programmesOverview',
            'openSessions', 'recentSessions', 'inactiveCoordinators'
        ))->title('Dashboard');
    }
}
