<?php

namespace App\Models;

use App\Models\Enrollment;
use App\Models\LectureSession;
use App\Models\Programme;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseUnit extends Model
{
    protected $fillable = [
        'programme_id', 'name', 'code', 'year_of_study',
        'semester_number', 'credit_units', 'is_cross_cutting', 'is_active',
    ];

    protected $casts = [
        'is_cross_cutting' => 'boolean',
        'is_active'        => 'boolean',
    ];

    public function programme(): BelongsTo
    {
        return $this->belongsTo(Programme::class);
    }

    // Additional programmes this cross-cutting unit is linked to
    public function crossCuttingProgrammes(): BelongsToMany
    {
        return $this->belongsToMany(Programme::class, 'cross_cutting_programme');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function lectureSessions(): HasMany
    {
        return $this->hasMany(LectureSession::class);
    }

    // All programmes this unit serves (own + cross-cutting)
    public function allProgrammes()
    {
        return Programme::where('id', $this->programme_id)
            ->orWhereHas('crossCuttingUnits', fn($q) => $q->where('course_unit_id', $this->id))
            ->get();
    }
}
