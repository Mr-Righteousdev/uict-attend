<?php

namespace App\Exports;

use App\Models\CourseUnit;
use App\Models\LectureSession;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;


class BulkSessionsExport implements WithMultipleSheets
{
    public function __construct(private array $filters) {}

    public function sheets(): array
    {
        $unitIds = CourseUnit::when($this->filters['programme_id'], fn($q) =>
            $q->where('programme_id', $this->filters['programme_id'])
        )->pluck('id');

        $units = CourseUnit::whereIn('id', $unitIds)->get();
        $sheets = [];

        foreach ($units as $unit) {
            $sessions = LectureSession::with(['lecturer', 'coordinator'])
                ->where('course_unit_id', $unit->id)
                ->when($this->filters['academic_year_id'], fn($q) => $q->where('academic_year_id', $this->filters['academic_year_id']))
                ->when($this->filters['semester_id'],      fn($q) => $q->where('semester_id', $this->filters['semester_id']))
                ->orderBy('date')
                ->get();

            if ($sessions->isNotEmpty()) {
                $sheets[] = new SingleUnitSessionSheet($unit, $sessions);
            }
        }

        return $sheets;
    }
}
