<x-layouts.dashboard title="Ruang Kendali Eksekutif" :withMap="true">
    <div class="space-y-6">
        <!-- Header & Live Telemetry Banner -->
        <div class="relative overflow-hidden rounded-2xl glass-ocean border border-cyan-500/25 p-5 shadow-xl">
            <div class="absolute inset-0 ocean-grid-bg opacity-30 pointer-events-none"></div>
            <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded-full bg-cyan-500/10 border border-cyan-400/30 text-[10px] font-mono font-bold text-cyan-300 uppercase tracking-wider mb-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 pulse-beacon"></span>
                        <span>Telemetri WPPNRI 573 &bull; {{ \App\Support\SeacastFormat::date($latestDate) }}</span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-black text-white tracking-tight">
                        Ruang Kendali Eksekutif Oseanografi
                    </h1>
                    <p class="text-xs text-slate-300 mt-1">
                        Telemetri harian per tanggal <span class="font-mono font-bold text-cyan-300">{{ \App\Support\SeacastFormat::date($latestDate, true) }}</span> &bull; WPPNRI 573 (PPN Prigi &amp; PPS Cilacap)
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <x-ui.button href="{{ route('dashboard.dpi-radar') }}" variant="outline" size="sm" class="border-cyan-500/35 text-cyan-200 hover:bg-[#12364A]">
                        DPI Radar
                    </x-ui.button>
                    <x-ui.button href="{{ route('dashboard.trip-planner') }}" variant="primary" size="sm" class="shadow-lg shadow-cyan-500/25">
                        <svg class="w-4 h-4 mr-1 text-slate-950" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        Trip Planner
                    </x-ui.button>
                    @if(auth()->check() && auth()->user()->isAdmin())
                    <x-ui.button href="{{ route('dashboard.system-status') }}" variant="secondary" size="sm">
                        <svg class="w-4 h-4 mr-1 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        Status Sistem
                    </x-ui.button>
                    @endif
                </div>
            </div>
        </div>

        <!-- 4 Dynamic KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-ui.stat-card
                title="Hotspot Tangkap Hari Ini"
                value="{{ \App\Support\SeacastFormat::integer($hotspotsCount) }} Sel"
                subtitle="HSI ≥ 0,70 (Cakalang & Tuna Sirip Kuning)"
                delta="Terkini"
                deltaType="positive"
                accent="rose"
            />

            <x-ui.stat-card
                title="Tinggi Gelombang Signifikan"
                value="{{ \App\Support\SeacastFormat::decimal($avgWave, 2) }} m"
                subtitle="Prakiraan Rata-Rata WPP 573"
                delta="Waspada"
                deltaType="neutral"
                accent="amber"
            />

            <x-ui.stat-card
                title="Kesesuaian Habitat Tongkol"
                value="{{ \App\Support\SeacastFormat::decimal($tongkolHsi, 3) }}"
                subtitle="Pendaratan Terbesar WPPNRI 573"
                delta="Pendaratan #1"
                deltaType="neutral"
                accent="emerald"
            />

            <x-ui.stat-card
                title="Proteksi Bycatch Megafauna"
                value="{{ \App\Support\SeacastFormat::decimal($safeBycatchPct, 1) }}%"
                subtitle="Screening Lereng Batimetri Standar IOTC"
                delta="Zona Aman"
                deltaType="positive"
                accent="cyan"
            />
        </div>

        <!-- Geospatial Radar Map Preview & DOM Allocation Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Left 8 Cols: Leaflet GIS Ocean Map Container -->
            <div class="lg:col-span-8 bg-[#091F30] border border-[#244456] rounded-2xl p-4 shadow-xl flex flex-col space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1.5">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 animate-ping shrink-0"></span>
                        <h2 class="text-xs font-bold text-slate-100 uppercase tracking-wider">Canvas Geospasial Samudera Hindia (WPPNRI 573)</h2>
                    </div>
                    <span class="text-floor font-mono text-slate-300">EPSG:4326 &bull; Multi-Basemap GIS</span>
                </div>

                <!-- Reusable Map Component with Alpine.js -->
                <div 
                    x-data="seacastMap({ center: [110.5, -8.8], zoom: 6.8 })" 
                    x-init="initMap()" 
                    class="w-full h-80 sm:h-96 rounded-xl overflow-hidden relative bg-[#061524] border border-[#244456]/60"
                >
                    <div x-ref="mapContainer" class="w-full h-full"></div>

                    <!-- Basemap Switcher Controls -->
                    <div class="absolute top-3 left-3 z-[1000]">
                        <x-ui.map-basemap-switcher activeVar="currentBasemap" setFn="setBasemap" :compact="true" />
                    </div>

                    <!-- Loading State -->
                    <div x-show="!loaded && !error" class="absolute inset-0 bg-[#071B2B]/85 flex items-center justify-center text-xs font-mono text-cyan-400 z-[1050]">
                        Memuat Tile Peta Samudera...
                    </div>

                    <!-- Reset Controls -->
                    <div class="absolute top-3 right-3 z-[1000]">
                        <button type="button" @click="resetView()" title="Fokus WPPNRI 573" aria-label="Fokus WPPNRI 573" class="w-11 h-11 sm:w-9 sm:h-9 flex items-center justify-center rounded-xl bg-[#091F30]/90 border border-[#244456] text-cyan-400 hover:text-white shadow-lg text-xs">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        </button>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 text-floor text-slate-300 pt-1">
                    <span>Pangkalan: PPN Prigi (Jatim) &bull; PPS Cilacap (Jateng)</span>
                    <a href="{{ route('dashboard.dpi-radar') }}" class="text-cyan-400 hover:underline font-semibold whitespace-nowrap">Buka Radar Penuh &rarr;</a>
                </div>
            </div>

            <!-- Right 4 Cols: DOM 5-Zone Breakdown & Quick Navigation -->
            <div class="lg:col-span-4 space-y-4">
                <x-ui.card title="Alokasi Zonasi DOM Dinamis" subtitle="Hierarki Konservasi vs Penangkapan">
                    <div class="space-y-3">
                        @foreach($domBreakdown as $b)
                            @php
                                $badgeVariant = match($b->dom_zone) {
                                    'Z1_PFG_INSHORE' => 'z1',
                                    'Z2_PFG_OFFSHORE' => 'z2',
                                    'Z3_FEEDING_CORE' => 'z3',
                                    'Z4_NURSERY_GROUND' => 'z4',
                                    'Z5_BYCATCH_SCREENING', 'Z5_BYCATCH_RISK' => 'z5',
                                    default => 'gen',
                                };
                            @endphp
                            <div class="flex items-center justify-between p-2.5 rounded-xl bg-[#071B2B] border border-[#244456]/70 text-xs">
                                <div class="flex items-center gap-2">
                                    <x-ui.badge :variant="$badgeVariant">{{ str_replace('_', ' ', $b->dom_zone) }}</x-ui.badge>
                                </div>
                                <span class="font-mono font-bold text-slate-200">{{ \App\Support\SeacastFormat::integer($b->cell_count) }} Sel</span>
                            </div>
                        @endforeach
                    </div>

                    <x-slot:footer>
                        Total Sel Terklasifikasi: {{ \App\Support\SeacastFormat::integer($totalCells) }} Poligon WPP 573
                    </x-slot:footer>
                </x-ui.card>

                <!-- Quick Operational Module Links -->
                <div class="p-4 rounded-2xl bg-[#091F30] border border-[#244456] space-y-2.5 text-xs">
                    <span class="text-floor font-mono uppercase tracking-wider text-slate-400 block font-bold">Modul Cepat Nelayan & Syahbandar:</span>
                    <a href="{{ route('dashboard.trip-planner') }}" class="flex items-center justify-between p-2.5 rounded-xl bg-[#071B2B] hover:bg-[#12364A] text-slate-200 hover:text-white transition group border border-[#244456]/60">
                        <span class="font-semibold flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span>
                            Trip Planner & Surat Persetujuan Berlayar
                        </span>
                        <span class="text-cyan-400 group-hover:translate-x-0.5 transition-transform">&rarr;</span>
                    </a>
                    <a href="{{ route('dashboard.fleet-analytics') }}" class="flex items-center justify-between p-2.5 rounded-xl bg-[#071B2B] hover:bg-[#12364A] text-slate-200 hover:text-white transition group border border-[#244456]/60">
                        <span class="font-semibold flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                            Analitik Armada (Prigi &amp; Cilacap)
                        </span>
                        <span class="text-cyan-400 group-hover:translate-x-0.5 transition-transform">&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layouts.dashboard>

