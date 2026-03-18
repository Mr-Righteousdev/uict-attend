<?php

namespace App\Livewire\Coordinator;

use App\Models\AttendanceRecord;
use App\Models\Enrollment;
use App\Models\LectureSession;
use App\Models\SessionEnrollmentOverride;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class MarkAttendance extends Component
{
    public LectureSession $session;

    // attendance[student_id] = 'present' | 'absent' | 'late' | 'excused'
    public array $attendance = [];

    // Student search for overrides
    public string $overrideSearch       = '';
    public array  $overrideResults      = [];
    public bool   $showOverrideSearch   = false;
    public string $overrideReason       = 'other';
    public bool   $persistOverride      = false;
    public ?int   $selectedOverrideStudent = null;

    // Computed counts
    public int $presentCount  = 0;
    public int $absentCount   = 0;
    public int $lateCount     = 0;
    public int $excusedCount  = 0;
    public int $totalStudents = 0;

    public function mount(LectureSession $session): void
    {
        // Coordinator can only mark their own sessions
        if ($session->coordinator_id !== Auth::id()) {
            abort(403);
        }

        $this->session = $session->load(['courseUnit', 'lecturer', 'academicYear', 'semester']);

        $this->loadStudentsAndAttendance();
    }

    private function loadStudentsAndAttendance(): void
    {
        // Get enrolled students
        $enrolledIds = Enrollment::where('course_unit_id', $this->session->course_unit_id)
            ->where('academic_year_id', $this->session->academic_year_id)
            ->where('semester_id', $this->session->semester_id)
            ->pluck('student_id');

        // Get override students for this session
        $overrideIds = SessionEnrollmentOverride::where('lecture_session_id', $this->session->id)
            ->pluck('student_id');

        $allStudentIds = $enrolledIds->merge($overrideIds)->unique();

        // Load existing attendance records
        $existing = AttendanceRecord::where('lecture_session_id', $this->session->id)
            ->pluck('status', 'student_id')
            ->toArray();

        // Build the attendance array — default to 'absent' for unmarked
        $this->attendance = [];
        foreach ($allStudentIds as $sid) {
            $this->attendance[$sid] = $existing[$sid] ?? 'absent';
        }

        // For students with no record yet, create default 'absent' records in DB
        // so we always have a complete picture even if coordinator abandons session
        $this->persistDefaults($allStudentIds->toArray(), $existing);

        $this->recalcCounts();
    }

    private function persistDefaults(array $studentIds, array $existing): void
    {
        $toCreate = [];
        foreach ($studentIds as $sid) {
            if (!isset($existing[$sid])) {
                $toCreate[] = [
                    'lecture_session_id' => $this->session->id,
                    'student_id'         => $sid,
                    'status'             => 'absent',
                    'marked_by'          => Auth::id(),
                    'marked_at'          => now(),
                    'created_at'         => now(),
                    'updated_at'         => now(),
                ];
            }
        }

        if (!empty($toCreate)) {
            AttendanceRecord::insert($toCreate);
        }
    }

    private function recalcCounts(): void
    {
        $this->totalStudents = count($this->attendance);
        $this->presentCount  = count(array_filter($this->attendance, fn($s) => $s === 'present'));
        $this->absentCount   = count(array_filter($this->attendance, fn($s) => $s === 'absent'));
        $this->lateCount     = count(array_filter($this->attendance, fn($s) => $s === 'late'));
        $this->excusedCount  = count(array_filter($this->attendance, fn($s) => $s === 'excused'));
    }

    // ── Mark individual student ───────────────────────────────────

    public function mark(int $studentId, string $status): void
    {
        if ($this->session->status === 'closed') return;

        $this->attendance[$studentId] = $status;

        AttendanceRecord::updateOrCreate(
            [
                'lecture_session_id' => $this->session->id,
                'student_id'         => $studentId,
            ],
            [
                'status'    => $status,
                'marked_by' => Auth::id(),
                'marked_at' => now(),
            ]
        );

        $this->recalcCounts();
    }

    // ── Bulk actions ──────────────────────────────────────────────

    public function markAll(string $status): void
    {
        if ($this->session->status === 'closed') return;

        foreach (array_keys($this->attendance) as $studentId) {
            $this->attendance[$studentId] = $status;
        }

        AttendanceRecord::where('lecture_session_id', $this->session->id)
            ->update([
                'status'    => $status,
                'marked_by' => Auth::id(),
                'marked_at' => now(),
            ]);

        $this->recalcCounts();
    }

    // ── Override: add student not on list ─────────────────────────

    public function updatedOverrideSearch(): void
    {
        if (strlen($this->overrideSearch) < 2) {
            $this->overrideResults = [];
            return;
        }

        // Exclude students already on the list
        $existingIds = array_keys($this->attendance);

        $this->overrideResults = Student::where(function($q) {
                $q->where('name', 'like', "%{$this->overrideSearch}%")
                  ->orWhere('registration_number', 'like', "%{$this->overrideSearch}%");
            })
            ->whereNotIn('id', $existingIds)
            ->where('status', 'active')
            ->limit(8)
            ->get(['id', 'name', 'registration_number', 'programme_id'])
            ->toArray();
    }

    public function selectOverrideStudent(int $studentId): void
    {
        $this->selectedOverrideStudent = $studentId;
        $this->overrideSearch         = '';
        $this->overrideResults        = [];
    }

    public function addOverrideStudent(): void
    {
        if (!$this->selectedOverrideStudent) return;

        $student = Student::findOrFail($this->selectedOverrideStudent);

        // Create override record
        $override = SessionEnrollmentOverride::create([
            'lecture_session_id'     => $this->session->id,
            'student_id'             => $student->id,
            'added_by'               => Auth::id(),
            'reason'                 => $this->overrideReason,
            'persisted_to_enrollment'=> $this->persistOverride,
        ]);

        // If persist — create an enrollment record too
        if ($this->persistOverride) {
            Enrollment::firstOrCreate(
                [
                    'student_id'       => $student->id,
                    'course_unit_id'   => $this->session->course_unit_id,
                    'academic_year_id' => $this->session->academic_year_id,
                    'semester_id'      => $this->session->semester_id,
                ],
                [
                    'enrollment_type' => match($this->overrideReason) {
                        'retake'        => 'retake',
                        'cross_cutting' => 'cross_cutting',
                        default         => 'regular',
                    },
                    'added_by' => Auth::id(),
                    'notes'    => 'Added via session override on ' . now()->toDateString(),
                ]
            );
        }

        // Add to attendance array and DB
        $this->attendance[$student->id] = 'present';

        AttendanceRecord::create([
            'lecture_session_id' => $this->session->id,
            'student_id'         => $student->id,
            'status'             => 'present',
            'marked_by'          => Auth::id(),
            'marked_at'          => now(),
        ]);

        // Reset override form
        $this->selectedOverrideStudent = null;
        $this->overrideReason          = 'other';
        $this->persistOverride         = false;
        $this->showOverrideSearch      = false;
        $this->recalcCounts();

        $this->dispatch('notify', message: $student->name . ' added to session.');
    }

    public function cancelOverride(): void
    {
        $this->selectedOverrideStudent = null;
        $this->overrideSearch          = '';
        $this->overrideResults         = [];
        $this->showOverrideSearch      = false;
    }

    // ── Close session ─────────────────────────────────────────────

    public function closeSession(): void
    {
        $this->session->update([
            'status'    => 'closed',
            'closed_by' => Auth::id(),
            'closed_at' => now(),
        ]);

        $this->session->refresh();
        $this->dispatch('notify', message: 'Session closed successfully.');
    }

    // ── Reopen session (admin only, stubbed here) ─────────────────

    public function render()
    {
        // Load full student data for display, preserving attendance order
        $studentIds = array_keys($this->attendance);

        $students = Student::with('programme')
            ->whereIn('id', $studentIds)
            ->orderBy('name')
            ->get()
            ->keyBy('id');

        return view('livewire.coordinator.mark-attendance', compact('students'))
            
            ->title('Mark Attendance');
    }
}
