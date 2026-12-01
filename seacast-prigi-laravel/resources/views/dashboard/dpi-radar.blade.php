<x-layouts.dashboard title="DPI Radar Geospasial WPPNRI 573 — SEACAST" :fullBleed="true" :withMap="true">

    @push('styles')
    <style>
        body:has([data-radar-root]) { height: 100vh; height: 100dvh; overflow: hidden; }
        body:has([data-radar-root]) > div.flex-1 { min-height: 0; height: 100%; overflow: hidden; }
        #main-content:has([data-radar-root]) { min-height: 0; overflow: hidden; }
        /* Custom Dark Leaflet Map Styling */
        .leaflet-container {
            background-color: #020617 !important;
            font-family: inherit !important;
        }
        .leaflet-popup-content-wrapper,
        .mapcn-dark-popup .leaflet-popup-content-wrapper {
            background: transparent !important;
            padding: 0 !important;
            box-shadow: none !important;
            border-radius: 0.75rem !important;
        }
        .leaflet-popup-content {
            margin: 0 !important;
            line-height: inherit !important;
        }
        .leaflet-popup-tip {
            background-color: #020617 !important;
            border: 1px solid #1e293b !important;
        }
        .leaflet-control-scale-line {
            background: rgba(15, 23, 42, 0.9) !important;
            border-color: #38bdf8 !important;
            color: #e2e8f0 !important;
            font-family: monospace !important;
            font-size: 11px !important;
            padding: 2px 6px !important;
            border-radius: 4px !important;
            backdrop-filter: blur(8px) !important;
        }
        .leaflet-control-attribution {
            background: rgba(2, 6, 23, 0.75) !important;
            color: #94a3b8 !important;
            font-size: 10px !important;
            border-top-left-radius: 6px;
        }
        .leaflet-control-attribution a {
            color: #67e8f9 !important;
        }
        .custom-leaflet-tooltip {
            background: rgba(2, 6, 23, 0.95) !important;
            border: 1px solid rgba(34, 211, 238, 0.4) !important;
            color: #e2e8f0 !important;
            font-size: 11px !important;
            font-family: monospace !important;
            border-radius: 8px !important;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.8) !important;
            padding: 6px 10px !important;
        }
        .custom-leaflet-tooltip::before {
            border-top-color: rgba(2, 6, 23, 0.95) !important;
        }
        .leaflet-container a.seacast-popup-cta {
            color: #020617 !important;
        }
    </style>
    @endpush

    <div
        x-data="dpiRadarApp({ latestDate: '{{ $latestDate }}' })"
        x-ref="radarRoot"
        data-radar-root
        x-init="initRadar()"
        class="flex flex-col flex-1 h-[calc(100vh-4rem)] h-[calc(100dvh-4rem)] min-h-0 overflow-hidden bg-slate-950"
        :class="isFullscreen ? '!h-screen !overflow-hidden' : ''"
    >

        <!-- Header Controls & Provenance Banner (Responsive Wrap, Zero Mobile Clipping) -->
        <header class="relative z-[1100] flex-shrink-0 bg-slate-900/95 border-b border-slate-800/90 px-3 sm:px-4 py-2 backdrop-blur-md">
            <div class="flex items-center gap-2 min-w-0">
                <div class="hidden xl:flex items-center gap-2.5 min-w-0 shrink-0">
                    <div class="w-8 h-8 rounded-lg bg-cyan-500/10 border border-cyan-500/30 flex items-center justify-center text-cyan-400 shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <h1 class="text-xs sm:text-sm font-semibold tracking-wide text-white uppercase truncate">DPI Radar Spasial WPPNRI 573</h1>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-mono bg-cyan-500/10 border border-cyan-500/30 text-cyan-200 shrink-0">
                                Snapshot: {{ $latestDate }}
                            </span>
                            <span
                                class="hidden md:inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-mono bg-amber-500/10 border border-amber-500/30 text-amber-200 shrink-0"
                                :title="'Bukti spasial: ' + (provenance.validation_status || 'UNVERIFIED_NO_OCCURRENCE_AUDIT') + ' | Sumber: ' + (provenance.source_mode || 'DATABASE_SNAPSHOT_SOURCE_UNVERIFIED')"
                                x-text="provenanceBadgeLabel">
                                Model Proxy HSI
                            </span>
                        </div>
                        <p class="hidden 2xl:block text-xs text-slate-300 truncate">8.129 Poligon PostGIS &bull; Batimetri GEBCO &bull; Komoditas TCT: Cakalang, Tuna Sirip Kuning &amp; Tongkol Krai</p>
                    </div>
                </div>

                <button type="button" @click="toggleFilterPanel()" :aria-expanded="isMobileViewport ? mobileFiltersOpen : desktopFiltersOpen" aria-controls="radar-filter-panel" class="shrink-0 min-h-11 px-3 rounded-lg border border-cyan-500/50 bg-slate-900 text-cyan-200 text-xs font-semibold">Panel Filter</button>
                <div class="flex flex-nowrap items-center gap-1.5 sm:gap-2 min-w-0 overflow-x-auto whitespace-nowrap">
                    <!-- Dual-Hub Corridor Switcher -->
                    <div class="flex items-center p-0.5 rounded-lg bg-slate-950/90 border border-slate-800 text-xs font-semibold select-none">
                        <button
                            type="button"
                            @click="setHub('prigi')"
                            :class="activeHub === 'prigi' ? 'bg-cyan-500 text-slate-950 shadow-md font-bold' : 'text-slate-300 hover:text-white'"
                            class="px-2.5 min-h-11 rounded-md transition flex items-center gap-1 text-xs">
                            <span>PPN Prigi</span>
                            <span class="hidden xl:inline text-[11px] font-mono opacity-80">(Jatim)</span>
                        </button>
                        <button
                            type="button"
                            @click="setHub('cilacap')"
                            :class="activeHub === 'cilacap' ? 'bg-cyan-500 text-slate-950 shadow-md font-bold' : 'text-slate-300 hover:text-white'"
                            class="px-2.5 min-h-11 rounded-md transition flex items-center gap-1 text-xs">
                            <span>PPS Cilacap</span>
                            <span class="hidden xl:inline text-[11px] font-mono opacity-80">(Jateng)</span>
                        </button>
                    </div>

                    <!-- Ocean Current Streamlines Toggle -->
                    <button
                        type="button"
                        @click="toggleOceanCurrents()"
                        :aria-pressed="oceanCurrentsActive"
                        :class="oceanCurrentsActive ? 'bg-cyan-500/20 border-cyan-500/60 text-cyan-200 shadow-[0_0_12px_rgba(34,211,238,0.2)]' : 'bg-slate-800/80 border-slate-700/80 text-slate-300 hover:text-white'"
                        class="flex min-h-11 min-w-11 items-center gap-1.5 px-2.5 rounded-lg border text-xs font-medium transition active:scale-95 select-none"
                        title="Aktifkan/Nonaktifkan Lapisan Arus Laut">
                        <span :class="oceanCurrentsActive ? 'bg-cyan-400' : 'bg-slate-400'" class="inline-flex rounded-full h-2 w-2 shrink-0"></span>
                        <span>Arus Laut 60 FPS</span>
                    </button>

                    <!-- BMKG maritime forecast -->
                    @php
                        $bmkgAvailable = is_array($bmkgLive ?? null)
                            && ($bmkgLive['available'] ?? false) === true
                            && is_numeric($bmkgLive['max_wave_height'] ?? null);
                        $bmkgPort = $bmkgAvailable && is_array($bmkgLive['port'] ?? null) ? $bmkgLive['port'] : [];
                        $bmkgOcean = $bmkgAvailable && is_array($bmkgLive['ocean_offshore'] ?? null) ? $bmkgLive['ocean_offshore'] : [];
                        $bmkgStatus = $bmkgAvailable ? ($bmkgLive['overall_safety']['status'] ?? null) : null;
                        $bmkgBadge = match ($bmkgStatus) {
                            'DANGER' => 'BAHAYA', 'WARNING' => 'WASPADA', 'SAFE' => 'AMAN MELAUT',
                            default => 'Data BMKG Belum Tersedia',
                        };
                        $bmkgClass = match ($bmkgStatus) {
                            'DANGER' => 'bg-rose-500/20 text-rose-200 border-rose-500/40',
                            'SAFE' => 'bg-emerald-500/20 text-emerald-200 border-emerald-500/40',
                            default => 'bg-amber-500/20 text-amber-200 border-amber-500/40',
                        };
                    @endphp
                    <div class="relative" x-data="{ bmkgOpen: false }">
                        <button type="button" @click="bmkgOpen = !bmkgOpen" :aria-expanded="bmkgOpen"
                            aria-label="Informasi prakiraan maritim BMKG"
                            class="flex min-h-11 min-w-11 items-center gap-1.5 px-2.5 bg-slate-800/90 border border-slate-600 rounded-lg text-xs text-slate-100">
                            <span class="font-bold text-cyan-300 hidden sm:inline">BMKG:</span>
                            <span class="font-mono font-bold">{{ $bmkgAvailable ? \App\Support\SeacastFormat::decimal($bmkgLive['max_wave_height'], 1).' m' : 'Tidak tersedia' }}</span>
                            <span class="px-1.5 py-0.5 rounded text-[11px] font-semibold border {{ $bmkgClass }}">{{ $bmkgBadge }}</span>
                        </button>
                        <div x-show="bmkgOpen" @click.away="bmkgOpen = false" x-transition
                            class="fixed left-3 right-3 sm:left-auto sm:right-4 top-32 sm:w-80 bg-slate-950 border border-slate-700 rounded-xl shadow-2xl p-3.5 z-[1200] text-xs space-y-2.5" style="display: none;">
                            <div class="font-bold text-white border-b border-slate-800 pb-2">Buletin BMKG Maritim</div>
                            <div class="space-y-1.5 text-slate-200">
                                <div>Gelombang: {{ $bmkgAvailable ? \App\Support\SeacastFormat::decimal($bmkgLive['max_wave_height'], 1).' m' : 'Tidak tersedia' }}</div>
                                <div>Angin: {{ isset($bmkgPort['wind_speed']) ? \App\Support\SeacastFormat::decimal($bmkgPort['wind_speed'], 1).' kt' : 'Tidak tersedia' }}{{ !empty($bmkgPort['wind_from']) ? ' ('.$bmkgPort['wind_from'].')' : '' }}</div>
                                <div>Prakirawan: {{ $bmkgOcean['nama_prakirawan'] ?? 'Tidak tersedia' }}</div>
                                <div>Waktu terbit: {{ $bmkgOcean['issued'] ?? 'Tidak tersedia' }}</div>
                            </div>
                            @unless($bmkgAvailable)
                                <p class="text-amber-200">Gagal memuat prakiraan maritim BMKG. Periksa kanal resmi BMKG sebelum melaut.</p>
                            @endunless
                            <a href="https://maritim.bmkg.go.id/" target="_blank" rel="noopener noreferrer" class="inline-block text-cyan-300 underline">Buka kanal resmi BMKG</a>
                        </div>
                    </div>

                    <!-- Reset Filters Button -->
                    <button
                        type="button"
                        @click="resetFilters()"
                        aria-label="Reset Filter Radar"
                        class="inline-flex min-h-11 min-w-11 items-center gap-1.5 px-2.5 bg-slate-800 hover:bg-slate-700 text-slate-200 hover:text-white rounded-lg text-xs font-medium border border-slate-700 transition active:scale-95 select-none">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span>Reset</span>
                    </button>
                </div>
            </div>
        </header>

        <!-- Main Body: Filter Sidebar + Interactive Map -->
        <div class="flex flex-1 min-h-0 lg:min-h-0 overflow-hidden relative">

            <!-- Mobile Backdrop -->
            <div x-show="mobileFiltersOpen" @click="mobileFiltersOpen = false" class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm z-[1150] lg:hidden" x-transition.opacity style="display: none;"></div>

            <!-- Filter Sidebar (Slide-over on Mobile, Static Sidebar on Desktop) -->
            <aside
                id="radar-filter-panel"
                aria-label="Panel filter dan detail DPI"
                @keydown.escape.window="if (mobileFiltersOpen) mobileFiltersOpen = false"
                :class="[(mobileFiltersOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'), desktopFiltersOpen ? 'lg:flex' : 'lg:!hidden']"
                class="fixed inset-y-0 left-0 z-[1200] w-72 flex-shrink-0 bg-slate-900/95 border-r border-slate-800 flex flex-col overflow-y-auto transition-transform duration-300 ease-out lg:relative lg:z-20">

                <!-- Mobile Drawer Header -->
                <div class="lg:hidden flex items-center justify-between p-3 border-b border-slate-800 bg-slate-950">
                    <span class="text-xs font-bold uppercase tracking-wider text-cyan-400">Parameter Filter DPI</span>
                    <button type="button" @click="mobileFiltersOpen = false" class="w-11 h-11 flex items-center justify-center rounded-lg text-slate-300 hover:text-white hover:bg-slate-800" aria-label="Tutup Filter">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="p-3.5 space-y-4">
                    <!-- Compact KPI Summary Strip -->
                    <div class="grid grid-cols-2 gap-1.5 bg-slate-950/70 p-2 rounded-lg border border-slate-800 text-xs">
                        <div class="px-2 py-1.5 bg-slate-900/90 rounded border border-slate-800 flex items-center justify-between">
                            <span class="text-slate-300 font-mono">Sel</span>
                            <span class="font-bold font-mono text-cyan-300" x-text="filteredCount">...</span>
                        </div>
                        <div class="px-2 py-1.5 bg-slate-900/90 rounded border border-slate-800 flex items-center justify-between">
                            <span class="text-slate-300 font-mono">Hotspot</span>
                            <span class="font-bold font-mono text-amber-300" x-text="hotspotCount">...</span>
                        </div>
                        <div class="px-2 py-1.5 bg-slate-900/90 rounded border border-slate-800 flex items-center justify-between">
                            <span class="text-slate-300 font-mono">Mean HSI</span>
                            <span class="font-bold font-mono text-emerald-300" x-text="meanHsi">...</span>
                        </div>
                        <div class="px-2 py-1.5 bg-slate-900/90 rounded border border-slate-800 flex items-center justify-between">
                            <span class="text-slate-300 font-mono">Aman</span>
                            <span class="font-bold font-mono text-blue-300" x-text="safePct + '%'">...</span>
                        </div>
                    </div>

                    <!-- 1. Layer Mode Selector -->
                    <div class="space-y-1.5">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-200 block">Mode Peta (HSI / DOM / Bycatch)</span>
                        <div class="grid grid-cols-2 gap-1.5 p-1 bg-slate-950 rounded-lg border border-slate-800">
                            <button type="button" @click="setLayerMode('hsi')" :disabled="loading" :class="activeLayer === 'hsi' ? 'bg-cyan-500/20 text-cyan-200 border-cyan-500/50 font-bold' : 'text-slate-300 hover:text-white'" class="min-h-11 py-1.5 px-2 rounded text-xs font-medium border border-transparent transition text-center disabled:opacity-60">
                                HSI Habitat Tuna
                            </button>
                            <button type="button" @click="setLayerMode('dom')" :disabled="loading" :class="activeLayer === 'dom' ? 'bg-cyan-500/20 text-cyan-200 border-cyan-500/50 font-bold' : 'text-slate-300 hover:text-white'" class="min-h-11 py-1.5 px-2 rounded text-xs font-medium border border-transparent transition text-center disabled:opacity-60">
                                Zonasi DOM (1–5)
                            </button>
                            <button type="button" @click="setLayerMode('bycatch')" :disabled="loading" :class="activeLayer === 'bycatch' ? 'bg-cyan-500/20 text-cyan-200 border-cyan-500/50 font-bold' : 'text-slate-300 hover:text-white'" class="min-h-11 py-1.5 px-2 rounded text-xs font-medium border border-transparent transition text-center disabled:opacity-60">
                                Risiko Bycatch IOTC
                            </button>
                            <button type="button" @click="setLayerMode('bathymetry')" :disabled="loading" :class="activeLayer === 'bathymetry' ? 'bg-cyan-500/20 text-cyan-200 border-cyan-500/50 font-bold' : 'text-slate-300 hover:text-white'" class="min-h-11 py-1.5 px-2 rounded text-xs font-medium border border-transparent transition text-center disabled:opacity-60">
                                Batimetri GEBCO
                            </button>
                        </div>
                    </div>

                    <!-- MODE HSI -->
                    <div x-show="activeLayer === 'hsi'" class="space-y-4">
                        <div class="space-y-1.5">
                            <label for="radar-species-select" class="text-xs font-semibold uppercase tracking-wider text-slate-200 block">Spesies Target</label>
                            <select id="radar-species-select" x-model="selectedSpecies" @change="applyFilters()" :disabled="loading" class="w-full min-h-11 bg-slate-950 border border-slate-700 rounded-md px-3 py-2 text-xs text-slate-100 focus:outline-none focus:border-cyan-400 disabled:opacity-60">
                                @foreach ($speciesList as $k => $label)
                                    <option value="{{ $k }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-xs">
                                <label for="radar-min-hsi" class="font-semibold uppercase tracking-wider text-slate-200">Ambang Batas HSI Minimum</label>
                                <span class="font-mono text-cyan-300 font-bold" x-text="minHsi"></span>
                            </div>
                            <input
                                id="radar-min-hsi"
                                type="range"
                                min="0.0"
                                max="0.9"
                                step="0.05"
                                x-model="minHsi" :disabled="loading"
                                @input="debounceApplyFilters()"
                                class="w-full h-2 bg-slate-800 rounded-lg appearance-none cursor-pointer accent-cyan-400"
                            />
                            <div class="flex justify-between text-[11px] font-mono text-slate-400">
                                <span>0.0 (Semua)</span>
                                <span>0.55 (Potensial)</span>
                                <span>0.70 (Hotspot)</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between p-2.5 bg-slate-950/70 rounded-lg border border-slate-800">
                            <div>
                                <span id="radar-hotspot-label" class="text-xs font-medium text-slate-100 block">Hanya Hotspot Tuna</span>
                                <span class="text-xs text-slate-400">Sel dengan HSI &ge; 0.70</span>
                            </div>
                            <button
                                type="button"
                                role="switch"
                                :aria-checked="hotspotsOnly"
                                aria-labelledby="radar-hotspot-label"
                                @click="hotspotsOnly = !hotspotsOnly; applyFilters()" :disabled="loading"
                                :class="hotspotsOnly ? 'bg-cyan-500' : 'bg-slate-700'"
                                class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out">
                                <span :class="hotspotsOnly ? 'translate-x-5' : 'translate-x-0'" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
                            </button>
                        </div>
                    </div>

                    <!-- MODE DOM & BYCATCH -->
                    <div x-show="activeLayer === 'dom' || activeLayer === 'bycatch'" class="space-y-4">
                        <div class="bg-slate-950/70 p-2.5 rounded-lg border border-slate-800 space-y-2 text-[11px] font-mono">
                            <div class="flex items-center justify-between text-slate-300 uppercase font-semibold">
                                <span>Rekap DOM &amp; Bycatch</span>
                                <span class="text-cyan-300" x-text="filteredCount + ' sel'"></span>
                            </div>
                            <div class="grid grid-cols-3 gap-1 text-center">
                                <div class="px-1.5 py-1 rounded bg-emerald-500/15 border border-emerald-500/35 text-emerald-200">
                                    Hijau: <strong x-text="bycatchCounts.GREEN">0</strong>
                                </div>
                                <div class="px-1.5 py-1 rounded bg-amber-500/15 border border-amber-500/35 text-amber-200">
                                    Kuning: <strong x-text="bycatchCounts.YELLOW">0</strong>
                                </div>
                                <div class="px-1.5 py-1 rounded bg-rose-500/15 border border-rose-500/35 text-rose-200">
                                    Merah: <strong x-text="bycatchCounts.RED">0</strong>
                                </div>
                            </div>
                            <div class="grid grid-cols-5 gap-1 text-center text-[10px] text-slate-200">
                                <div class="py-0.5 rounded bg-slate-900 border border-slate-700" title="Zona 1: Perairan Pesisir (≤12 NM)">Z1:<strong class="text-cyan-300 ml-0.5" x-text="domCounts.Z1">0</strong></div>
                                <div class="py-0.5 rounded bg-slate-900 border border-slate-700" title="Zona 2: Lepas Pantai (12–60 NM)">Z2:<strong class="text-sky-300 ml-0.5" x-text="domCounts.Z2">0</strong></div>
                                <div class="py-0.5 rounded bg-slate-900 border border-slate-700" title="Zona 3: Inti Daerah Makan Ikan">Z3:<strong class="text-emerald-300 ml-0.5" x-text="domCounts.Z3">0</strong></div>
                                <div class="py-0.5 rounded bg-slate-900 border border-slate-700" title="Zona 4: Daerah Asuhan Ikan (≤150m)">Z4:<strong class="text-amber-300 ml-0.5" x-text="domCounts.Z4">0</strong></div>
                                <div class="py-0.5 rounded bg-slate-900 border border-slate-700" title="Zona 5: Rawan Tangkapan Sampingan (Bycatch)">Z5:<strong class="text-rose-300 ml-0.5" x-text="domCounts.Z5">0</strong></div>
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label for="radar-dom-select" class="text-xs font-semibold uppercase tracking-wider text-slate-200 block">Zonasi DOM (Dynamic Ocean Management)</label>
                            <select id="radar-dom-select" x-model="selectedDom" @change="applyFilters()" :disabled="loading" class="w-full min-h-11 bg-slate-950 border border-slate-700 rounded-md px-3 py-2 text-xs text-slate-100 focus:outline-none focus:border-cyan-400 disabled:opacity-60">
                                @foreach ($domZones as $k => $label)
                                    <option value="{{ $k }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-1.5">
                            <span class="text-xs font-semibold uppercase tracking-wider text-slate-200 block">Tingkat Risiko Bycatch</span>
                            <div class="grid grid-cols-4 gap-1 p-1 bg-slate-950 rounded-md border border-slate-800">
                                <button type="button" @click="setBycatch('ALL')" :class="selectedBycatch === 'ALL' ? 'bg-slate-800 text-white font-bold' : 'text-slate-300'" class="min-h-11 py-1 text-xs font-medium rounded transition">Semua</button>
                                <button type="button" @click="setBycatch('GREEN')" :class="selectedBycatch === 'GREEN' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 font-bold' : 'text-slate-300'" class="min-h-11 py-1 text-xs font-medium rounded transition">Hijau</button>
                                <button type="button" @click="setBycatch('YELLOW')" :class="selectedBycatch === 'YELLOW' ? 'bg-amber-500/20 text-amber-300 border border-amber-500/40 font-bold' : 'text-slate-300'" class="min-h-11 py-1 text-xs font-medium rounded transition">Kuning</button>
                                <button type="button" @click="setBycatch('RED')" :class="selectedBycatch === 'RED' ? 'bg-rose-500/20 text-rose-300 border border-rose-500/40 font-bold' : 'text-slate-300'" class="min-h-11 py-1 text-xs font-medium rounded transition">Merah</button>
                            </div>
                        </div>
                    </div>

                    <!-- KONTROL UMUM: Sektor Perairan & Opasitas -->
                    <div class="space-y-3 pt-2 border-t border-slate-800/80">
                        <div class="space-y-1.5">
                            <label for="radar-sector-select" class="text-xs font-semibold uppercase tracking-wider text-slate-200 block">Sektor Perairan WPPNRI 573</label>
                            <select id="radar-sector-select" x-model="selectedSector" @change="applyFilters()" :disabled="loading" class="w-full min-h-11 bg-slate-950 border border-slate-700 rounded-md px-3 py-2 text-xs text-slate-100 focus:outline-none focus:border-cyan-400 disabled:opacity-60">
                                @foreach ($sectors as $k => $label)
                                    <option value="{{ $k }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-1.5 p-2.5 bg-slate-950/70 rounded-lg border border-slate-800">
                            <div class="flex items-center justify-between text-xs">
                                <label for="radar-layer-opacity" class="font-medium text-slate-200">Opasitas Layer Poligon</label>
                                <span class="font-mono text-cyan-300 font-bold" x-text="Math.round(layerOpacity * 100) + '%'"></span>
                            </div>
                            <input
                                id="radar-layer-opacity"
                                type="range"
                                min="0.15"
                                max="1.0"
                                step="0.05"
                                x-model.number="layerOpacity" :disabled="loading"
                                @input="updateLayerStyle()"
                                class="w-full h-2 bg-slate-800 rounded-lg appearance-none cursor-pointer accent-cyan-400"
                            />
                            <div class="flex justify-between text-[11px] font-mono text-slate-400">
                                <span>Transparan</span>
                                <span>Pekat</span>
                            </div>
                        </div>
                    </div>

                    <!-- Selected Cell Detail Inspector Card -->
                        <div x-show="selectedCell && window.innerWidth >= 1024" x-transition class="hidden lg:block p-3 bg-slate-950 rounded-lg border border-cyan-500/40 space-y-2.5" style="display: none;">
                        <div class="flex items-center justify-between border-b border-slate-800 pb-1.5">
                            <div>
                                <span class="text-[11px] font-mono text-cyan-400 uppercase tracking-wider block">Inspektur Sel Grid</span>
                                <span class="text-xs font-bold font-mono text-white" x-text="selectedCell?.cell_id"></span>
                            </div>
                            <button type="button" @click="selectedCell = null" aria-label="Tutup Inspektur Sel" class="w-11 h-11 flex items-center justify-center rounded-md text-slate-300 hover:text-white hover:bg-slate-800 text-base">&times;</button>
                        </div>

                        <div class="grid grid-cols-2 gap-x-2 gap-y-1.5 text-xs font-mono">
                            <div><span class="text-slate-400 block">Kedalaman:</span><span class="text-slate-100" x-text="selectedCell?.depth_m != null ? Number(selectedCell.depth_m).toFixed(1) + ' m' : '-'"></span></div>
                            <div><span class="text-slate-400 block">Suhu (SST):</span><span class="text-slate-100" x-text="selectedCell?.sst_c != null ? Number(selectedCell.sst_c).toFixed(2) + ' °C' : '-'"></span></div>
                            <div><span class="text-slate-400 block">Klorofil-a:</span><span class="text-slate-100" x-text="selectedCell?.chla_mg_m3 != null ? Number(selectedCell.chla_mg_m3).toFixed(2) + ' mg/m³' : '-'"></span></div>
                            <div><span class="text-slate-400 block">Gelombang proxy:</span><span class="text-slate-100" x-text="selectedCell?.wave_height_m != null ? Number(selectedCell.wave_height_m).toFixed(1) + ' m' : '-'"></span></div>
                            <div class="col-span-2 flex items-center justify-between p-1.5 bg-slate-900 rounded border border-slate-800 text-xs">
                                <span class="text-slate-300">Jarak ke <strong class="text-cyan-300" x-text="activeHub === 'prigi' ? 'PPN Prigi' : 'PPS Cilacap'"></strong>:</span>
                                <span class="text-white font-mono font-bold" x-text="getActiveHubDistance(selectedCell)"></span>
                            </div>
                        </div>

                        <div x-show="activeLayer === 'hsi' || activeLayer === 'bathymetry'" class="pt-1.5 border-t border-slate-800/80 space-y-1.5">
                            <div class="flex items-center justify-between">
                                <span class="text-[11px] text-slate-300 font-semibold uppercase">Potensi Habitat (HSI)</span>
                                <span class="text-[11px] font-bold px-1.5 py-0.5 rounded bg-slate-900 border border-slate-700"
                                      :class="selectedCell ? getHsiPotentialInfo(getSpeciesHsiValue(selectedCell)).textClass : 'text-slate-200'"
                                      x-text="selectedCell ? getHsiPotentialInfo(getSpeciesHsiValue(selectedCell)).label : '-'"></span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-200">Cakalang:</span>
                                <span class="font-mono font-bold text-cyan-300" x-text="selectedCell?.hsi_cakalang"></span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-200">Tuna Sirip Kuning:</span>
                                <span class="font-mono font-bold text-amber-300" x-text="selectedCell?.hsi_tuna_sirip_kuning ?? selectedCell?.hsi_madidihang"></span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-200">Tongkol Krai:</span>
                                <span class="font-mono font-bold text-emerald-300" x-text="selectedCell?.hsi_tongkol_krai ?? selectedCell?.hsi_tongkol"></span>
                            </div>
                        </div>

                        <div x-show="activeLayer === 'dom' || activeLayer === 'bycatch'" class="pt-1.5 border-t border-slate-800/80 space-y-2">
                            <div class="space-y-1">
                                <span class="text-[11px] text-slate-300 font-semibold uppercase block">Risiko Tangkapan Sampingan (Bycatch)</span>
                                <div class="flex items-center justify-between text-xs">
                                    <span class="px-2 py-0.5 rounded font-semibold border"
                                          :class="selectedCell ? getBycatchInfo(selectedCell.bycatch_traffic_light).badgeClass : ''"
                                          x-text="selectedCell ? getBycatchInfo(selectedCell.bycatch_traffic_light).label : '-'"></span>
                                </div>
                                <p class="text-xs text-slate-300 leading-snug"
                                   x-text="selectedCell ? getBycatchInfo(selectedCell.bycatch_traffic_light).desc : ''"></p>
                            </div>
                            <div class="pt-1.5 border-t border-slate-800/80 space-y-1">
                                <span class="text-[11px] text-slate-300 font-semibold uppercase block">Potensi Zona (DOM)</span>
                                <span class="inline-block px-2 py-0.5 rounded text-xs font-semibold border"
                                      :class="selectedCell ? getDomZoneInfo(selectedCell.dom_zone).badgeClass : ''"
                                      x-text="selectedCell ? getDomZoneInfo(selectedCell.dom_zone).label : '-'"></span>
                                <p class="text-xs text-slate-300 leading-snug"
                                   x-text="selectedCell ? getDomZoneInfo(selectedCell.dom_zone).potential : ''"></p>
                            </div>
                        </div>

                        <a
                            :href="selectedCell ? `/dashboard/trip-planner?lat=${selectedCell.center_lat}&lon=${selectedCell.center_lon}&hsi=${getSpeciesHsiValue(selectedCell).toFixed(3)}&species=${encodeURIComponent(selectedSpecies)}&date=${encodeURIComponent(latestDate)}&cell_id=${encodeURIComponent(selectedCell.cell_id)}&dom_zone=${encodeURIComponent(selectedCell.dom_zone || '')}&bycatch_traffic_light=${encodeURIComponent(selectedCell.bycatch_traffic_light || '')}` : '#'"
                            class="w-full min-h-11 py-2 px-3 bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold text-xs rounded-lg flex items-center justify-center gap-1.5 transition active:scale-95 shadow">
                            <span>Rencanakan Melaut ke Sel Ini</span>
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>

                </div>
            </aside>

            <!-- Map View Area -->
            <main class="relative h-full min-h-0 min-w-0 w-full flex-1 bg-slate-950 overflow-hidden" x-ref="mapWrapper">

                <!-- mapcn Basemap Switcher (Top-Left) -->
                <x-ui.map-basemap-switcher activeVar="currentBasemap" setFn="setBasemap" :iconOnly="true" class="absolute top-3 left-3 z-[1000]" />

                <!-- mapcn Modern Floating Controls (Top-Right) -->
                <x-ui.map-controls position="top-right" homeportLabel="PPN Prigi" />

                <!-- Loading State Indicator -->
                <div x-show="loading" role="status" aria-live="polite" class="pointer-events-none absolute top-20 left-1/2 -translate-x-1/2 z-[1050] max-w-[min(22rem,calc(100%-1.5rem))]" style="display: none;">
                    <div class="bg-slate-900/95 border border-cyan-500/40 rounded-xl px-3 py-2 shadow-2xl flex items-center gap-2.5">
                        <svg class="animate-spin h-5 w-5 text-cyan-400 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                        <span class="text-xs font-mono text-slate-100">Memuat data spasial...</span>
                    </div>
                </div>

                <!-- Network Error State Overlay (Weak Signal Recovery) -->
                <div x-show="fetchError" x-transition class="absolute top-20 left-1/2 -translate-x-1/2 z-[1060] w-[min(22rem,calc(100%-9rem))]" style="display: none;">
                    <x-ui.alert variant="danger" title="Data radar gagal dimuat">
                        <p x-text="fetchError"></p>
                        <button type="button" @click="retryLoad()" :disabled="loading" class="mt-2 min-h-11 min-w-11 px-3 rounded-lg bg-rose-500/20 hover:bg-rose-500/30 text-rose-100 font-bold text-xs transition disabled:opacity-60">Muat ulang data</button>
                    </x-ui.alert>
                </div>

                <!-- Empty Filter State Toast -->
                <div x-show="dataLoaded && !loading && !fetchError && filteredCount === 0" x-transition class="pointer-events-auto absolute inset-x-3 top-1/2 -translate-y-1/2 z-[1040] mx-auto max-w-[min(24rem,calc(100%-9rem))]" style="display: none;">
                    <x-ui.empty-state title="Belum ada data hotspot untuk filter ini" description="Ubah komoditas atau filter peta, atau tampilkan semua data untuk melihat sel yang tersedia.">
                        <x-slot:action>
                            <button type="button" @click="resetFilters()" :disabled="loading" class="min-h-11 min-w-11 px-3 rounded-lg bg-cyan-500/20 hover:bg-cyan-500/30 text-cyan-100 font-bold text-xs">Tampilkan semua data</button>
                        </x-slot:action>
                    </x-ui.empty-state>
                </div>

                <!-- Leaflet Map Container -->
                <div x-ref="mapContainer" class="w-full h-full"></div>

                <section x-show="selectedCell && mobileInspectorOpen && isMobileViewport" x-transition role="region" aria-label="Detail sel terpilih" class="lg:hidden absolute inset-x-3 bottom-3 z-[1100] max-h-[35dvh] overflow-y-auto rounded-xl border border-cyan-500/50 bg-slate-950/95 p-3 shadow-2xl backdrop-blur-md" style="display: none;">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] uppercase tracking-wide text-cyan-300">Inspektur Sel Grid</p>
                            <h2 class="truncate text-sm font-bold text-white" x-text="selectedCell?.cell_id"></h2>
                        </div>
                        <button type="button" @click="mobileInspectorOpen = false" aria-label="Tutup detail sel" class="min-h-11 min-w-11 flex items-center justify-center rounded-lg text-slate-200 hover:bg-slate-800">&times;</button>
                    </div>
                    <div class="mt-2 grid grid-cols-2 gap-2 text-xs">
                        <div><span class="block text-slate-400">Kedalaman</span><span class="text-slate-100" x-text="selectedCell?.depth_m != null ? Number(selectedCell.depth_m).toFixed(1) + ' m' : '-' "></span></div>
                        <div><span class="block text-slate-400">Gelombang</span><span class="text-slate-100" x-text="selectedCell?.wave_height_m != null ? Number(selectedCell.wave_height_m).toFixed(1) + ' m' : '-' "></span></div>
                        <div><span class="block text-slate-400">HSI aktif</span><span class="font-mono text-cyan-200" x-text="getSpeciesHsiValue(selectedCell || {}).toFixed(3)"></span></div>
                        <div><span class="block text-slate-400">Zona</span><span class="font-semibold text-slate-100" x-text="selectedCell?.dom_zone || 'GEN — Zona Umum'"></span></div>
                    </div>
                </section>

                <!-- Bottom HUD Row: Scale Clearance + Mobile Legend Toggle + Floating Scientific Legend -->
                <div x-show="!mobileInspectorOpen || !isMobileViewport" class="pointer-events-none absolute right-3 bottom-7 sm:bottom-3 z-[1000] flex flex-col-reverse items-end gap-2.5">

                    <!-- Spacer to keep Leaflet Bottom-Left Scale Control unobstructed -->

                    <!-- Mobile Legend Pill Button (< 640px) -->
                    <div class="sm:hidden pointer-events-auto self-end">
                        <button
                            type="button"
                            @click="mobileLegendOpen = !mobileLegendOpen"
                            :aria-expanded="mobileLegendOpen"
                            class="flex min-h-11 min-w-11 items-center gap-1.5 px-3 bg-slate-900/95 border border-slate-700 text-slate-100 rounded-xl shadow-xl backdrop-blur-md text-xs font-semibold">
                            <span class="w-2.5 h-2.5 rounded-full bg-gradient-to-tr from-teal-500 via-amber-400 to-rose-500 shrink-0"></span>
                            <span x-text="mobileLegendOpen ? 'Tutup Legenda' : 'Legenda'">Legenda</span>
                        </button>
                    </div>

                    <!-- Floating Scientific Legend (Bottom-Right) -->
                    <div
                        :class="mobileLegendOpen ? 'block w-[min(15rem,calc(100vw-1.5rem))]' : 'hidden sm:block sm:w-52 xl:w-[232px]'"
                        class="pointer-events-auto max-w-[calc(100vw-1.5rem)] shrink-0 bg-slate-900/95 border border-slate-700 rounded-lg p-2.5 shadow-xl backdrop-blur-md text-xs space-y-1.5">
                        <div class="flex items-center justify-between border-b border-slate-800 pb-1 gap-2">
                            <span class="font-semibold text-white uppercase tracking-wider text-[11px] truncate" x-text="legendTitle"></span>
                            <span class="text-[10px] font-mono text-cyan-400 shrink-0">EPSG:4326</span>
                        </div>

                        <!-- Dynamic Legend Items -->
                        <template x-if="activeLayer === 'hsi'">
                            <div class="space-y-1">
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <span class="text-slate-200">Hotspot tinggi (&ge; 0,70)</span>
                                    <span class="w-3 h-3 rounded shrink-0" style="background:#ef4444"></span>
                                </div>
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <span class="text-slate-200">Potensial (0,55–0,69)</span>
                                    <span class="w-3 h-3 rounded shrink-0" style="background:#eab308"></span>
                                </div>
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <span class="text-slate-200">Sedang (0,40–0,54)</span>
                                    <span class="w-3 h-3 rounded shrink-0" style="background:#06b6d4"></span>
                                </div>
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <span class="text-slate-200">Rendah (0,25–0,39)</span>
                                    <span class="w-3 h-3 rounded shrink-0" style="background:#134e4a"></span>
                                </div>
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <span class="text-slate-300">Non-habitat (&lt; 0,25)</span>
                                    <span class="w-3 h-3 rounded shrink-0" style="background:#0f172a"></span>
                                </div>
                            </div>
                        </template>

                        <template x-if="activeLayer === 'dom'">
                            <div class="space-y-1 text-xs">
                                <div class="flex items-center justify-between gap-2"><span class="text-slate-200">Z1 · Pesisir (&le;12 NM)</span><span class="w-3 h-3 rounded shrink-0" style="background:#22d3ee"></span></div>
                                <div class="flex items-center justify-between gap-2"><span class="text-slate-200">Z2 · Lepas Pantai (12–60 NM)</span><span class="w-3 h-3 rounded shrink-0" style="background:#3b82f6"></span></div>
                                <div class="flex items-center justify-between gap-2"><span class="text-slate-200">Z3 · Inti Daerah Makan</span><span class="w-3 h-3 rounded shrink-0" style="background:#10b981"></span></div>
                                <div class="flex items-center justify-between gap-2"><span class="text-slate-200">Z4 · Daerah Asuhan</span><span class="w-3 h-3 rounded shrink-0" style="background:#14b8a6"></span></div>
                                <div class="flex items-center justify-between gap-2"><span class="text-slate-200">Z5 · Rawan Bycatch</span><span class="w-3 h-3 rounded shrink-0" style="background:#f59e0b"></span></div>
                                <div class="flex items-center justify-between gap-2"><span class="text-slate-200">GEN · Zona Umum</span><span class="w-3 h-3 rounded shrink-0" style="background:#334155"></span></div>
                            </div>
                        </template>

                        <template x-if="activeLayer === 'bycatch'">
                            <div class="space-y-1 text-xs">
                                <div class="flex items-center justify-between"><span class="text-slate-200">Hijau (Aman / Non-Lereng)</span><span class="w-3 h-3 rounded bg-emerald-400"></span></div>
                                <div class="flex items-center justify-between"><span class="text-slate-200">Kuning (Waspada Lereng)</span><span class="w-3 h-3 rounded bg-amber-400"></span></div>
                                <div class="flex items-center justify-between"><span class="text-slate-200">Merah (Risiko Tinggi)</span><span class="w-3 h-3 rounded bg-rose-500"></span></div>
                            </div>
                        </template>

                        <template x-if="activeLayer === 'bathymetry'">
                            <div class="space-y-1 text-xs">
                                <div class="flex items-center justify-between"><span class="text-slate-200">Paparan Dangkal (&le; 150m)</span><span class="w-3 h-3 rounded bg-cyan-300"></span></div>
                                <div class="flex items-center justify-between"><span class="text-slate-200">Lereng Benua (150-1200m)</span><span class="w-3 h-3 rounded bg-sky-600"></span></div>
                                <div class="flex items-center justify-between"><span class="text-slate-200">Palung Dalam (&gt; 1200m)</span><span class="w-3 h-3 rounded bg-blue-950"></span></div>
                            </div>
                        </template>
                    </div>
                </div>

            </main>
        </div>
    </div>
    <!-- Alpine.js DPI Radar Logic loaded via resources/js/modules/dpi-radar.js -->
</x-layouts.dashboard>
