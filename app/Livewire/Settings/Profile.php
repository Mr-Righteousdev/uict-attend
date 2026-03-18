<?php

namespace App\Livewire\Settings;

use App\Concerns\ProfileValidationRules;
use Filament\Notifications\Notification;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Title('Profile settings')]
class Profile extends Component
{
    use ProfileValidationRules;
    use WithFileUploads;

    public string $name  = '';
    public string $email = '';
    public $avatar;                             // Temporary upload

    public function mount(): void
    {
        $this->name  = Auth::user()->name;
        $this->email = Auth::user()->email;
    }

    // ── Update name + email ───────────────────────────────────────

    public function updateProfileInformation(): void
    {
        $user      = Auth::user();
        $validated = $this->validate($this->profileRules($user->id));

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $this->dispatch('profile-updated', name: $user->name);
    }

    // ── Upload avatar ─────────────────────────────────────────────

    public function updatedAvatar(): void
    {
        $this->validate([
            'avatar' => 'image|max:2048|mimes:jpeg,png,webp,gif',
        ]);

        $user = Auth::user();

        // addMedia handles replacing the old one because of singleFile()
        $user->addMedia($this->avatar->getRealPath())
            ->usingFileName('avatar.' . $this->avatar->getClientOriginalExtension())
            ->toMediaCollection('avatar');

        $this->avatar = null;

        Notification::make()
            ->title('Profile picture updated.')
            ->success()
            ->send();
    }

    // ── Remove avatar ─────────────────────────────────────────────

    public function removeAvatar(): void
    {
        Auth::user()->clearMediaCollection('avatar');

        Notification::make()
            ->title('Profile picture removed.')
            ->success()
            ->send();
    }

    // ── Existing methods unchanged ────────────────────────────────

    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));
            return;
        }

        $user->sendEmailVerificationNotification();
        Session::flash('status', 'verification-link-sent');
    }

    #[Computed]
    public function hasUnverifiedEmail(): bool
    {
        return Auth::user() instanceof MustVerifyEmail && !Auth::user()->hasVerifiedEmail();
    }

    #[Computed]
    public function showDeleteUser(): bool
    {
        return !Auth::user() instanceof MustVerifyEmail
            || (Auth::user() instanceof MustVerifyEmail && Auth::user()->hasVerifiedEmail());
    }
}
 