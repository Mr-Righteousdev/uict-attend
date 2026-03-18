<?php

namespace App\Exports;

use App\Exports\StyledHeadings;
use App\Models\AttendanceRecord;
use App\Models\Enrollment;
use App\Models\LectureSession;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;


class StudentAttendanceExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    use StyledHeadings;

    public function __construct(private array $filters) {}

    public function title(): string { return 'Student Attendance'; }

    public function headings(): array
    {
        return ['Course Unit', 'Code', 'Programme', 'Academic Year', 'Semester', 'Type', 'Present', 'Absent', 'Late', 'Excused', 'Total Sessions', 'Attendance %'];
    }

    public function collection()
    {
        $studentId = $this->filters['student_id'];
        if (!$studentId) return collect();

        return Enrollment::with(['courseUnit.programme', 'academicYear', 'semester'])
            ->where('student_id', $studentId)
            ->when($this->filters['academic_year_id'], fn($q) => $q->where('academic_year_id', $this->filters['academic_year_id']))
            ->when($this->filters['semester_id'],      fn($q) => $q->where('semester_id', $this->filters['semester_id']))
            ->get()
            ->map(function($enrollment) use ($studentId) {
                $sessionIds = LectureSession::where('course_unit_id', $enrollment->course_unit_id)
                    ->where('academic_year_id', $enrollment->academic_year_id)
                    ->where('semester_id', $enrollment->semester_id)
                    ->where('status', 'closed')->pluck('id');

                $records  = AttendanceRecord::whereIn('lecture_session_id', $sessionIds)->where('student_id', $studentId)->get();
                $present  = $records->whereIn('status', ['present', 'late'])->count();
                $total    = $sessionIds->count();

                return (object)[
                    'unit_name'      => $enrollment->courseUnit->name,
                    'unit_code'      => $enrollment->courseUnit->code,
                    'programme'      => $enrollment->courseUnit->programme->code,
                    'academic_year'  => $enrollment->academicYear->name,
                    'semester'       => $enrollment->semester->name,
                    'type'           => ucfirst(str_replace('_', '-', $enrollment->enrollment_type)),
                    'present'        => $present,
                    'absent'         => $records->where('status', 'absent')->count(),
                    'late'           => $records->where('status', 'late')->count(),
                    'excused'        => $records->where('status', 'excused')->count(),
                    'total_sessions' => $total,
                    'percentage'     => $total > 0 ? round(($present / $total) * 100, 1) : 0,
                ];
            });
    }

    public function map($row): array
    {
        return [$row->unit_name, $row->unit_code, $row->programme, $row->academic_year, $row->semester, $row->type, $row->present, $row->absent, $row->late, $row->excused, $row->total_sessions, $row->percentage . '%'];
    }
}
