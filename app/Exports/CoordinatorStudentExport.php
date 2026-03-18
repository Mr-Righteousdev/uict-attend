<?php

namespace App\Exports;

use App\Exports\StyledHeadings;
use App\Models\AttendanceRecord;
use App\Models\Enrollment;
use App\Models\LectureSession;
use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;


class CoordinatorStudentExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    use StyledHeadings;

    public function __construct(private array $filters) {}

    public function title(): string { return 'Student Attendance'; }

    public function headings(): array
    {
        return [
            '#', 'Student', 'Registration No.', 'Present',
            'Absent', 'Late', 'Excused', 'Total Sessions', 'Attendance %',
        ];
    }

    public function collection()
    {
        $courseUnitId   = $this->filters['course_unit_id'] ?? null;
        $academicYearId = $this->filters['academic_year_id'] ?? null;
        $semesterId     = $this->filters['semester_id'] ?? null;

        if (!$courseUnitId || !$academicYearId || !$semesterId) return collect();

        $sessionIds = LectureSession::where('course_unit_id', $courseUnitId)
            ->where('academic_year_id', $academicYearId)
            ->where('semester_id', $semesterId)
            ->where('status', 'closed')
            ->when(isset($this->filters['date_from']) && $this->filters['date_from'],
                fn($q) => $q->whereDate('date', '>=', $this->filters['date_from']))
            ->when(isset($this->filters['date_to']) && $this->filters['date_to'],
                fn($q) => $q->whereDate('date', '<=', $this->filters['date_to']))
            ->pluck('id');

        $totalSessions = $sessionIds->count();
        if ($totalSessions === 0) return collect();

        $enrolledIds = Enrollment::where('course_unit_id', $courseUnitId)
            ->where('academic_year_id', $academicYearId)
            ->where('semester_id', $semesterId)
            ->pluck('student_id');

        $students = Student::whereIn('id', $enrolledIds)->orderBy('name')->get();
        $records  = AttendanceRecord::whereIn('lecture_session_id', $sessionIds)
            ->whereIn('student_id', $enrolledIds)
            ->get()
            ->groupBy('student_id');

        return $students->map(function($student, $index) use ($records, $totalSessions) {
            $sr      = $records->get($student->id, collect());
            $present = $sr->whereIn('status', ['present', 'late'])->count();
            return (object)[
                'index'               => $index + 1,
                'name'                => $student->name,
                'registration_number' => $student->registration_number,
                'present'             => $present,
                'absent'              => $sr->where('status', 'absent')->count(),
                'late'                => $sr->where('status', 'late')->count(),
                'excused'             => $sr->where('status', 'excused')->count(),
                'total_sessions'      => $totalSessions,
                'percentage'          => $totalSessions > 0 ? round(($present / $totalSessions) * 100, 1) : 0,
            ];
        });
    }

    public function map($row): array
    {
        return [
            $row->index,
            $row->name,
            $row->registration_number,
            $row->present,
            $row->absent,
            $row->late,
            $row->excused,
            $row->total_sessions,
            $row->percentage . '%',
        ];
    }
}
