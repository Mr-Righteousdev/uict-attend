<?php

// ============================================================
// PROGRAMMES  (app/Livewire/Admin/Programmes.php)
// ============================================================

namespace App\Livewire\Admin;

use App\Models\Department;
use App\Models\Programme;
use Flux\Flux;
use Livewire\Component;
use Livewire\WithPagination;

class Programmes extends Component
{
    use WithPagination;

    public string $search        = '';
    public string $filterDept    = '';

    public ?int   $editingId     = null;
    public int    $department_id = 0;
    public string $name          = '';
    public string $code          = '';
    public string $level         = 'diploma';
    public int    $duration_years = 2;
    public bool   $is_active     = true;

    protected function rules(): array
    {
        return [
            'department_id'  => 'required|exists:departments,id',
            'name'           => 'required|string|max:150',
            'code'           => 'required|string|max:10|unique:programmes,code,' . ($this->editingId ?? 'NULL'),
            'level'          => 'required|in:certificate,diploma',
            'duration_years' => 'required|integer|min:1|max:5',
            'is_active'      => 'boolean',
        ];
    }

    public function openCreate(): void
    {
        $this->reset(['editingId', 'name', 'code', 'level', 'duration_years', 'is_active']);
        $this->department_id = 0;
        $this->is_active     = true;
        $this->duration_years = 2;
        $this->resetErrorBag();
        // $this->dispatch('open-modal', id: 'prog-modal');
        Flux::modal('prog-modal')->show();
    }

    public function openEdit(int $id): void
    {
        $prog = Programme::findOrFail($id);
        $this->editingId      = $prog->id;
        $this->department_id  = $prog->department_id;
        $this->name           = $prog->name;
        $this->code           = $prog->code;
        $this->level          = $prog->level;
        $this->duration_years = $prog->duration_years;
        $this->is_active      = $prog->is_active;
        $this->resetErrorBag();
        // $this->dispatch('open-modal', id: 'prog-modal');
        Flux::modal('prog-modal')->show();
    }

    public function save(): void
    {
        $this->validate();

        Programme::updateOrCreate(
            ['id' => $this->editingId],
            [
                'department_id'  => $this->department_id,
                'name'           => $this->name,
                'code'           => strtoupper($this->code),
                'level'          => $this->level,
                'duration_years' => $this->duration_years,
                'is_active'      => $this->is_active,
            ]
        );

        // $this->dispatch('close-modal', id: 'prog-modal');
        Flux::modal('prog-modal')->close();
        $this->dispatch('notify', message: 'Programme saved.');
    }

    public function delete(int $id): void
    {
        $prog = Programme::withCount(['courseUnits', 'students'])->findOrFail($id);

        if ($prog->course_units_count > 0 || $prog->students_count > 0) {
            $this->dispatch('notify', message: 'Cannot delete — programme has course units or students.', type: 'error');
            return;
        }

        $prog->delete();
        $this->dispatch('notify', message: 'Programme deleted.');
    }

    public function updatedSearch(): void { $this->resetPage(); }
    public function updatedFilterDept(): void { $this->resetPage(); }

    public function render()
    {
        $programmes = Programme::with('department')
            ->withCount(['courseUnits', 'students'])
            ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%")
                                              ->orWhere('code', 'like', "%{$this->search}%"))
            ->when($this->filterDept, fn($q) => $q->where('department_id', $this->filterDept))
            ->latest()->paginate(10);

        $departments = Department::orderBy('name')->get();

        return view('livewire.admin.programmes', compact('programmes', 'departments'))
            ->title('Programmes');
    }
}
