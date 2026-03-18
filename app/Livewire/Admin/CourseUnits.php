<?php

// ============================================================
// COURSE UNITS  (app/Livewire/Admin/CourseUnits.php)
// ============================================================

namespace App\Livewire\Admin;

use App\Models\CourseUnit;
use App\Models\Programme;
use Flux\Flux;
use Livewire\Component;
use Livewire\WithPagination;

class CourseUnits extends Component
{
    use WithPagination;

    // ── filters ──────────────────────────────────────────────────
    public string $search       = '';
    public string $filterProg   = '';
    public string $filterYear   = '';

    // ── form ─────────────────────────────────────────────────────
    public ?int   $editingId       = null;
    public int    $programme_id    = 0;
    public string $name            = '';
    public string $code            = '';
    public int    $year_of_study   = 1;
    public int    $semester_number = 1;
    public int    $credit_units    = 3;
    public bool   $is_cross_cutting = false;
    public bool   $is_active       = true;

    // Cross-cutting: additional programmes to link
    public array  $crossCuttingProgrammeIds = [];

    // ── managing cross-cutting links for an existing unit ────────
    public ?int   $managingCrossUnitId   = null;
    public string $managingCrossUnitName = '';
    public array  $currentCrossLinks     = [];
    public array  $newCrossLinks         = [];

    protected function rules(): array
    {
        return [
            'programme_id'    => 'required|exists:programmes,id',
            'name'            => 'required|string|max:150',
            'code'            => 'required|string|max:15|unique:course_units,code,' . ($this->editingId ?? 'NULL'),
            'year_of_study'   => 'required|integer|min:1|max:5',
            'semester_number' => 'required|integer|in:1,2',
            'credit_units'    => 'required|integer|min:1|max:10',
            'is_cross_cutting'=> 'boolean',
            'is_active'       => 'boolean',
        ];
    }

    public function openCreate(): void
    {
        $this->resetForm();
        // $this->dispatch('open-modal', id: 'cu-modal');
        Flux::modal('cu-modal')->show();

    }

    public function openEdit(int $id): void
    {
        $unit = CourseUnit::findOrFail($id);
        $this->editingId          = $unit->id;
        $this->programme_id       = $unit->programme_id;
        $this->name               = $unit->name;
        $this->code               = $unit->code;
        $this->year_of_study      = $unit->year_of_study;
        $this->semester_number    = $unit->semester_number;
        $this->credit_units       = $unit->credit_units;
        $this->is_cross_cutting   = $unit->is_cross_cutting;
        $this->is_active          = $unit->is_active;
        $this->resetErrorBag();
        // $this->dispatch('open-modal', id: 'cu-modal');
        Flux::modal('cu-modal')->show();
    }

    public function save(): void
    {
        $this->validate();

        $unit = CourseUnit::updateOrCreate(
            ['id' => $this->editingId],
            [
                'programme_id'     => $this->programme_id,
                'name'             => $this->name,
                'code'             => strtoupper($this->code),
                'year_of_study'    => $this->year_of_study,
                'semester_number'  => $this->semester_number,
                'credit_units'     => $this->credit_units,
                'is_cross_cutting' => $this->is_cross_cutting,
                'is_active'        => $this->is_active,
            ]
        );

        // If not cross-cutting anymore, remove all cross-cutting links
        if (!$this->is_cross_cutting) {
            $unit->crossCuttingProgrammes()->detach();
        }

        $this->resetForm();
        // $this->dispatch('close-modal', id: 'cu-modal');
        Flux::modal('cu-modal')->close();
        $this->dispatch('notify', message: 'Course unit saved.');
    }

    public function delete(int $id): void
    {
        $unit = CourseUnit::withCount('enrollments')->findOrFail($id);

        if ($unit->enrollments_count > 0) {
            $this->dispatch('notify', message: 'Cannot delete — unit has enrollment records.', type: 'error');
            return;
        }

        $unit->crossCuttingProgrammes()->detach();
        $unit->delete();
        $this->dispatch('notify', message: 'Course unit deleted.');
    }

    // ── Cross-cutting programme management ───────────────────────

    public function openCrossLinks(int $unitId): void
    {
        $unit = CourseUnit::with('crossCuttingProgrammes')->findOrFail($unitId);
        $this->managingCrossUnitId   = $unitId;
        $this->managingCrossUnitName = $unit->name;
        $this->currentCrossLinks     = $unit->crossCuttingProgrammes->pluck('id')->toArray();
        $this->newCrossLinks         = $this->currentCrossLinks;
        // $this->dispatch('open-modal', id: 'cross-modal');
        Flux::modal('cross-modal')->show();
    }

    public function saveCrossLinks(): void
    {
        $unit = CourseUnit::findOrFail($this->managingCrossUnitId);

        // Exclude the unit's own programme from cross-cutting links
        $filtered = array_filter(
            $this->newCrossLinks,
            fn($id) => $id != $unit->programme_id
        );

        $unit->crossCuttingProgrammes()->sync($filtered);
        // $this->dispatch('close-modal', id: 'cross-modal');
        Flux::modal('cross-modal')->close();
        $this->dispatch('notify', message: 'Cross-cutting links updated.');
    }

    // ── helpers ──────────────────────────────────────────────────

    private function resetForm(): void
    {
        $this->editingId          = null;
        $this->programme_id       = 0;
        $this->name               = '';
        $this->code               = '';
        $this->year_of_study      = 1;
        $this->semester_number    = 1;
        $this->credit_units       = 3;
        $this->is_cross_cutting   = false;
        $this->is_active          = true;
        $this->resetErrorBag();
    }

    public function updatedSearch(): void { $this->resetPage(); }
    public function updatedFilterProg(): void { $this->resetPage(); }
    public function updatedFilterYear(): void { $this->resetPage(); }

    public function render()
    {
        $units = CourseUnit::with('programme.department')
            ->withCount('enrollments')
            ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%")
                                              ->orWhere('code', 'like', "%{$this->search}%"))
            ->when($this->filterProg, fn($q) => $q->where('programme_id', $this->filterProg))
            ->when($this->filterYear, fn($q) => $q->where('year_of_study', $this->filterYear))
            ->orderBy('programme_id')->orderBy('year_of_study')->orderBy('semester_number')
            ->paginate(15);

        $programmes = Programme::where('is_active', true)->orderBy('name')->get();

        // For cross-cutting modal: all programmes except the current unit's own
        $allProgrammes = Programme::where('is_active', true)->orderBy('name')->get();

        return view('livewire.admin.course-units', compact('units', 'programmes', 'allProgrammes'))
            ->title('Course Units');
    }
}
