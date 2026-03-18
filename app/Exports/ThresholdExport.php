<?php

namespace App\Exports;

use App\Models\AttendanceRecord;
use App\Models\Enrollment;
use App\Models\LectureSession;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;

class ThresholdExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    use StyledHeadings;

    public function __construct(private array $filters) {}

    public function title(): string
    {
        return 'Threshold Report';
    }

    public function headings(): array
    {
        return ['#', 'Student', 'Reg. No.', 'Programme', 'Course Unit', 'Code', 'Present', 'Total Sessions', 'Attendance %'];
    }

    public function collection()
    {
        $sessionsByUnit = LectureSession::where('status', 'closed')
            ->when($this->filters['academic_year_id'] ?? null, fn ($q) => $q->where('academic_year_id', $this->filters['academic_year_id'] ?? null))
            ->when($this->filters['semester_id'] ?? null, fn ($q) => $q->where('semester_id', $this->filters['semester_id'] ?? null))
            ->when($this->filters['date_from'] ?? null, fn ($q) => $q->whereDate('date', '>=', $this->filters['date_from'] ?? null))
            ->when($this->filters['date_to'] ?? null, fn ($q) => $q->whereDate('date', '<=', $this->filters['date_to'] ?? null))
            ->get()->groupBy('course_unit_id');

        $enrollments = Enrollment::with(['student.programme', 'courseUnit'])
            ->when($this->filters['academic_year_id'] ?? null, fn ($q) => $q->where('academic_year_id', $this->filters['academic_year_id'] ?? null))
            ->when($this->filters['semester_id'] ?? null, fn ($q) => $q->where('semester_id', $this->filters['semester_id'] ?? null))
            ->when($this->filters['programme_id'] ?? null, fn ($q) => $q->whereHas('courseUnit', fn ($uq) => $uq->where('programme_id', $this->filters['programme_id'] ?? null)))
            ->when($this->filters['course_unit_id'] ?? null, fn ($q) => $q->where('course_unit_id', $this->filters['course_unit_id'] ?? null))
            ->get();

        $results = collect();
        $i = 1;

        foreach ($enrollments as $enrollment) {
            $unitSessionIds = $sessionsByUnit->get($enrollment->course_unit_id, collect())->pluck('id');
            $totalSessions = $unitSessionIds->count();
            if ($totalSessions === 0) {
                continue;
            }

            $present = AttendanceRecord::whereIn('lecture_session_id', $unitSessionIds)
                ->where('student_id', $enrollment->student_id)
                ->whereIn('status', ['present', 'late'])->count();
            $pct = round(($present / $totalSessions) * 100, 1);

            $direction = $this->filters['threshold_direction'] ?? 'below';
            $threshold = $this->filters['threshold_percent'] ?? 75;
            $passes = $direction === 'below' ? $pct < $threshold : $pct >= $threshold;

            if ($passes) {
                $results->push((object) [
                    'index' => $i++,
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

    public function map($row): array
    {
        return [$row->index, $row->student_name, $row->registration_number, $row->programme, $row->unit_name, $row->unit_code, $row->present, $row->total_sessions, $row->percentage.'%'];
    }
}
