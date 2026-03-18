<?php

namespace App\Models;

use App\Models\LectureSession;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SessionEnrollmentOverride extends Model
{
    protected $fillable = [
        'lecture_session_id', 'student_id',
        'added_by', 'reason', 'persisted_to_enrollment',
    ];

    protected $casts = [
        'persisted_to_enrollment' => 'boolean',
    ];

    public function lectureSession(): BelongsTo
    {
        return $this->belongsTo(LectureSession::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function addedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'added_by');
    }
}
