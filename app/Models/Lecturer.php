<?php

namespace App\Models;

use App\Models\Department;
use App\Models\LectureSession;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lecturer extends Model
{
    protected $fillable = [
        'department_id', 'staff_number', 'name', 'email', 'phone', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function lectureSessions(): HasMany
    {
        return $this->hasMany(LectureSession::class);
    }

    // Total hours taught in a given academic year + semester
    public function totalHoursTaught(int $academicYearId, int $semesterId): float
    {
        return $this->lectureSessions()
            ->where('academic_year_id', $academicYearId)
            ->where('semester_id', $semesterId)
            ->whereNotNull('end_time')
            ->get()
            ->sum(fn($s) => $s->duration_hours);
    }
}
