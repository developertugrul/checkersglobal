@props([
    'label' => '',
    'value' => 0,
    'color' => 'blue',
    'icon' => 'users',
])

@php
    $palette = [
        'blue' => ['wrapper' => 'bg-blue-50 dark:bg-blue-900/20', 'icon' => 'bg-blue-100 text-blue-600 dark:bg-blue-900/40 dark:text-blue-200', 'value' => 'text-blue-900 dark:text-blue-100'],
        'green' => ['wrapper' => 'bg-emerald-50 dark:bg-emerald-900/20', 'icon' => 'bg-emerald-100 text-emerald-600 dark:bg-emerald-900/40 dark:text-emerald-200', 'value' => 'text-emerald-900 dark:text-emerald-100'],
        'yellow' => ['wrapper' => 'bg-amber-50 dark:bg-amber-900/20', 'icon' => 'bg-amber-100 text-amber-600 dark:bg-amber-900/40 dark:text-amber-200', 'value' => 'text-amber-900 dark:text-amber-100'],
        'purple' => ['wrapper' => 'bg-purple-50 dark:bg-purple-900/20', 'icon' => 'bg-purple-100 text-purple-600 dark:bg-purple-900/40 dark:text-purple-200', 'value' => 'text-purple-900 dark:text-purple-100'],
    ];

    $icons = [
        'users' => 'M12 11c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm0 2c2.67 0 8 1.34 8 4v1H4v-1c0-2.66 5.33-4 8-4z',
        'check' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        'shield' => 'M12 3l7 4v5c0 4.97-3.58 9.74-7 11-3.42-1.26-7-6.03-7-11V7l7-4z',
        'badge' => 'M12 2l2.09 6.26H21l-5.17 3.76L17.91 18 12 13.99 6.09 18l1.08-5.98L2 8.26h6.91L12 2z',
    ];

    $selected = $palette[$color] ?? $palette['blue'];
    $path = $icons[$icon] ?? $icons['users'];
@endphp

<div class="rounded-xl p-4 {{ $selected['wrapper'] }}">
    <div class="flex items-center gap-3">
        <span class="flex h-10 w-10 items-center justify-center rounded-lg {{ $selected['icon'] }}">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="{{ $path }}" />
            </svg>
        </span>
        <div>
            <p class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ $label }}</p>
            <p class="text-2xl font-bold {{ $selected['value'] }}">{{ number_format($value) }}</p>
        </div>
    </div>
</div>
