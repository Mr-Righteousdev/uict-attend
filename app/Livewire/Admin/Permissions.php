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
use Spatie\Permission\Models\Permission;

class Permissions extends Component implements HasActions, HasForms
{

    use InteractsWithActions;
    use InteractsWithForms;
    use WithPagination;

    /** @var array<string,string> */
    protected $listeners = [
        'permissionDeleted' => '$refresh',
    ];

    #[Session]
    public int $perPage = 10;

    /** @var array<int,string> */
    public array $searchableFields = ['name'];

    #[Url]
    public string $search = '';

    public function mount(): void
    {
        $this->authorize('view permissions');
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function deletePermission(string $permissionId): void
    {

        $this->authorize('delete permissions');

        $permission = Permission::query()->where('id', $permissionId)->firstOrFail();

        $permission->delete();

         Notification::make()
            ->title('Saved successfully')
            ->success()
            ->send();
        $this->dispatch('permissionDeleted');
    }

    /**
     * Action: Delete student (soft delete)
     */
    public function deletePermissionAction(): Action
    {
        return Action::make('deletePermission')
            ->label('Delete')
            ->icon('heroicon-o-trash')
            ->color('danger')
            ->model(Permission::class, true)
            ->requiresConfirmation()
            ->modalHeading('Delete Permission')
            ->modalDescription('Are you sure you want to delete this student? This action can be undone by an administrator.')
            ->modalIcon('heroicon-o-exclamation-triangle')
            ->action(function (array $arguments): void {
                $permission = Permission::findOrFail($arguments['permissionId']);
                $permission->delete();

                Notification::make()
                    ->title('Permission Deleted')
                    ->body('The record has been soft-deleted and can be restored.')
                    ->warning()
                    ->send();
            });
    }


    // #[Layout('components.layouts.admin')]
    public function render(): View
    {
        return view('livewire.admin.permissions', [
            'permissions' => Permission::query()
                ->when($this->search, function ($query, $search): void {
                    $query->whereAny($this->searchableFields, 'LIKE', "%$search%");
                })
                ->paginate($this->perPage),
        ]);
    }
}
