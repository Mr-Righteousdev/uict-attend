<?php

namespace App\Livewire\Admin;

use App\Models\AcademicYear;
use App\Models\Semester;
use Filament\Notifications\Notification;
use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

// #[Layout('layouts.admin')]
class AcademicYears extends Component
{
    use WithPagination;

    // ── list state ──────────────────────────────────────────────
    public string $search = '';

    // ── shared form fields ───────────────────────────────────────
    public ?int   $editingId   = null;
    public string $name        = '';
    public string $start_date  = '';
    public string $end_date    = '';
    public bool   $is_active   = false;

    // ── semester sub-form ────────────────────────────────────────
    public ?int   $managingSemestersForYear = null;
    public string $yearNameForSemesters     = '';

    public ?int   $semesterEditingId   = null;
    public string $semester_name       = '';
    public string $semester_start_date = '';
    public string $semester_end_date   = '';
    public bool   $semester_is_active  = false;

    protected function rules(): array
    {
        return [
            'name'       => 'required|string|max:20|unique:academic_years,name,' . ($this->editingId ?? 'NULL'),
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after:start_date',
            'is_active'  => 'boolean',
        ];
    }

    protected function semesterRules(): array
    {
        return [
            'semester_name'       => 'required|string|max:50',
            'semester_start_date' => 'required|date',
            'semester_end_date'   => 'required|date|after:semester_start_date',
            'semester_is_active'  => 'boolean',
        ];
    }

    // ── Academic Year CRUD ───────────────────────────────────────

    public function openCreate(): void
    {
        $this->resetForm();
        // $this->dispatch('open-modal', id: 'ay-modal');
    }

    public function openEdit(int $id): void
    {
        $ay = AcademicYear::findOrFail($id);
        $this->editingId  = $ay->id;
        $this->name       = $ay->name;
        $this->start_date = $ay->start_date->format('Y-m-d');
        $this->end_date   = $ay->end_date->format('Y-m-d');
        $this->is_active  = $ay->is_active;
        // $this->dispatch('open-modal', id: 'ay-modal');
        Flux::modal('academic-year')->show();
    }

    public function save(): void
    {
        $this->validate();

        // Only one active year at a time
        if ($this->is_active) {
            AcademicYear::where('id', '!=', $this->editingId ?? 0)
                ->update(['is_active' => false]);
        }

        AcademicYear::updateOrCreate(
            ['id' => $this->editingId],
            [
                'name'       => $this->name,
                'start_date' => $this->start_date,
                'end_date'   => $this->end_date,
                'is_active'  => $this->is_active,
            ]
        );

        $this->resetForm();
        // $this->dispatch('close-modal', id: 'ay-modal');
        Flux::modal('academic-year')->close();
        // $this->dispatch('notify', message: $this->editingId ? 'Academic year updated.' : 'Academic year created.');


         Notification::make()
            ->title($this->editingId ? 'Academic year updated.' : 'Academic year created.')
            ->success()
            ->color('success')
            ->send();
    }

    public function delete(int $id): void
    {
        $ay = AcademicYear::findOrFail($id);

        if ($ay->semesters()->exists()) {
            $this->dispatch('notify', message: 'Cannot delete — this year has semesters.', type: 'error');
            return;
        }

        $ay->delete();
        $this->dispatch('notify', message: 'Academic year deleted.');
    }

    // ── Semester CRUD ────────────────────────────────────────────

    public function openSemesters(int $yearId): void
    {
        $ay = AcademicYear::findOrFail($yearId);
        $this->managingSemestersForYear = $yearId;
        $this->yearNameForSemesters     = $ay->name;
        $this->resetSemesterForm();
        // $this->dispatch('open-modal', id: 'semester-modal');
        Flux::modal('semester-modal')->show();

    }

    public function openCreateSemester(): void
    {
        $this->resetSemesterForm();
    }

    public function openEditSemester(int $id): void
    {
        $sem = Semester::findOrFail($id);
        $this->semesterEditingId   = $sem->id;
        $this->semester_name       = $sem->name;
        $this->semester_start_date = $sem->start_date->format('Y-m-d');
        $this->semester_end_date   = $sem->end_date->format('Y-m-d');
        $this->semester_is_active  = $sem->is_active;
    }

    public function saveSemester(): void
    {
        $this->validate($this->semesterRules());

        // One active semester per academic year
        if ($this->semester_is_active) {
            Semester::where('academic_year_id', $this->managingSemestersForYear)
                ->where('id', '!=', $this->semesterEditingId ?? 0)
                ->update(['is_active' => false]);
        }

        Semester::updateOrCreate(
            ['id' => $this->semesterEditingId],
            [
                'academic_year_id' => $this->managingSemestersForYear,
                'name'             => $this->semester_name,
                'start_date'       => $this->semester_start_date,
                'end_date'         => $this->semester_end_date,
                'is_active'        => $this->semester_is_active,
            ]
        );

        $this->resetSemesterForm();
        // $this->dispatch('notify', message: 'Semester saved.');
        Notification::make()
        ->success()->color('success')->title('Semester saved');
    }

    public function deleteSemester(int $id): void
    {
        $sem = Semester::findOrFail($id);

        if ($sem->enrollments()->exists() || $sem->lectureSessions()->exists()) {
            $this->dispatch('notify', message: 'Cannot delete — semester has data attached.', type: 'error');
            return;
        }

        $sem->delete();
        $this->dispatch('notify', message: 'Semester deleted.');
    }

    // ── helpers ──────────────────────────────────────────────────

    private function resetForm(): void
    {
        $this->editingId  = null;
        $this->name       = '';
        $this->start_date = '';
        $this->end_date   = '';
        $this->is_active  = false;
        $this->resetErrorBag();
    }

    private function resetSemesterForm(): void
    {
        $this->semesterEditingId   = null;
        $this->semester_name       = '';
        $this->semester_start_date = '';
        $this->semester_end_date   = '';
        $this->semester_is_active  = false;
        $this->resetErrorBag();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $years = AcademicYear::withCount('semesters')
            ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->latest()
            ->paginate(10);

        $semesters = $this->managingSemestersForYear
            ? Semester::where('academic_year_id', $this->managingSemestersForYear)->get()
            : collect();

        return view('livewire.admin.academic-years', compact('years', 'semesters'))
            ->title('Academic Years');
    }
}
