<?php

// ============================================================
// SESSIONS INDEX  (app/Livewire/Coordinator/SessionsIndex.php)
// ============================================================

namespace App\Livewire\Coordinator;

use App\Models\AcademicYear;
use App\Models\LectureSession;
use App\Models\Semester;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class SessionsIndex extends Component
{
    use WithPagination;

    public string $search       = '';
    public string $filterStatus = '';
    public string $filterUnit   = '';
    public string $filterSlot   = '';

    public function updatedSearch(): void { $this->resetPage(); }
    public function updatedFilterStatus(): void { $this->resetPage(); }
    public function updatedFilterUnit(): void { $this->resetPage(); }
    public function updatedFilterSlot(): void { $this->resetPage(); }

    public function render()
    {
        $user       = Auth::user();
        $activeYear = AcademicYear::where('is_active', true)->first();
        $activeSem  = Semester::where('is_active', true)->first();

        // Get programme IDs this coordinator manages
        $programmeIds = $user->programmes()->pluck('programmes.id');

        // Get course unit IDs in those programmes
        $unitIds = \App\Models\CourseUnit::whereIn('programme_id', $programmeIds)
            ->pluck('id');

        $sessions = LectureSession::with(['courseUnit', 'lecturer'])
            ->whereIn('course_unit_id', $unitIds)
            ->where('coordinator_id', $user->id)
            ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
            ->when($activeSem,  fn($q) => $q->where('semester_id', $activeSem->id))
            ->when($this->search, fn($q) => $q->whereHas('courseUnit', fn($sq) =>
                $sq->where('name', 'like', "%{$this->search}%")
                   ->orWhere('code', 'like', "%{$this->search}%")))
            ->when($this->filterStatus, fn($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterUnit,   fn($q) => $q->where('course_unit_id', $this->filterUnit))
            ->when($this->filterSlot,   fn($q) => $q->where('session_slot', $this->filterSlot))
            ->orderByDesc('date')
            ->orderByDesc('start_time')
            ->paginate(20);

        // Units for filter dropdown
        $myUnits = \App\Models\CourseUnit::whereIn('id', $unitIds)
            ->orderBy('name')->get(['id', 'name', 'code']);

        return view('livewire.coordinator.sessions-index', compact('sessions', 'myUnits', 'activeSem', 'activeYear'))
            
            ->title('Sessions');
    }
}


// ============================================================
// routes/web.php  — Coordinator route group
// Add these to your existing coordinator middleware group
// ============================================================
//
// use App\Livewire\Coordinator\Dashboard;
// use App\Livewire\Coordinator\CreateSession;
// use App\Livewire\Coordinator\MarkAttendance;
// use App\Livewire\Coordinator\SessionsIndex;
//
// Route::middleware(['auth', 'role:coordinator'])
//     ->prefix('coordinator')
//     ->name('coordinator.')
//     ->group(function () {
//
//     Route::get('/dashboard', Dashboard::class)->name('dashboard');
//
//     Route::get('/sessions',         SessionsIndex::class)->name('sessions.index');
//     Route::get('/sessions/create',  CreateSession::class)->name('sessions.create');
//     Route::get('/sessions/{session}/mark', MarkAttendance::class)->name('sessions.mark');
//
//     // Stub for Sprint 6
//     Route::get('/reports', fn() => 'Sprint 6')->name('reports.index');
// });
//
// ============================================================
// File placement summary
// ============================================================
//
// Livewire classes:
//   app/Livewire/Coordinator/Dashboard.php
//   app/Livewire/Coordinator/CreateSession.php
//   app/Livewire/Coordinator/MarkAttendance.php
//   app/Livewire/Coordinator/SessionsIndex.php
//
// Blade views:
//   resources/views/livewire/coordinator/dashboard.blade.php
//   resources/views/livewire/coordinator/create-session.blade.php
//   resources/views/livewire/coordinator/mark-attendance.blade.php
//   resources/views/livewire/coordinator/sessions-index.blade.php
//
// Layout:
//   resources/views/layouts/coordinator.blade.php
//
// ============================================================
