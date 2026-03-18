<?php

// ============================================================
// LECTURERS  (app/Livewire/Admin/Lecturers.php)
// ============================================================

namespace App\Livewire\Admin;

use App\Models\Department;
use App\Models\Lecturer;
use Flux\Flux;
use Livewire\Component;
use Livewire\WithPagination;

class Lecturers extends Component
{
    use WithPagination;

    public string $search       = '';
    public string $filterDept   = '';

    public ?int   $editingId    = null;
    public int    $department_id = 0;
    public string $staff_number = '';
    public string $name         = '';
    public string $email        = '';
    public string $phone        = '';
    public bool   $is_active    = true;

    protected function rules(): array
    {
        return [
            'staff_number' => 'required|string|max:20|unique:lecturers,staff_number,' . ($this->editingId ?? 'NULL'),
            'name'         => 'required|string|max:150',
            'email'        => 'required|email|unique:lecturers,email,' . ($this->editingId ?? 'NULL'),
            'phone'        => 'nullable|string|max:20',
            'department_id'=> 'nullable|exists:departments,id',
            'is_active'    => 'boolean',
        ];
    }

    public function openCreate(): void
    {
        $this->reset(['editingId', 'staff_number', 'name', 'email', 'phone', 'is_active']);
        $this->department_id = 0;
        $this->is_active     = true;
        $this->resetErrorBag();
        // $this->dispatch('open-modal', id: 'lec-modal');
        Flux::modal('lec-modal')->show();
    }

    public function openEdit(int $id): void
    {
        $lec = Lecturer::findOrFail($id);
        $this->editingId     = $lec->id;
        $this->department_id = $lec->department_id ?? 0;
        $this->staff_number  = $lec->staff_number;
        $this->name          = $lec->name;
        $this->email         = $lec->email;
        $this->phone         = $lec->phone ?? '';
        $this->is_active     = $lec->is_active;
        $this->resetErrorBag();
        // $this->dispatch('open-modal', id: 'lec-modal');
        Flux::modal('lec-modal')->show();
    }

    public function save(): void
    {
        $this->validate();

        Lecturer::updateOrCreate(
            ['id' => $this->editingId],
            [
                'department_id' => $this->department_id ?: null,
                'staff_number'  => $this->staff_number,
                'name'          => $this->name,
                'email'         => $this->email,
                'phone'         => $this->phone ?: null,
                'is_active'     => $this->is_active,
            ]
        );

        // $this->dispatch('close-modal', id: 'lec-modal');
        Flux::modal('lec-modal')->close();
        $this->dispatch('notify', message: 'Lecturer saved.');
    }

    public function toggleActive(int $id): void
    {
        $lec = Lecturer::findOrFail($id);
        $lec->update(['is_active' => !$lec->is_active]);
        $this->dispatch('notify', message: 'Lecturer status updated.');
    }

    public function delete(int $id): void
    {
        $lec = Lecturer::withCount('lectureSessions')->findOrFail($id);

        if ($lec->lecture_sessions_count > 0) {
            $this->dispatch('notify', message: 'Cannot delete — lecturer has session records.', type: 'error');
            return;
        }

        $lec->delete();
        $this->dispatch('notify', message: 'Lecturer deleted.');
    }

    public function updatedSearch(): void { $this->resetPage(); }
    public function updatedFilterDept(): void { $this->resetPage(); }

    public function render()
    {
        $lecturers = Lecturer::with('department')
            ->withCount('lectureSessions')
            ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%")
                                              ->orWhere('staff_number', 'like', "%{$this->search}%")
                                              ->orWhere('email', 'like', "%{$this->search}%"))
            ->when($this->filterDept, fn($q) => $q->where('department_id', $this->filterDept))
            ->orderBy('name')->paginate(15);

        $departments = Department::orderBy('name')->get();

        return view('livewire.admin.lecturers', compact('lecturers', 'departments'))
            ->title('Lecturers');
    }
}
