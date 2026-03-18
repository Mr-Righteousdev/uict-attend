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
        Schema::create('course_units', function (Blueprint $table) {
    $table->id();
    $table->foreignId('programme_id')->constrained()->cascadeOnDelete();
    $table->string('name');
    $table->string('code')->unique();           // e.g. "CSC101"
    $table->unsignedTinyInteger('year_of_study');
    $table->unsignedTinyInteger('semester_number');// 1 or 2 — template, not a FK
    $table->unsignedTinyInteger('credit_units')->default(3);
    $table->boolean('is_cross_cutting')->default(false);
    $table->boolean('is_active')->default(true);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_units');
    }
};
