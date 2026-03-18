<?php

// ============================================================
// STUDENTS  (app/Livewire/Admin/Students.php)
// ============================================================

namespace App\Livewire\Admin;

use App\Models\Programme;
use App\Models\Student;
use Flux\Flux;
use Livewire\Component;
use Livewire\WithPagination;

class Students extends Component
{
    use WithPagination;

    public string $search       = '';
    public string $filterProg   = '';
    public string $filterYear   = '';
    public string $filterStatus = '';

    public ?int   $editingId          = null;
    public int    $programme_id       = 0;
    public string $registration_number = '';
    public string $name               = '';
    public string $email              = '';
    public string $phone              = '';
    public int    $year_of_study      = 1;
    public string $intake             = '';
    public string $status             = 'active';

    protected function rules(): array
    {
        return [
            'programme_id'        => 'required|exists:programmes,id',
            'registration_number' => 'required|string|max:30|unique:students,registration_number,' . ($this->editingId ?? 'NULL'),
            'name'                => 'required|string|max:150',
            'email'               => 'nullable|email|unique:students,email,' . ($this->editingId ?? 'NULL'),
            'phone'               => 'nullable|string|max:20',
            'year_of_study'       => 'required|integer|min:1|max:5',
            'intake'              => 'required|string|max:50',
            'status'              => 'required|in:active,deferred,suspended,completed,withdrawn',
        ];
    }

    public function openCreate(): void
    {
        $this->reset(['editingId', 'registration_number', 'name', 'email', 'phone', 'intake']);
        $this->programme_id  = 0;
        $this->year_of_study = 1;
        $this->status        = 'active';
        $this->resetErrorBag();
        // $this->dispatch('open-modal', id: 'student-modal');
        Flux::modal('student-modal')->show();
    }

    public function openEdit(int $id): void
    {
        $student = Student::findOrFail($id);
        $this->editingId            = $student->id;
        $this->programme_id         = $student->programme_id;
        $this->registration_number  = $student->registration_number;
        $this->name                 = $student->name;
        $this->email                = $student->email ?? '';
        $this->phone                = $student->phone ?? '';
        $this->year_of_study        = $student->year_of_study;
        $this->intake               = $student->intake;
        $this->status               = $student->status;
        $this->resetErrorBag();
        // $this->dispatch('open-modal', id: 'student-modal');
        Flux::modal('student-modal')->show();
    }

    public function save(): void
    {
        $this->validate();

        Student::updateOrCreate(
            ['id' => $this->editingId],
            [
                'programme_id'        => $this->programme_id,
                'registration_number' => strtoupper($this->registration_number),
                'name'                => $this->name,
                'email'               => $this->email ?: null,
                'phone'               => $this->phone ?: null,
                'year_of_study'       => $this->year_of_study,
                'intake'              => $this->intake,
                'status'              => $this->status,
            ]
        );

        // $this->dispatch('close-modal', id: 'student-modal');
        Flux::modal('student-modal')->close();
        $this->dispatch('notify', message: 'Student saved.');
    }

    public function delete(int $id): void
    {
        $student = Student::withCount('enrollments')->findOrFail($id);

        if ($student->enrollments_count > 0) {
            $this->dispatch('notify', message: 'Cannot delete — student has enrollment records.', type: 'error');
            return;
        }

        $student->delete();
        $this->dispatch('notify', message: 'Student deleted.');
    }

    public function updatedSearch(): void { $this->resetPage(); }
    public function updatedFilterProg(): void { $this->resetPage(); }
    public function updatedFilterYear(): void { $this->resetPage(); }
    public function updatedFilterStatus(): void { $this->resetPage(); }

    public function render()
    {
        $students = Student::with('programme')
            ->withCount('enrollments')
            ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%")
                                              ->orWhere('registration_number', 'like', "%{$this->search}%"))
            ->when($this->filterProg, fn($q) => $q->where('programme_id', $this->filterProg))
            ->when($this->filterYear, fn($q) => $q->where('year_of_study', $this->filterYear))
            ->when($this->filterStatus, fn($q) => $q->where('status', $this->filterStatus))
            ->orderBy('name')->paginate(20);

        $programmes = Programme::where('is_active', true)->orderBy('name')->get();

        return view('livewire.admin.students', compact('students', 'programmes'))
            ->title('Students');
    }
}
