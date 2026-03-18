<?php

namespace App\Http\Controllers;

use App\Exports\CrossProgrammeExport;
use App\Exports\LecturerSummaryExport;
use App\Exports\StudentAttendanceExport;
use App\Exports\ThresholdExport;
use App\Models\AcademicYear;
use App\Models\AttendanceRecord;
use App\Models\CourseUnit;
use App\Models\Enrollment;
use App\Models\LectureSession;
use App\Models\Programme;
use App\Models\Semester;
use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    // ── Shared filter builder ─────────────────────────────────────

    private function filters(Request $request): array
    {
        return [
            'academic_year_id'    => $request->integer('academic_year_id') ?: null,
            'semester_id'         => $request->integer('semester_id') ?: null,
            'department_id'       => $request->integer('department_id') ?: null,
            'programme_id'        => $request->integer('programme_id') ?: null,
            'student_id'          => $request->integer('student_id') ?: null,
            'threshold_percent'   => $request->integer('threshold_percent', 75),
            'threshold_direction' => $request->string('threshold_direction', 'below'),
            'date_from'           => $request->string('date_from') ?: null,
            'date_to'             => $request->string('date_to') ?: null,
        ];
    }

    // ── Label helpers for filenames / headers ─────────────────────

    private function periodLabel(array $filters): string
    {
        $ay  = $filters['academic_year_id']
            ? AcademicYear::find($filters['academic_year_id'])?->name
            : 'All Years';
        $sem = $filters['semester_id']
            ? Semester::find($filters['semester_id'])?->name
            : 'All Semesters';
        return "{$ay} — {$sem}";
    }

    private function instituteName(): string
{
    return \App\Helpers\Settings::instituteName();
}

    // ── EXCEL EXPORTS ─────────────────────────────────────────────

    public function excelLecturer(Request $request)
    {
        $filters  = $this->filters($request);
        $filename = 'lecturer-summary-' . now()->format('Y-m-d') . '.xlsx';
        return Excel::download(new LecturerSummaryExport($filters), $filename);
    }

    public function excelCross(Request $request)
    {
        $filters  = $this->filters($request);
        $filename = 'cross-programme-' . now()->format('Y-m-d') . '.xlsx';
        return Excel::download(new CrossProgrammeExport($filters), $filename);
    }

    public function excelStudent(Request $request)
    {
        $filters  = $this->filters($request);
        $filename = 'student-attendance-' . now()->format('Y-m-d') . '.xlsx';
        return Excel::download(new StudentAttendanceExport($filters), $filename);
    }

    public function excelThreshold(Request $request)
    {
        $filters  = $this->filters($request);
        $filename = 'threshold-report-' . now()->format('Y-m-d') . '.xlsx';
        return Excel::download(new ThresholdExport($filters), $filename);
    }

    // Coordinator exports (session history + student attendance per unit)
    public function excelSessionHistory(Request $request)
    {
        $filters  = $this->filters($request);
        $filename = 'session-history-' . now()->format('Y-m-d') . '.xlsx';
        return Excel::download(new \App\Exports\SessionHistoryExport($filters), $filename);
    }

    public function excelCoordinatorStudents(Request $request)
    {
        $filters  = $this->filters($request);
        $filename = 'student-attendance-unit-' . now()->format('Y-m-d') . '.xlsx';
        return Excel::download(new \App\Exports\CoordinatorStudentExport($filters), $filename);
    }



    // ── PDF EXPORTS ───────────────────────────────────────────────

    public function pdfLecturer(Request $request)
    {
        $filters  = $this->filters($request);
        $export   = new LecturerSummaryExport($filters);
        $rows     = $export->collection();

        $pdf = Pdf::loadView('exports.lecturer-summary', [
            'rows'          => $rows,
            'period'        => $this->periodLabel($filters),
            'institute'     => $this->instituteName(),
            'generated_at'  => now()->format('d M Y H:i'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('lecturer-summary-' . now()->format('Y-m-d') . '.pdf');
    }

    public function pdfCross(Request $request)
    {
        $filters  = $this->filters($request);
        $export   = new CrossProgrammeExport($filters);
        $rows     = $export->collection();

        $pdf = Pdf::loadView('exports.cross-programme', [
            'rows'         => $rows,
            'period'       => $this->periodLabel($filters),
            'institute'    => $this->instituteName(),
            'generated_at' => now()->format('d M Y H:i'),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('cross-programme-' . now()->format('Y-m-d') . '.pdf');
    }

    public function pdfThreshold(Request $request)
    {
        $filters  = $this->filters($request);
        $export   = new ThresholdExport($filters);
        $rows     = $export->collection();

        $pdf = Pdf::loadView('exports.threshold', [
            'rows'         => $rows,
            'period'       => $this->periodLabel($filters),
            'institute'    => $this->instituteName(),
            'threshold'    => $filters['threshold_percent'],
            'direction'    => $filters['threshold_direction'],
            'generated_at' => now()->format('d M Y H:i'),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('threshold-report-' . now()->format('Y-m-d') . '.pdf');
    }

    public function pdfStudent(Request $request)
    {
        $filters = $this->filters($request);
        $student = Student::with('programme')->find($filters['student_id']);

        if (!$student) abort(404);

        $export = new StudentAttendanceExport($filters);
        $rows   = $export->collection();

        $pdf = Pdf::loadView('exports.student-attendance', [
            'rows'         => $rows,
            'student'      => $student,
            'period'       => $this->periodLabel($filters),
            'institute'    => $this->instituteName(),
            'generated_at' => now()->format('d M Y H:i'),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('student-' . $student->registration_number . '-' . now()->format('Y-m-d') . '.pdf');
    }
}
