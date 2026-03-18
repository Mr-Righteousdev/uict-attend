<?php

namespace App\Models;

use App\Models\AcademicYear;
use App\Models\AttendanceRecord;
use App\Models\CourseUnit;
use App\Models\Lecturer;
use App\Models\Semester;
use App\Models\SessionEnrollmentOverride;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LectureSession extends Model
{
    protected $fillable = [
        'course_unit_id', 'academic_year_id', 'semester_id',
        'lecturer_id', 'coordinator_id',
        'date', 'start_time', 'end_time',
        'session_slot', 'mode', 'venue',
        'week_number', 'topic', 'notes',
        'status', 'closed_by', 'closed_at',
    ];

    protected $casts = [
        'date'      => 'date',
        'closed_at' => 'datetime',
    ];

    public function courseUnit(): BelongsTo
    {
        return $this->belongsTo(CourseUnit::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function lecturer(): BelongsTo
    {
        return $this->belongsTo(Lecturer::class);
    }

    public function coordinator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'coordinator_id');
    }

    public function closedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class);
    }

    public function overrides(): HasMany
    {
        return $this->hasMany(SessionEnrollmentOverride::class);
    }

    // Duration in hours (for lecturer hours report)
    public function getDurationHoursAttribute(): float
    {
        if (!$this->end_time || !$this->start_time) return 0;

        $start = \Carbon\Carbon::parse($this->start_time);
        $end   = \Carbon\Carbon::parse($this->end_time);

        return round($start->diffInMinutes($end) / 60, 2);
    }

    // Was this session recorded after its date? (retroactive flag)
    public function getIsRetroactiveAttribute(): bool
    {
        return $this->created_at->toDateString() > $this->date->toDateString();
    }

    // Scopes
    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeClosed($query)
    {
        return $query->where('status', 'closed');
    }

    public function scopeForSemester($query, int $academicYearId, int $semesterId)
    {
        return $query->where('academic_year_id', $academicYearId)
                     ->where('semester_id', $semesterId);
    }
}
