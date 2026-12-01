@props([
    'title',
    'value',
    'subtitle' => null,
    'delta' => null,
    'deltaType' => 'neutral', // positive, negative, neutral, info, warning
    'icon' => null,
    'accent' => 'cyan', // cyan, emerald, amber, rose
])

@php
$accentBorder = [
    'cyan' => 'border-cyan-500/25 dark:border-cyan-500/35 hover:border-cyan-400/60',
    'emerald' => 'border-emerald-500/25 dark:border-emerald-500/35 hover:border-emerald-400/60',
    'amber' => 'border-amber-500/25 dark:border-amber-500/35 hover:border-amber-400/60',
    'rose' => 'border-rose-500/25 dark:border-rose-500/35 hover:border-rose-400/60',
][$accent] ?? 'border-slate-200 dark:border-[#244456]';

$accentTopBar = [
    'cyan' => 'from-cyan-400 via-sky-400 to-teal-400',
    'emerald' => 'from-emerald-400 via-teal-400 to-cyan-400',
    'amber' => 'from-amber-400 via-orange-400 to-yellow-300',
    'rose' => 'from-rose-500 via-pink-500 to-amber-400',
][$accent] ?? 'from-cyan-400 to-blue-500';

$accentGlow = [
    'cyan' => 'bg-cyan-500/10',
    'emerald' => 'bg-emerald-500/10',
    'amber' => 'bg-amber-500/10',
    'rose' => 'bg-rose-500/10',
][$accent] ?? 'bg-cyan-500/10';

$accentIcon = [
    'cyan' => 'bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 ring-1 ring-cyan-500/20',
    'emerald' => 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 ring-1 ring-emerald-500/20',
    'amber' => 'bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 ring-1 ring-amber-500/20',
    'rose' => 'bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 ring-1 ring-rose-500/20',
][$accent] ?? 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300';
@endphp

<div {{ $attributes->merge(['class' => 'group p-5 rounded-2xl bg-white dark:bg-gradient-to-br dark:from-[#0C273B] dark:to-[#081C2C] border ' . $accentBorder . ' shadow-sm relative overflow-hidden transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-cyan-950/30']) }}>
    <div class="absolute inset-x-0 top-0 h-[2px] bg-gradient-to-r {{ $accentTopBar }} opacity-80 group-hover:opacity-100 transition-opacity"></div>
    <div class="absolute -right-6 -top-6 w-20 h-20 rounded-full {{ $accentGlow }} blur-xl pointer-events-none opacity-60 group-hover:opacity-100 transition-opacity"></div>

    <div class="flex items-center justify-between mb-3 relative">
        <span class="text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider">{{ $title }}</span>
        @if($icon)
            <div class="w-9 h-9 rounded-xl flex items-center justify-center {{ $accentIcon }}">
                {!! $icon !!}
            </div>
        @endif
    </div>

    <div class="flex flex-wrap items-baseline gap-2 mb-1 relative">
        <span class="text-2xl font-black text-slate-900 dark:text-white tracking-tight font-mono whitespace-nowrap">{{ $value }}</span>
        @if($delta)
            <span class="px-2 py-0.5 rounded-md text-[11px] font-bold uppercase tracking-wide whitespace-nowrap {{ match($deltaType) {
                'positive' => 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/25',
                'negative' => 'bg-rose-500/15 text-rose-700 dark:text-rose-300 border border-rose-500/25',
                'info' => 'bg-cyan-500/15 text-cyan-800 dark:text-cyan-200 border border-cyan-500/25',
                'warning' => 'bg-amber-500/15 text-amber-800 dark:text-amber-200 border border-amber-500/25',
                default => 'bg-slate-500/15 text-slate-700 dark:text-slate-200 border border-slate-500/25',
            } }}">
                {{ $delta }}
            </span>
        @endif
    </div>

    @if($subtitle)
        <p class="text-xs text-slate-600 dark:text-slate-300 line-clamp-2 mt-1.5 relative leading-relaxed">{{ $subtitle }}</p>
    @endif
</div>

