<?php

namespace App\Exports;

use App\Models\LectureSession;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;

class SessionHistoryExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    use StyledHeadings;

    public function __construct(private array $filters) {}

    public function title(): string
    {
        return 'Session History';
    }

    public function headings(): array
    {
        return [
            'Date', 'Slot', 'Course Unit', 'Code', 'Lecturer',
            'Mode', 'Venue', 'Topic', 'Week', 'Present', 'Absent',
            'Total', 'Duration (hrs)', 'Status', 'Retroactive',
        ];
    }

    public function collection()
    {
        return LectureSession::with(['courseUnit', 'lecturer'])
            ->when($this->filters['academic_year_id'] ?? null, fn ($q) => $q->where('academic_year_id', $this->filters['academic_year_id'] ?? null))
            ->when($this->filters['semester_id'] ?? null, fn ($q) => $q->where('semester_id', $this->filters['semester_id'] ?? null))
            ->when(isset($this->filters['course_unit_id']) && $this->filters['course_unit_id'],
                fn ($q) => $q->where('course_unit_id', $this->filters['course_unit_id']))
            ->when(isset($this->filters['coordinator_id']) && $this->filters['coordinator_id'],
                fn ($q) => $q->where('coordinator_id', $this->filters['coordinator_id']))
            ->withCount([
                'attendanceRecords as present_count' => fn ($q) => $q->whereIn('status', ['present', 'late']),
                'attendanceRecords as absent_count' => fn ($q) => $q->where('status', 'absent'),
                'attendanceRecords as total_count',
            ])
            ->orderByDesc('date')
            ->get();
    }

    public function map($session): array
    {
        return [
            $session->date->format('d/m/Y'),
            ucfirst($session->session_slot),
            $session->courseUnit->name,
            $session->courseUnit->code,
            $session->lecturer->name,
            ucfirst($session->mode),
            $session->venue ?? '—',
            $session->topic ?? '—',
            $session->week_number ?? '—',
            $session->present_count,
            $session->absent_count,
            $session->total_count,
            $session->duration_hours ?: '—',
            ucfirst($session->status),
            $session->is_retroactive ? 'Yes' : 'No',
        ];
    }
}
