{{--
    Usage:
    <x-admin.modal id="create-modal" title="Add Academic Year" size="md">
        ... form content ...
    </x-admin.modal>

    Sizes: sm | md | lg | xl
--}}

@props([
    'id'    => 'modal',
    'title' => 'Modal',
    'size'  => 'md',
])

@php
    $sizes = [
        'sm' => 'max-w-sm',
        'md' => 'max-w-lg',
        'lg' => 'max-w-2xl',
        'xl' => 'max-w-4xl',
    ];
    $maxW = $sizes[$size] ?? 'max-w-lg';
@endphp

<div id="{{ $id }}"
     class="hs-overlay hidden size-full fixed top-0 start-0 z-[80] overflow-x-hidden overflow-y-auto pointer-events-none"
     role="dialog" tabindex="-1" aria-labelledby="{{ $id }}-label">

    <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500
                mt-0 opacity-0 ease-out transition-all {{ $maxW }} sm:w-full m-3 sm:mx-auto
                min-h-[calc(100%-3.5rem)] flex items-center">

        <div class="w-full flex flex-col bg-white border border-gray-200 shadow-sm rounded-xl
                    pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700">

            {{-- Header --}}
            <div class="flex justify-between items-center py-3 px-4 border-b dark:border-neutral-700">
                <h3 id="{{ $id }}-label"
                    class="font-semibold text-gray-800 dark:text-white text-sm">
                    {{ $title }}
                </h3>
                <button type="button"
                        class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full
                               border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200
                               dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400"
                        data-hs-overlay="#{{ $id }}">
                    <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg"
                         width="24" height="24" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Body --}}
            <div class="p-4 overflow-y-auto">
                {{ $slot }}
            </div>

        </div>
    </div>
</div>
