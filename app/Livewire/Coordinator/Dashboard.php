<?php

namespace App\Livewire\Coordinator;

use App\Models\AcademicYear;
use App\Models\LectureSession;
use App\Models\Semester;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $user        = Auth::user();
        $programmes  = $user->programmes()->with('courseUnits')->get();
        $activeSem   = Semester::where('is_active', true)->first();
        $activeYear  = AcademicYear::where('is_active', true)->first();

        // Sessions stats for this coordinator this semester
        $sessionsQuery = LectureSession::where('coordinator_id', $user->id);

        if ($activeSem && $activeYear) {
            $sessionsQuery->where('academic_year_id', $activeYear->id)
                          ->where('semester_id', $activeSem->id);
        }

        $totalSessions  = (clone $sessionsQuery)->count();
        $openSessions   = (clone $sessionsQuery)->where('status', 'open')->count();
        $closedSessions = (clone $sessionsQuery)->where('status', 'closed')->count();

        // Open sessions needing completion
        $pendingSessions = LectureSession::with(['courseUnit', 'lecturer'])
            ->where('coordinator_id', $user->id)
            ->where('status', 'open')
            ->latest()
            ->take(5)
            ->get();

        // Recent closed sessions
        $recentSessions = LectureSession::with(['courseUnit', 'lecturer'])
            ->where('coordinator_id', $user->id)
            ->where('status', 'closed')
            ->latest()
            ->take(5)
            ->get();

        return view('livewire.coordinator.dashboard', compact(
            'programmes', 'activeSem', 'activeYear',
            'totalSessions', 'openSessions', 'closedSessions',
            'pendingSessions', 'recentSessions'
        ))->title('Dashboard');
    }
}
