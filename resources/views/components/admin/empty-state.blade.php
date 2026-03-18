{{--
    resources/views/components/admin/empty-state.blade.php
    Usage: <x-admin.empty-state message="No data found." />
--}}

@props(['message' => 'No data found.'])

<div class="bg-white border border-gray-200 rounded-xl px-6 py-16 text-center dark:bg-neutral-800 dark:border-neutral-700">
    <svg class="w-10 h-10 text-gray-300 dark:text-neutral-600 mx-auto mb-3"
         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
        <path stroke-linecap="round" stroke-linejoin="round"
              d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
    </svg>
    <p class="text-sm text-gray-400 dark:text-neutral-500">{{ $message }}</p>
</div>
