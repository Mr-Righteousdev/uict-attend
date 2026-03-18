<?php

namespace App\Models;

use App\Models\CourseUnit;
use App\Models\Department;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Programme extends Model
{
    protected $fillable = [
        'department_id', 'name', 'code', 'level', 'duration_years', 'is_active',
    ];

    protected $casts = [
        'is_active'      => 'boolean',
        'duration_years' => 'integer',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function courseUnits(): HasMany
    {
        return $this->hasMany(CourseUnit::class);
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    // Coordinators assigned to this programme
    public function coordinators(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'coordinator_programmes');
    }

    // Cross-cutting units from other programmes assigned here
    public function crossCuttingUnits(): BelongsToMany
    {
        return $this->belongsToMany(CourseUnit::class, 'cross_cutting_programme');
    }

    // All units relevant to this programme (own + cross-cutting)
    public function allUnits()
    {
        return CourseUnit::where('programme_id', $this->id)
            ->orWhereHas('crossCuttingProgrammes', fn($q) => $q->where('programme_id', $this->id))
            ->get();
    }
}
