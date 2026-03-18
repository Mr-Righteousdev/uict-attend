<section class="w-full">
    @include('partials.settings-heading')

    <flux:heading class="sr-only">{{ __('Profile settings') }}</flux:heading>

    <x-settings.layout :heading="__('Profile')" :subheading="__('Update your name, email address and profile picture')">

        {{-- ── Avatar section ── --}}
        <div class="mb-8">
            <flux:heading size="sm" class="mb-4">Profile Picture</flux:heading>

            <div class="flex items-center gap-6">

                {{-- Current avatar / initials fallback --}}
                <div class="shrink-0">
                    @if(auth()->user()->getFirstMediaUrl('avatar', 'thumb'))
                        <img src="{{ auth()->user()->getFirstMediaUrl('avatar', 'thumb') }}"
                             alt="{{ auth()->user()->name }}"
                             class="w-20 h-20 rounded-full object-cover border-2 border-gray-200 dark:border-zinc-600" />
                    @else
                        <div class="w-20 h-20 rounded-full bg-blue-100 dark:bg-blue-900/50
                                    border-2 border-gray-200 dark:border-zinc-600
                                    flex items-center justify-center">
                            <span class="text-2xl font-bold text-blue-700 dark:text-blue-400">
                                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                            </span>
                        </div>
                    @endif
                </div>

                {{-- Upload controls --}}
                <div class="flex-1 space-y-3">
                    <div>
                        <input wire:model="avatar"
                               type="file"
                               accept="image/jpeg,image/png,image/webp,image/gif"
                               class="block w-full text-sm text-zinc-500 dark:text-zinc-400
                                      file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0
                                      file:text-sm file:font-medium
                                      file:bg-zinc-100 file:text-zinc-700
                                      hover:file:bg-zinc-200
                                      dark:file:bg-zinc-700 dark:file:text-zinc-300
                                      dark:hover:file:bg-zinc-600
                                      cursor-pointer" />
                        <p class="text-xs text-zinc-400 dark:text-zinc-500 mt-1">
                            JPG, PNG, WebP or GIF. Max 2MB. Uploads immediately on selection.
                        </p>
                    </div>

                    {{-- Upload progress --}}
                    <div wire:loading wire:target="avatar"
                         class="flex items-center gap-2 text-xs text-blue-600 dark:text-blue-400">
                        <svg class="animate-spin w-3.5 h-3.5" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                        </svg>
                        Uploading...
                    </div>

                    {{-- Remove button (only if they have an avatar) --}}
                    @if(auth()->user()->getFirstMediaUrl('avatar', 'thumb'))
                        <button wire:click="removeAvatar"
                                wire:confirm="Remove your profile picture?"
                                class="text-xs text-red-600 dark:text-red-400 hover:underline">
                            Remove picture
                        </button>
                    @endif
                </div>

            </div>

            <flux:separator class="mt-6" />
        </div>

        {{-- ── Profile info form (unchanged from starter kit) ── --}}
        <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6">
            <flux:input wire:model="name"
                        :label="__('Name')"
                        type="text"
                        required
                        autofocus
                        autocomplete="name" />

            <div>
                <flux:input wire:model="email"
                            :label="__('Email')"
                            type="email"
                            required
                            autocomplete="email" />

                @if ($this->hasUnverifiedEmail)
                    <div>
                        <flux:text class="mt-4">
                            {{ __('Your email address is unverified.') }}
                            <flux:link class="text-sm cursor-pointer" wire:click.prevent="resendVerificationNotification">
                                {{ __('Click here to re-send the verification email.') }}
                            </flux:link>
                        </flux:text>

                        @if (session('status') === 'verification-link-sent')
                            <flux:text class="mt-2 font-medium !dark:text-green-400 !text-green-600">
                                {{ __('A new verification link has been sent to your email address.') }}
                            </flux:text>
                        @endif
                    </div>
                @endif
            </div>

            <div class="flex items-center gap-4">
                <div class="flex items-center justify-end">
                    <flux:button variant="primary" type="submit" class="w-full">
                        {{ __('Save') }}
                    </flux:button>
                </div>
                <x-action-message class="me-3" on="profile-updated">
                    {{ __('Saved.') }}
                </x-action-message>
            </div>
        </form>

        @if ($this->showDeleteUser)
            <livewire:settings.delete-user-form />
        @endif

    </x-settings.layout>
</section>
