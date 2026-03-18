<?php

namespace App\Livewire\Admin;

use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Session;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

class Roles extends Component implements HasActions, HasForms
{

    use InteractsWithActions;
    use InteractsWithForms;

    use WithPagination;

    /** @var array<string,string> */
    protected $listeners = [
        'roleDeleted' => '$refresh',
    ];

    #[Session]
    public int $perPage = 10;

    /** @var array<int,string> */
    public array $searchableFields = ['name'];

    #[Url]
    public string $search = '';

    public function mount(): void
    {
        $this->authorize('view roles');
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function deleteRole(string $roleId): void
    {
        $this->authorize('delete roles');

        $role = Role::query()->where('id', $roleId)->firstOrFail();

        $role->delete();

         Notification::make()
            ->title('Saved successfully')
            ->success()
            ->send();
        $this->dispatch('roleDeleted');
    }

    /**
     * Action: Delete student (soft delete)
     */
    public function deleteRoleAction(): Action
    {
        return Action::make('deleteRole')
            ->label('Delete')
            ->icon('heroicon-o-trash')
            ->iconButton()
            ->color('danger')
            ->model(Role::class, true)
            ->requiresConfirmation()
            ->modalHeading('Delete Role')
            ->modalDescription('Are you sure you want to delete this role? This action can be undone by an administrator.')
            ->modalIcon('heroicon-o-exclamation-triangle')
            ->action(function (array $arguments): void {
                $role = Role::findOrFail($arguments['roleId']);
                $role->delete();

                Notification::make()
                    ->title('Role Deleted')
                    ->body('The record has been soft-deleted and can be restored.')
                    ->warning()
                    ->send();
            });
    }


    // #[Layout('components.layouts.admin')]
    public function render(): View
    {
        return view('livewire.admin.roles', [
            'roles' => Role::query()
                ->with('permissions')
                ->when($this->search, function ($query, $search): void {
                    $query->whereAny($this->searchableFields, 'LIKE', "%$search%");
                })
                ->paginate($this->perPage),
        ]);
    }
}
