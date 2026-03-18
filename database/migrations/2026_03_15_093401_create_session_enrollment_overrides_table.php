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
        Schema::create('session_enrollment_overrides', function (Blueprint $table) {
    $table->id();
    $table->foreignId('lecture_session_id')->constrained()->cascadeOnDelete();
    $table->foreignId('student_id')->constrained()->cascadeOnDelete();
    $table->foreignId('added_by')->constrained('users')->cascadeOnDelete();
    $table->enum('reason', ['retake', 'cross_cutting', 'other']);
    $table->boolean('persisted_to_enrollment')->default(false); // true = enrollment record was created
    $table->timestamps();

    $table->unique(['lecture_session_id', 'student_id'], 'unique_override');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('session_enrollment_overrides');
    }
};
