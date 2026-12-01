@props([
    'name',
    'title' => null,
    'maxWidth' => 'md',
])

@php
$maxWidths = [
    'sm' => 'max-w-sm',
    'md' => 'max-w-md',
    'lg' => 'max-w-lg',
    'xl' => 'max-w-xl',
    '2xl' => 'max-w-2xl',
    '4xl' => 'max-w-4xl',
];
$widthClass = $maxWidths[$maxWidth] ?? 'max-w-md';
@endphp

<div
    x-data="{ open: false }"
    x-show="open"
    x-on:open-modal.window="if ($event.detail.name === '{{ $name }}') open = true"
    x-on:close-modal.window="if ($event.detail.name === '{{ $name }}') open = false"
    x-on:keydown.escape.window="if (open) open = false"
    style="display: none;"
    class="fixed inset-0 z-50 overflow-y-auto"
>
    <!-- Backdrop -->
    <div 
        x-show="open"
        x-transition:enter="ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-slate-950/70 backdrop-blur-sm"
        @click="open = false"
    ></div>

    <!-- Modal Dialog -->
    <div class="flex min-h-full items-center justify-center p-4 text-center">
        <div
            x-show="open"
            role="dialog"
            aria-modal="true"
            @if($title) aria-labelledby="modal-title-{{ $name }}" @else aria-label="Dialog" @endif
            x-transition:enter="ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="relative w-full max-w-[calc(100vw-2rem)] {{ $widthClass }} transform overflow-hidden rounded-2xl bg-white dark:bg-[#0D2B3E] border border-slate-200 dark:border-[#244456] p-6 text-left align-middle shadow-2xl transition-all"
        >
            <div class="flex items-start justify-between gap-3 pb-4 border-b border-slate-100 dark:border-[#244456]/60 mb-4">
                @if($title)
                    <h3 id="modal-title-{{ $name }}" class="text-sm font-bold text-slate-900 dark:text-slate-100 tracking-tight">{{ $title }}</h3>
                @endif
                <button type="button" @click="open = false" aria-label="Tutup dialog" class="min-h-11 min-w-11 -mr-2 -mt-2 flex shrink-0 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-800 dark:text-slate-300 dark:hover:bg-[#12364A] dark:hover:text-white">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="text-xs text-slate-700 dark:text-slate-200">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>

