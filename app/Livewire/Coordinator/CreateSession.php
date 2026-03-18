<?php

namespace App\Livewire\Coordinator;

use App\Models\AcademicYear;
use App\Models\CourseUnit;
use App\Models\Lecturer;
use App\Models\LectureSession;
use App\Models\Programme;
use App\Models\Semester;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CreateSession extends Component
{
    // ── Step tracking ─────────────────────────────────────────────
    public int $step = 1; // 1: unit & details, 2: confirm

    // ── Form fields ───────────────────────────────────────────────
    public ?int   $programme_id   = null;
    public ?int   $course_unit_id = null;
    public ?int   $lecturer_id    = null;
    public string $date           = '';
    public string $start_time     = '';
    public string $end_time       = '';
    public string $session_slot   = 'morning';
    public string $mode           = 'physical';
    public string $venue          = '';
    public ?int   $week_number    = null;
    public string $topic          = '';
    public string $notes          = '';

    // ── Derived data ──────────────────────────────────────────────
    public array $availableUnits = [];

    // ── Warnings ──────────────────────────────────────────────────
    public bool   $isRetroactive     = false;
    public bool   $duplicateWarning  = false;

    public function mount(int $programme = null): void
    {
        // Pre-select programme if passed from dashboard
        $userProgrammes = Auth::user()->programmes;

        if ($programme && $userProgrammes->contains('id', $programme)) {
            $this->programme_id = $programme;
            $this->loadUnits();
        } elseif ($userProgrammes->count() === 1) {
            $this->programme_id = $userProgrammes->first()->id;
            $this->loadUnits();
        }

        $this->date = now()->format('Y-m-d');
        $this->start_time = now()->format('H:i');
        $this->detectSlot();
    }

    // ── Watchers ──────────────────────────────────────────────────

    public function updatedProgrammeId(): void
    {
        $this->course_unit_id = null;
        $this->loadUnits();
    }

    public function updatedDate(): void
    {
        $this->isRetroactive = $this->date < now()->format('Y-m-d');
        $this->checkDuplicate();
    }

    public function updatedCourseUnitId(): void
    {
        $this->checkDuplicate();
    }

    public function updatedSessionSlot(): void
    {
        $this->checkDuplicate();
    }

    public function updatedMode(): void
    {
        if ($this->mode === 'online') {
            $this->venue = '';
        }
    }

    public function updatedStartTime(): void
    {
        $this->detectSlot();
    }

    // ── Helpers ───────────────────────────────────────────────────

    private function loadUnits(): void
    {
        if (!$this->programme_id) {
            $this->availableUnits = [];
            return;
        }

        $activeSem  = Semester::where('is_active', true)->first();
        $activeYear = AcademicYear::where('is_active', true)->first();

        if (!$activeSem || !$activeYear) {
            $this->availableUnits = [];
            return;
        }

        // Units belonging to this programme for the active semester number
        $this->availableUnits = CourseUnit::where('programme_id', $this->programme_id)
            ->where('semester_number', (int) substr($activeSem->name, -1)) // "Semester 1" → 1
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'code'])
            ->toArray();
    }

    private function detectSlot(): void
    {
        if (!$this->start_time) return;

        $hour = (int) explode(':', $this->start_time)[0];

        $this->session_slot = match(true) {
            $hour >= 5  && $hour < 12 => 'morning',
            $hour >= 12 && $hour < 17 => 'afternoon',
            default                    => 'evening',
        };
    }

    private function checkDuplicate(): void
    {
        $this->duplicateWarning = false;

        if (!$this->course_unit_id || !$this->date || !$this->session_slot) return;

        $activeYear = AcademicYear::where('is_active', true)->first();
        $activeSem  = Semester::where('is_active', true)->first();

        if (!$activeYear || !$activeSem) return;

        $this->duplicateWarning = LectureSession::where('course_unit_id', $this->course_unit_id)
            ->where('date', $this->date)
            ->where('session_slot', $this->session_slot)
            ->where('academic_year_id', $activeYear->id)
            ->where('semester_id', $activeSem->id)
            ->exists();
    }

    // ── Validation rules ──────────────────────────────────────────

    protected function rules(): array
    {
        return [
            'programme_id'   => 'required|exists:programmes,id',
            'course_unit_id' => 'required|exists:course_units,id',
            'lecturer_id'    => 'required|exists:lecturers,id',
            'date'           => 'required|date',
            'start_time'     => 'required',
            'end_time'       => 'nullable',
            'session_slot'   => 'required|in:morning,afternoon,evening',
            'mode'           => 'required|in:physical,online',
            'venue'          => 'nullable|string|max:150',
            'week_number'    => 'nullable|integer|min:1|max:52',
            'topic'          => 'nullable|string|max:200',
            'notes'          => 'nullable|string|max:1000',
        ];
    }

    // ── Actions ───────────────────────────────────────────────────

    public function save(): void
    {
        $this->validate();

        if ($this->duplicateWarning) {
            // Coordinator confirmed despite warning — allow it
        }

        $activeYear = AcademicYear::where('is_active', true)->firstOrFail();
        $activeSem  = Semester::where('is_active', true)->firstOrFail();

        $session = LectureSession::create([
            'course_unit_id'   => $this->course_unit_id,
            'academic_year_id' => $activeYear->id,
            'semester_id'      => $activeSem->id,
            'lecturer_id'      => $this->lecturer_id,
            'coordinator_id'   => Auth::id(),
            'date'             => $this->date,
            'start_time'       => $this->start_time,
            'end_time'         => $this->end_time ?: null,
            'session_slot'     => $this->session_slot,
            'mode'             => $this->mode,
            'venue'            => $this->venue ?: null,
            'week_number'      => $this->week_number,
            'topic'            => $this->topic ?: null,
            'notes'            => $this->notes ?: null,
            'status'           => 'open',
        ]);

        // Redirect straight to marking page
        $this->redirect(route('coordinator.sessions.mark', $session->id), navigate: true);
    }

    public function render()
    {
        $userProgrammes = Auth::user()->programmes()->get();
        $lecturers      = Lecturer::where('is_active', true)->orderBy('name')->get();

        return view('livewire.coordinator.create-session', compact('userProgrammes', 'lecturers'))
            
            ->title('New Session');
    }
}
