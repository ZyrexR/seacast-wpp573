@props([
    'type' => 'hsi', // hsi, dom, bycatch, bathymetry
    'title' => 'Skala Kesesuaian Habitat (HSI)',
])

<div {{ $attributes->merge(['class' => 'bg-white/95 dark:bg-[#0D2B3E]/95 backdrop-blur-md p-4 rounded-2xl border border-slate-200 dark:border-[#244456] shadow-md text-xs']) }}>
    <div class="font-bold text-slate-900 dark:text-slate-100 mb-2 flex items-center justify-between gap-2">
        <span>{{ $title }}</span>
        <span class="text-floor text-cyan-600 dark:text-cyan-400 font-mono">0.0 - 1.0</span>
    </div>

    @if($type === 'hsi')
        <div class="space-y-1.5 text-floor text-slate-700 dark:text-slate-200">
            <div class="flex items-center justify-between gap-2"><span>Hotspot tinggi (&ge; 0,70)</span><span class="w-3 h-3 rounded shrink-0" style="background:#ef4444"></span></div>
            <div class="flex items-center justify-between gap-2"><span>Potensial (0,55–0,69)</span><span class="w-3 h-3 rounded shrink-0" style="background:#eab308"></span></div>
            <div class="flex items-center justify-between gap-2"><span>Sedang (0,40–0,54)</span><span class="w-3 h-3 rounded shrink-0" style="background:#06b6d4"></span></div>
            <div class="flex items-center justify-between gap-2"><span>Rendah (0,25–0,39)</span><span class="w-3 h-3 rounded shrink-0" style="background:#134e4a"></span></div>
            <div class="flex items-center justify-between gap-2"><span>Non-habitat (&lt; 0,25)</span><span class="w-3 h-3 rounded shrink-0" style="background:#0f172a"></span></div>
        </div>
    @elseif($type === 'dom')
        <div class="space-y-1.5 pt-1">
            <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 shrink-0 rounded-full" style="background:#22d3ee"></span><span class="font-semibold text-cyan-700 dark:text-cyan-300">Z1</span> Perairan pesisir (&le; 12 NM)</div>
            <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 shrink-0 rounded-full" style="background:#3b82f6"></span><span class="font-semibold text-blue-700 dark:text-blue-300">Z2</span> Lepas pantai (12–60 NM)</div>
            <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 shrink-0 rounded-full" style="background:#10b981"></span><span class="font-semibold text-emerald-700 dark:text-emerald-300">Z3</span> Inti daerah makan</div>
            <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 shrink-0 rounded-full" style="background:#14b8a6"></span><span class="font-semibold text-teal-700 dark:text-teal-300">Z4</span> Daerah asuhan (Nursery)</div>
            <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 shrink-0 rounded-full" style="background:#f59e0b"></span><span class="font-semibold text-amber-700 dark:text-amber-300">Z5</span> Risiko tangkapan sampingan</div>
            <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 shrink-0 rounded-full" style="background:#334155"></span><span class="font-semibold text-slate-700 dark:text-slate-300">GEN</span> Zona umum / perairan terbuka</div>
        </div>
    @elseif($type === 'bycatch')
        <div class="space-y-1.5 pt-1">
            <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span><span class="font-semibold text-emerald-400">GREEN</span> Aman (&lt;150m / &gt;1200m)</div>
            <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span><span class="font-semibold text-amber-400">YELLOW</span> Waspada Lereng Benua</div>
            <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span><span class="font-semibold text-rose-400">RED</span> Risiko Tinggi Bycatch IOTC</div>
        </div>
    @endif
</div>

