<?php

// ============================================================
// DEPARTMENTS  (app/Livewire/Admin/Departments.php)
// ============================================================

namespace App\Livewire\Admin;

use App\Models\Department;
use Flux\Flux;
use Livewire\Component;
use Livewire\WithPagination;

class Departments extends Component
{
    use WithPagination;

    public string $search    = '';
    public ?int   $editingId = null;
    public string $name      = '';
    public string $code      = '';

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'code' => 'required|string|max:10|unique:departments,code,' . ($this->editingId ?? 'NULL'),
        ];
    }

    public function openCreate(): void
    {
        $this->reset(['editingId', 'name', 'code']);
        $this->resetErrorBag();
        // $this->dispatch('open-modal', id: 'dept-modal');
        Flux::modal('dept-modal')->show();
    }

    public function openEdit(int $id): void
    {
        $dept = Department::findOrFail($id);
        $this->editingId = $dept->id;
        $this->name      = $dept->name;
        $this->code      = $dept->code;
        $this->resetErrorBag();
        // $this->dispatch('open-modal', id: 'dept-modal');
        Flux::modal('dept-modal')->show();
    }

    public function save(): void
    {
        $this->validate();

        Department::updateOrCreate(
            ['id' => $this->editingId],
            ['name' => $this->name, 'code' => strtoupper($this->code)]
        );

        $this->reset(['editingId', 'name', 'code']);
        // $this->dispatch('close-modal', id: 'dept-modal');
        Flux::modal('dept-modal')->close();
        // Flux::modal('confirm')->close();
        $this->dispatch('notify', message: 'Department saved.');
    }

    public function delete(int $id): void
    {
        $dept = Department::withCount('programmes')->findOrFail($id);

        if ($dept->programmes_count > 0) {
            $this->dispatch('notify', message: 'Cannot delete — department has programmes.', type: 'error');
            return;
        }

        $dept->delete();
        $this->dispatch('notify', message: 'Department deleted.');
    }

    public function updatedSearch(): void { $this->resetPage(); }

    public function render()
    {
        $departments = Department::withCount('programmes')
            ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%")
                                              ->orWhere('code', 'like', "%{$this->search}%"))
            ->latest()->paginate(10);

        return view('livewire.admin.departments', compact('departments'))->title('Departments');
    }
}


