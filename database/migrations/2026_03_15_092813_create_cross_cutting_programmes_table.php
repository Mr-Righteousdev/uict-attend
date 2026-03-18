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
        Schema::create('cross_cutting_programme', function (Blueprint $table) {
    $table->id();
    $table->foreignId('course_unit_id')->constrained()->cascadeOnDelete();
    $table->foreignId('programme_id')->constrained()->cascadeOnDelete();
    $table->timestamps();

    $table->unique(['course_unit_id', 'programme_id']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cross_cutting_programmes');
    }
};
