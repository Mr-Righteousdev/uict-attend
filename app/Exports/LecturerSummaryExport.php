<?php

namespace App\Exports;

use App\Exports\StyledHeadings;
use App\Models\LectureSession;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;



class LecturerSummaryExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    use StyledHeadings;

    public function __construct(private array $filters) {}

    public function title(): string { return 'Lecturer Summary'; }

    public function headings(): array
    {
        return [
            'Staff No.', 'Lecturer', 'Department',
            'Total Sessions', 'Closed Sessions', 'Total Hours',
            'Units Taught', 'Programmes',
        ];
    }

    public function collection()
    {
        return LectureSession::with(['lecturer.department', 'courseUnit.programme'])
            ->when($this->filters['academic_year_id'], fn($q) => $q->where('academic_year_id', $this->filters['academic_year_id']))
            ->when($this->filters['semester_id'],      fn($q) => $q->where('semester_id', $this->filters['semester_id']))
            ->when($this->filters['department_id'],    fn($q) => $q->whereHas('lecturer', fn($lq) =>
                $lq->where('department_id', $this->filters['department_id'])))
            ->when($this->filters['date_from'],        fn($q) => $q->whereDate('date', '>=', $this->filters['date_from']))
            ->when($this->filters['date_to'],          fn($q) => $q->whereDate('date', '<=', $this->filters['date_to']))
            ->get()
            ->groupBy('lecturer_id')
            ->map(function($sessions) {
                $lecturer = $sessions->first()->lecturer;
                return (object)[
                    'staff_number'    => $lecturer->staff_number,
                    'name'            => $lecturer->name,
                    'department'      => $lecturer->department?->name ?? '—',
                    'total_sessions'  => $sessions->count(),
                    'closed_sessions' => $sessions->where('status', 'closed')->count(),
                    'total_hours'     => round($sessions->sum('duration_hours'), 1),
                    'units_taught'    => $sessions->pluck('course_unit_id')->unique()->count(),
                    'programmes'      => $sessions->pluck('courseUnit.programme.code')->filter()->unique()->implode(', '),
                ];
            })
            ->sortByDesc('total_sessions')
            ->values();
    }

    public function map($row): array
    {
        return [
            $row->staff_number,
            $row->name,
            $row->department,
            $row->total_sessions,
            $row->closed_sessions,
            $row->total_hours,
            $row->units_taught,
            $row->programmes,
        ];
    }
}
