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
        Schema::create('lecture_sessions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('course_unit_id')->constrained()->cascadeOnDelete();
    $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
    $table->foreignId('semester_id')->constrained()->cascadeOnDelete();
    $table->foreignId('lecturer_id')->constrained()->cascadeOnDelete();     // actual lecturer (may be substitute)
    $table->foreignId('coordinator_id')->constrained('users')->cascadeOnDelete();
    $table->date('date');
    $table->time('start_time');
    $table->time('end_time')->nullable();
    $table->enum('session_slot', ['morning', 'afternoon', 'evening']);
    $table->enum('mode', ['physical', 'online']);
    $table->string('venue')->nullable();        // null for online
    $table->unsignedTinyInteger('week_number')->nullable();
    $table->string('topic')->nullable();
    $table->text('notes')->nullable();
    $table->enum('status', ['open', 'closed'])->default('open');
    $table->foreignId('closed_by')->nullable()->constrained('users')->nullOnDelete();
    $table->timestamp('closed_at')->nullable();
    $table->timestamps();

    // Prevent duplicate sessions: same unit, same date, same slot
    $table->unique(
        ['course_unit_id', 'date', 'session_slot', 'academic_year_id', 'semester_id'],
        'unique_session'
    );

    // Performance indexes
    $table->index(['course_unit_id', 'academic_year_id', 'semester_id']);
    $table->index(['lecturer_id', 'academic_year_id', 'semester_id']);
    $table->index('date');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lecture_sessions');
    }
};
