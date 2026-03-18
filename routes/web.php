<?php

use App\Http\Controllers\ExportController;
use App\Livewire\Admin\AcademicYears;
use App\Livewire\Admin\CourseUnits;
use App\Livewire\Admin\Departments;
use App\Livewire\Admin\Enrollments;
use App\Livewire\Admin\Lecturers;
use App\Livewire\Admin\Programmes;
use App\Livewire\Admin\Reports;
use App\Livewire\Admin\Settings;
use App\Livewire\Admin\Students;
use App\Livewire\Admin\Users;
use App\Livewire\Coordinator\CreateSession;
use App\Livewire\Coordinator\Dashboard;
use App\Livewire\Coordinator\MarkAttendance;
use App\Livewire\Coordinator\SessionsIndex;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

Route::middleware(['auth', 'role:super_admin|registrar'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard (stub for now — Sprint 9)
    Route::get('/users', Users::class)->name('users.index');
    Route::get('/dashboard', App\Livewire\Admin\Dashboard::class)->name('dashboard');

    // ── Master Data ──────────────────────────────────────────────
    Route::get('/academic-years', AcademicYears::class)->name('academic-years');
    Route::get('/departments', Departments::class)->name('departments');
    Route::get('/programmes', Programmes::class)->name('programmes');
    Route::get('/course-units', CourseUnits::class)->name('course-units');
    Route::get('/lecturers', Lecturers::class)->name('lecturers');
    Route::get('/students', Students::class)->name('students');
    Route::get('/enrollments', Enrollments::class)->name('enrollments');

    // Excel
    Route::get('/excel/lecturer', [ExportController::class, 'excelLecturer'])->name('excel.lecturer');
    Route::get('/excel/cross', [ExportController::class, 'excelCross'])->name('excel.cross');
    Route::get('/excel/student', [ExportController::class, 'excelStudent'])->name('excel.student');
    Route::get('/excel/threshold', [ExportController::class, 'excelThreshold'])->name('excel.threshold');

    // PDF
    Route::get('/pdf/lecturer', [ExportController::class, 'pdfLecturer'])->name('pdf.lecturer');
    Route::get('/pdf/cross', [ExportController::class, 'pdfCross'])->name('pdf.cross');
    Route::get('/pdf/student', [ExportController::class, 'pdfStudent'])->name('pdf.student');
    Route::get('/pdf/threshold', [ExportController::class, 'pdfThreshold'])->name('pdf.threshold');
    Route::get('/pdf/{report}', [ExportController::class, 'pdf'])->name('pdf');
    Route::get('/school-settings', Settings::class)->name('settings.school');

    // ── Stubs for later sprints ──────────────────────────────────

    Route::get('/reports', Reports::class)->name('reports');

});

// Coordinator routes (Sprint 4)
Route::middleware(['auth', 'role:coordinator'])
    ->prefix('coordinator')
    ->name('coordinator.')
    ->group(function () {

        Route::get('/dashboard', Dashboard::class)->name('dashboard');

        Route::get('/sessions', SessionsIndex::class)->name('sessions.index');
        Route::get('/sessions/create', CreateSession::class)->name('sessions.create');
        Route::get('/sessions/{session}/mark', MarkAttendance::class)->name('sessions.mark');

        // Stub for Sprint 6
        Route::get('/reports', App\Livewire\Coordinator\Reports::class)->name('reports.index');

        // Excel exports
        Route::get('/excel/sessions', [ExportController::class, 'excelSessionHistory'])->name('excel.sessions');
        Route::get('/excel/students', [ExportController::class, 'excelCoordinatorStudents'])->name('excel.students');
    });

require __DIR__.'/settings.php';
