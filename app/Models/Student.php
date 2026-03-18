<?php

namespace App\Models;

use App\Models\AttendanceRecord;
use App\Models\Enrollment;
use App\Models\LectureSession;
use App\Models\Programme;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'programme_id', 'registration_number', 'name',
        'email', 'phone', 'year_of_study', 'intake', 'status',
    ];

    public function programme(): BelongsTo
    {
        return $this->belongsTo(Programme::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class);
    }

    // Attendance % for a specific unit in a given academic year + semester
    public function attendancePercentage(int $courseUnitId, int $academicYearId, int $semesterId): float
{
    $sessions = LectureSession::where('course_unit_id', $courseUnitId)
        ->where('academic_year_id', $academicYearId)
        ->where('semester_id', $semesterId)
        ->where('status', 'closed')
        ->pluck('id');

    if ($sessions->isEmpty()) return 0;

    $presentStatuses = \App\Helpers\Settings::lateCountsAsPresent()
        ? ['present', 'late']
        : ['present'];

    $present = $this->attendanceRecords()
        ->whereIn('lecture_session_id', $sessions)
        ->whereIn('status', $presentStatuses)
        ->count();

    return round(($present / $sessions->count()) * 100, 2);
}
}
