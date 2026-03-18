<?php

namespace App\Livewire\Admin;

use App\Models\Programme;
use App\Models\User;
use Filament\Notifications\Notification;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

class Users extends Component
{
    use WithPagination;

    // ── List state ────────────────────────────────────────────────
    public string $search     = '';
    public string $filterRole = '';

    // ── Form fields ───────────────────────────────────────────────
    public ?int   $editingId          = null;
    public string $name               = '';
    public string $email              = '';
    public string $role               = 'coordinator';
    public string $password           = '';
    public string $password_confirmation = '';
    public bool   $is_active          = true;

    // ── Programme assignment ──────────────────────────────────────
    public array  $assignedProgrammeIds = [];

    // ── Password reset sub-form ───────────────────────────────────
    public ?int   $resettingUserId    = null;
    public string $newPassword        = '';
    public string $newPassword_confirmation = '';

    protected function rules(): array
    {
        $uniqueEmail = 'unique:users,email,' . ($this->editingId ?? 'NULL');

        return [
            'name'                  => 'required|string|max:150',
            'email'                 => "required|email|{$uniqueEmail}",
            'role'                  => 'required|in:super_admin,registrar,coordinator',
            'password'              => $this->editingId
                                        ? 'nullable|min:8|confirmed'
                                        : 'required|min:8|confirmed',
            'assignedProgrammeIds'  => 'array',
        ];
    }

    protected function resetRules(): array
    {
        return [
            'newPassword'              => 'required|min:8|confirmed',
            'newPassword_confirmation' => 'required',
        ];
    }

    // ── Open create ───────────────────────────────────────────────

    public function openCreate(): void
    {
        $this->resetForm();
        // $this->dispatch('open-modal', id: 'user-modal');
        Flux::modal('user-modal')->show();
    }

    // ── Open edit ─────────────────────────────────────────────────

    public function openEdit(int $id): void
    {
        $user = User::with('programmes')->findOrFail($id);

        $this->editingId             = $user->id;
        $this->name                  = $user->name;
        $this->email                 = $user->email;
        $this->role                  = $user->getRoleNames()->first() ?? 'coordinator';
        $this->password              = '';
        $this->password_confirmation = '';
        $this->is_active             = $user->is_active ?? true;
        $this->assignedProgrammeIds  = $user->programmes->pluck('id')->toArray();

        $this->resetErrorBag();
        // $this->dispatch('open-modal', id: 'user-modal');
        Flux::modal('user-modal')->show();
    }

    // ── Save (create or update) ───────────────────────────────────

    public function save(): void
    {
        $this->validate();

        $data = [
            'name'  => $this->name,
            'email' => $this->email,
        ];

        // Only update password if provided
        if ($this->password) {
            $data['password'] = Hash::make($this->password);
        }

        $user = User::updateOrCreate(['id' => $this->editingId], $data);

        // Sync role via Spatie
        $user->syncRoles([$this->role]);

        // Sync programme assignments (only relevant for coordinators)
        if ($this->role === 'coordinator') {
            $user->programmes()->sync($this->assignedProgrammeIds);
        } else {
            // Non-coordinators should have no programme assignments
            $user->programmes()->detach();
        }

        Notification::make()
            ->title($this->editingId ? 'User updated.' : 'User created.')
            ->success()
            ->send();

        $this->resetForm();
        // $this->dispatch('close-modal', id: 'user-modal');\
        Flux::modal('user-modal')->close();
    }

    // ── Toggle active ─────────────────────────────────────────────

    public function toggleActive(int $id): void
    {
        $user = User::findOrFail($id);

        // Prevent deactivating yourself
        if ($user->id === Auth::user()->id()) {
            Notification::make()
                ->title('You cannot deactivate your own account.')
                ->warning()
                ->send();
            return;
        }

        $user->update(['is_active' => !$user->is_active]);

        Notification::make()
            ->title($user->is_active ? 'User activated.' : 'User deactivated.')
            ->success()
            ->send();
    }

    // ── Delete ────────────────────────────────────────────────────

    public function delete(int $id): void
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::user()->id()) {
            Notification::make()
                ->title('You cannot delete your own account.')
                ->warning()
                ->send();
            return;
        }

        // Check if coordinator has sessions recorded
        if ($user->hasRole('coordinator') && $user->recordedSessions()->exists()) {
            Notification::make()
                ->title('Cannot delete — coordinator has session records attached.')
                ->danger()
                ->send();
            return;
        }

        $user->programmes()->detach();
        $user->delete();

        Notification::make()
            ->title('User deleted.')
            ->success()
            ->send();
    }

    // ── Password reset ────────────────────────────────────────────

    public function openResetPassword(int $id): void
    {
        $this->resettingUserId        = $id;
        $this->newPassword            = '';
        $this->newPassword_confirmation = '';
        $this->resetErrorBag();
        // $this->dispatch('open-modal', id: 'reset-modal');
        Flux::modal('reset-modal')->show();
    }

    public function saveNewPassword(): void
    {
        $this->validate($this->resetRules());

        User::findOrFail($this->resettingUserId)
            ->update(['password' => Hash::make($this->newPassword)]);

        $this->resettingUserId        = null;
        $this->newPassword            = '';
        $this->newPassword_confirmation = '';

        Notification::make()
            ->title('Password updated successfully.')
            ->success()
            ->send();

        // $this->dispatch('close-modal', id: 'reset-modal');
        Flux::modal('reset-modal')->close();
    }

    // ── Helpers ───────────────────────────────────────────────────

    private function resetForm(): void
    {
        $this->editingId             = null;
        $this->name                  = '';
        $this->email                 = '';
        $this->role                  = 'coordinator';
        $this->password              = '';
        $this->password_confirmation = '';
        $this->is_active             = true;
        $this->assignedProgrammeIds  = [];
        $this->resetErrorBag();
    }

    public function updatedRole(): void
    {
        // Clear programme assignments if switching away from coordinator
        if ($this->role !== 'coordinator') {
            $this->assignedProgrammeIds = [];
        }
    }

    public function updatedSearch(): void { $this->resetPage(); }
    public function updatedFilterRole(): void { $this->resetPage(); }

    // ── Render ────────────────────────────────────────────────────

    public function render()
    {
        $users = User::with(['programmes'])
            ->when($this->search, fn($q) =>
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('email', 'like', "%{$this->search}%"))
            ->when($this->filterRole, fn($q) =>
                $q->role($this->filterRole))
            ->orderBy('name')
            ->paginate(15);

        $programmes = Programme::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'department_id'])
            ->groupBy('department_id');

        $departments = \App\Models\Department::orderBy('name')->get()->keyBy('id');

        $roles = ['coordinator', 'registrar', 'super_admin'];

        return view('livewire.admin.users', compact('users', 'programmes', 'departments', 'roles'))

            ->title('Users');
    }
}
