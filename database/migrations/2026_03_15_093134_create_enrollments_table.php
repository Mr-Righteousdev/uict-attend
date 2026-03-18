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
        Schema::create('enrollments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('student_id')->constrained()->cascadeOnDelete();
    $table->foreignId('course_unit_id')->constrained()->cascadeOnDelete();
    $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
    $table->foreignId('semester_id')->constrained()->cascadeOnDelete();
    $table->enum('enrollment_type', ['regular', 'retake', 'deferral', 'cross_cutting'])
          ->default('regular');
    $table->foreignId('added_by')->constrained('users')->cascadeOnDelete();
    $table->text('notes')->nullable();
    $table->timestamps();

    // A student can only be enrolled once per unit per academic year per semester
    $table->unique(
        ['student_id', 'course_unit_id', 'academic_year_id', 'semester_id'],
        'unique_enrollment'
    );
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
