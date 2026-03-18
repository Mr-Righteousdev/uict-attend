<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-white dark:bg-zinc-800">

    <flux:sidebar sticky collapsible class="bg-zinc-50 dark:bg-zinc-900 border-r border-zinc-200 dark:border-zinc-700">
        <flux:sidebar.header>
            <flux:sidebar.brand href="#" logo="https://fluxui.dev/img/demo/logo.png"
                logo:dark="https://fluxui.dev/img/demo/dark-mode-logo.png" name="UICT Attendance" />
            <flux:sidebar.collapse
                class="in-data-flux-sidebar-on-desktop:not-in-data-flux-sidebar-collapsed-desktop:-mr-2" />
        </flux:sidebar.header>
        <flux:sidebar.nav>
            @hasrole('super_admin')
            <flux:sidebar.item icon="user-group" :href="route('admin.dashboard')" :current="request()->routeIs('admin.dashboard')"
                wire:navigate>Home</flux:sidebar.item>

                <flux:sidebar.item icon="user-circle" :href="route('admin.users.index')" :current="request()->routeIs('admin.users.index')"
                wire:navigate>Users</flux:sidebar.item>

            <flux:sidebar.item icon="calendar" :href="route('admin.academic-years')" :current="request()->routeIs('admin.academic-years')"
                wire:navigate>Academic Years</flux:sidebar.item>

            <flux:sidebar.item icon="building-office-2" :href="route('admin.departments')" :current="request()->routeIs('admin.departments')"
                wire:navigate>Departments</flux:sidebar.item>

            <flux:sidebar.item icon="academic-cap" :href="route('admin.programmes')" :current="request()->routeIs('admin.programmes')"
                wire:navigate>Programmes</flux:sidebar.item>

                <flux:sidebar.item icon="book-open" :href="route('admin.course-units')" :current="request()->routeIs('admin.course-units')"
                wire:navigate>Course Units</flux:sidebar.item>

                <flux:sidebar.item icon="user" :href="route('admin.lecturers')" :current="request()->routeIs('admin.lecturers')"
                wire:navigate>Lecturers</flux:sidebar.item>

                <flux:sidebar.item icon="users" :href="route('admin.students')" :current="request()->routeIs('admin.students')"
                wire:navigate>Students</flux:sidebar.item>

                <flux:sidebar.item icon="document-text" :href="route('admin.enrollments')" :current="request()->routeIs('admin.enrollments')"
                wire:navigate>Enrollments</flux:sidebar.item>

                <flux:sidebar.item icon="chart-bar" :href="route('admin.reports')" :current="request()->routeIs('admin.reports')"
                wire:navigate>Reports</flux:sidebar.item>
                @endhasrole

                @hasrole('coordinator')


                <flux:sidebar.item icon="home" :href="route('coordinator.dashboard')" :current="request()->routeIs('coordinator.dashboard')"
                wire:navigate>Home</flux:sidebar.item>

                {{-- <flux:sidebar.item icon="home" :href="route('coordinator.enrollments')" :current="request()->routeIs('coordinator.enrollments')" --}}
                {{-- wire:navigate>Enrollments</flux:sidebar.item> --}}

                <flux:sidebar.item icon="calendar-days" :href="route('coordinator.sessions.index')" :current="request()->routeIs('coordinator.sessions.index')"
                wire:navigate>Sessions</flux:sidebar.item>

                <flux:sidebar.item icon="plus-circle" :href="route('coordinator.sessions.create')" :current="request()->routeIs('coordinator.sessions.create')"
                wire:navigate>Create Session</flux:sidebar.item>

                {{-- <flux:sidebar.item icon="home" :href="route('cordinator.sessions.mark')" :current="request()->routeIs('admin.enrollments')"
                wire:navigate>Mark Session</flux:sidebar.item> --}}

                <flux:sidebar.item icon="chart-bar" :href="route('coordinator.reports.index')" :current="request()->routeIs('coordinator.reports.index')"
                wire:navigate>Reports</flux:sidebar.item>
                @endhasrole

            {{-- <flux:sidebar.group expandable icon="star" heading="Favorites" class="grid">
                <flux:sidebar.item href="#">Marketing site</flux:sidebar.item>
                <flux:sidebar.item href="#">Android app</flux:sidebar.item>
                <flux:sidebar.item href="#">Brand guidelines</flux:sidebar.item>
            </flux:sidebar.group> --}}
        </flux:sidebar.nav>
        <flux:sidebar.spacer />
        <flux:sidebar.nav>
            <flux:sidebar.item icon="cog-6-tooth" :href="route('profile.edit')">Settings</flux:sidebar.item>
            {{-- <flux:sidebar.item icon="information-circle" href="#">Help</flux:sidebar.item> --}}
        </flux:sidebar.nav>
        <flux:dropdown position="top" align="start" class="max-lg:hidden">
            <flux:sidebar.profile :avatar="auth()->user()->getFirstMediaUrl('avatar', 'thumb')" :name="auth()->user()->name" />
            <flux:menu>
                {{-- <flux:menu.radio.group>
                    <flux:menu.radio checked>Olivia Martin</flux:menu.radio>
                    <flux:menu.radio>Truly Delta</flux:menu.radio>
                </flux:menu.radio.group> --}}
                <flux:menu.item icon=""
                        class="w-full cursor-pointer">
                        {{ Auth::user()->name }}
                    </flux:menu.item>
                    <flux:menu.item :href="route('profile.edit')" icon="user-circle"
                        class="w-full cursor-pointer">
                        Profile
                    </flux:menu.item>
                <flux:menu.separator />
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle"
                        class="w-full cursor-pointer" data-test="logout-button">
                        {{ __('Log out') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </flux:sidebar>



    <flux:header container
        class="block! bg-white lg:bg-zinc-50 dark:bg-zinc-900 border-b border-zinc-200 dark:border-zinc-700">


        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />
        {{-- <flux:brand href="#" logo="https://fluxui.dev/img/demo/logo.png" name="Acme Inc."
            class="max-lg:hidden dark:hidden" />
        <flux:brand href="#" logo="https://fluxui.dev/img/demo/dark-mode-logo.png" name="Acme Inc."
            class="max-lg:hidden! hidden dark:flex" /> --}}
        <flux:navbar class="-mb-px max-lg:hidden">

            <flux:navbar.item icon="cursor-arrow-ripple" href="#" current>{{ $title }}</flux:navbar.item>
            {{-- <flux:navbar.item icon="inbox" badge="12" href="#">Inbox</flux:navbar.item>
            <flux:navbar.item icon="document-text" href="#">Documents</flux:navbar.item>
            <flux:navbar.item icon="calendar" href="#">Calendar</flux:navbar.item>
            <flux:separator vertical variant="subtle" class="my-2" />
            <flux:dropdown class="max-lg:hidden">
                <flux:navbar.item icon:trailing="chevron-down">Favorites</flux:navbar.item>
                <flux:navmenu>
                    <flux:navmenu.item href="#">Marketing site</flux:navmenu.item>
                    <flux:navmenu.item href="#">Android app</flux:navmenu.item>
                    <flux:navmenu.item href="#">Brand guidelines</flux:navmenu.item>
                </flux:navmenu>
            </flux:dropdown> --}}
        </flux:navbar>
        <flux:spacer />
        <flux:navbar class="me-4">
            {{-- <flux:navbar.item icon="magnifying-glass" href="#" label="Search" /> --}}
            <flux:button x-data x-on:click="$flux.dark = ! $flux.dark" icon="moon" variant="subtle"
                aria-label="Toggle dark mode" />
            <flux:navbar.item class="max-lg:hidden" icon="cog-6-tooth" :href="route('profile.edit')" label="Settings" />
            {{-- <flux:navbar.item class="max-lg:hidden" icon="information-circle" href="#" label="Help" /> --}}
        </flux:navbar>
        <flux:dropdown position="top" align="start">
            <flux:profile :avatar="auth()->user()->getFirstMediaUrl('avatar', 'thumb')" />
            <flux:menu>
                {{-- <flux:menu.radio.group>
                    <flux:menu.radio checked>Olivia Martin</flux:menu.radio>
                    <flux:menu.radio>Truly Delta</flux:menu.radio>
                </flux:menu.radio.group> --}}
                <flux:menu.item icon=""
                        class="w-full cursor-pointer">
                        {{ Auth::user()->name }}
                    </flux:menu.item>
                    <flux:menu.item :href="route('profile.edit')" icon="user-circle"
                        class="w-full cursor-pointer">
                        Profile
                    </flux:menu.item>
                <flux:menu.separator />
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle"
                        class="w-full cursor-pointer" data-test="logout-button">
                        {{ __('Log out') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </flux:header>



    <!-- Mobile User Menu -->
    <flux:header class="lg:hidden">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

        <flux:spacer />

        <flux:dropdown position="top" align="end">
            <flux:profile :initials="auth()->user()->initials()" icon-trailing="chevron-down" />

            <flux:menu>
                <flux:menu.radio.group>
                    <div class="p-0 text-sm font-normal">
                        <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                            <flux:avatar :name="auth()->user()->name" :initials="auth()->user()->initials()" />

                            <div class="grid flex-1 text-start text-sm leading-tight">
                                <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                            </div>
                        </div>
                    </div>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <flux:menu.radio.group>
                    <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                        {{ __('Settings') }}
                    </flux:menu.item>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle"
                        class="w-full cursor-pointer" data-test="logout-button">
                        {{ __('Log out') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </flux:header>

    {{ $slot }}

     @livewire('notifications') {{-- Only required if you wish to send flash notifications --}}

    @filamentScripts
    @fluxScripts
</body>

</html>
