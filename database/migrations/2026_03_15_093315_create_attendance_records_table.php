<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('attendance_records', function (Blueprint $table) {
    $table->id();
    $table->foreignId('lecture_session_id')->constrained()->cascadeOnDelete();
    $table->foreignId('student_id')->constrained()->cascadeOnDelete();
    $table->enum('status', ['present', 'absent', 'late', 'excused'])->default('absent');
    $table->foreignId('marked_by')->constrained('users')->cascadeOnDelete();
    $table->timestamp('marked_at')->nullable();
    $table->text('notes')->nullable();          // e.g. reason for excused absence
    $table->timestamps();

    // One record per student per session
    $table->unique(['lecture_session_id', 'student_id'], 'unique_attendance');

    // Heavy query indexes — reports hit these constantly
    $table->index(['lecture_session_id', 'status']);
    $table->index(['student_id', 'lecture_session_id']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_records');
    }
};
