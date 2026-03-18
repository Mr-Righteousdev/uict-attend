<?php

namespace App\Exports;

use App\Models\AttendanceRecord;
use App\Models\CourseUnit;
use App\Models\Enrollment;
use App\Models\LectureSession;
use App\Models\Programme;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;

class CrossProgrammeExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    use StyledHeadings;

    public function __construct(private array $filters) {}

    public function title(): string
    {
        return 'Cross-Programme Attendance';
    }

    public function headings(): array
    {
        return ['Code', 'Programme', 'Department', 'Level', 'Enrolled', 'Total Sessions', 'Closed Sessions', 'Avg Attendance %'];
    }

    public function collection()
    {
        return Programme::with('department')->where('is_active', true)->get()
            ->map(function ($programme) {
                $unitIds = CourseUnit::where('programme_id', $programme->id)->pluck('id');
                $closedIds = LectureSession::whereIn('course_unit_id', $unitIds)
                    ->when($this->filters['academic_year_id'] ?? null, fn ($q) => $q->where('academic_year_id', $this->filters['academic_year_id'] ?? null))
                    ->when($this->filters['semester_id'] ?? null, fn ($q) => $q->where('semester_id', $this->filters['semester_id'] ?? null))
                    ->where('status', 'closed')->pluck('id');

                $present = $closedIds->isNotEmpty()
                    ? AttendanceRecord::whereIn('lecture_session_id', $closedIds)->whereIn('status', ['present', 'late'])->count()
                    : 0;
                $total = $closedIds->isNotEmpty()
                    ? AttendanceRecord::whereIn('lecture_session_id', $closedIds)->count()
                    : 0;
                $avg = $total > 0 ? round(($present / $total) * 100, 1) : '—';

                $enrolled = Enrollment::whereIn('course_unit_id', $unitIds)
                    ->when($this->filters['academic_year_id'] ?? null, fn ($q) => $q->where('academic_year_id', $this->filters['academic_year_id'] ?? null))
                    ->when($this->filters['semester_id'] ?? null, fn ($q) => $q->where('semester_id', $this->filters['semester_id'] ?? null))
                    ->distinct('student_id')->count();

                return (object) [
                    'code' => $programme->code,
                    'name' => $programme->name,
                    'department' => $programme->department->name,
                    'level' => ucfirst($programme->level),
                    'enrolled' => $enrolled,
                    'total_sessions' => LectureSession::whereIn('course_unit_id', $unitIds)
                        ->when($this->filters['academic_year_id'] ?? null, fn ($q) => $q->where('academic_year_id', $this->filters['academic_year_id'] ?? null))
                        ->when($this->filters['semester_id'] ?? null, fn ($q) => $q->where('semester_id', $this->filters['semester_id'] ?? null))
                        ->count(),
                    'closed_sessions' => $closedIds->count(),
                    'avg_attendance' => $avg,
                ];
            })
            ->sortByDesc('avg_attendance')
            ->values();
    }

    public function map($row): array
    {
        return [$row->code, $row->name, $row->department, $row->level, $row->enrolled, $row->total_sessions, $row->closed_sessions, $row->avg_attendance];
    }
}
