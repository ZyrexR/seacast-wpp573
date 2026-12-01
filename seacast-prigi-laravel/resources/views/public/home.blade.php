<x-layouts.public title="SEACAST — Scientific Ocean Intelligence & Fisheries Decision Support">
    <!-- Hero Section with Centered Cinematic Marine Atmosphere & Fit-to-Screen Proportion -->
    <section class="relative overflow-hidden text-white min-h-[calc(100vh-4.25rem)] flex flex-col justify-between py-5 sm:py-6 lg:py-7 border-b border-[#244456] bg-cover bg-center bg-no-repeat"
             style="background-image: url('{{ asset('images/hero-marine.jpg') }}');">
        <!-- Atmospheric Translucent Marine Overlays: Visible Ocean Waves with Crisp Text Readability -->
        <div class="absolute inset-0 bg-gradient-to-b from-[#061524]/80 via-[#071B2B]/50 to-[#061524]/90 pointer-events-none"></div>
        <div class="absolute inset-0 ocean-grid-bg opacity-40 pointer-events-none"></div>
        <div class="absolute top-1/3 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[680px] h-[320px] bg-cyan-500/20 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Spacer for vertical balance -->
        <div></div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center my-auto">
            <!-- Live Telemetry Pill -->
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#071B2B]/80 border border-cyan-400/35 backdrop-blur-md text-[11px] font-mono text-cyan-200 mb-4 shadow-lg shadow-cyan-950/50">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
                </span>
                <span>LIVE WPPNRI 573 &bull; {{ \App\Support\SeacastFormat::integer($totalCells) }} Grid PostGIS &bull; BMKG + Ensemble ML</span>
            </div>

            <!-- Main Cinematic Headline with Drop Shadow -->
            <h1 class="text-2xl sm:text-4xl lg:text-[2.75rem] font-black tracking-tight leading-tight text-white mb-3 sm:mb-4 drop-shadow-[0_4px_16px_rgba(0,0,0,0.85)]">
                Kecerdasan Oseanografi & Prediksi Presisi <br class="hidden sm:inline">
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-300 via-teal-200 to-cyan-400 drop-shadow-md">Pelagis Samudera Hindia (WPP 573)</span>
            </h1>

            <!-- Descriptive Subtitle with Multi-Port Coverage -->
            <p class="text-xs sm:text-sm lg:text-[15px] text-slate-200 font-medium leading-relaxed max-w-2xl mx-auto mb-5 sm:mb-6 drop-shadow-[0_2px_8px_rgba(0,0,0,0.9)]">
                Platform intelijen maritim terpadu untuk efisiensi bahan bakar nelayan, keselamatan pelayaran, dan kepatuhan zonasi Permen KP No. 59/2020 di <strong class="text-cyan-300 font-bold">PPN Prigi</strong> dan <strong class="text-cyan-300 font-bold">PPS Cilacap</strong>.
            </p>

            <!-- Dual CTA Action Buttons -->
            <div class="flex flex-wrap items-center justify-center gap-3.5 mb-5 sm:mb-6">
                <x-ui.button href="{{ route('dashboard') }}" variant="primary" size="md" class="shadow-xl shadow-cyan-500/35 px-6 font-bold hover:-translate-y-0.5 transition-all">
                    Masuk Ruang Kendali
                </x-ui.button>
                <x-ui.button href="{{ route('dashboard.trip-planner') }}" variant="outline" size="md" class="!border-cyan-400/50 !bg-[#071B2B]/85 !text-white hover:!bg-[#12364A] hover:!text-white px-6 font-semibold backdrop-blur-md hover:-translate-y-0.5 transition-all">
                    Rencanakan Melaut
                </x-ui.button>
            </div>
        </div>

        <!-- Integrated Multi-Port Metrics Strip (Bottom Fold - Always In-View) -->
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full pt-3 sm:pt-4 border-t border-cyan-500/20">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
                <div class="group p-3 sm:p-3.5 rounded-2xl glass-ocean border border-cyan-500/25 hover:border-cyan-400/60 shadow-xl text-center transition-all duration-200 hover:-translate-y-0.5">
                    <span class="block text-xl sm:text-2xl font-black font-mono text-cyan-400">{{ \App\Support\SeacastFormat::integer($totalCells) }}</span>
                    <span class="text-xs font-semibold text-slate-100">Sel Kanonik 0,05°</span>
                    <p class="text-[11px] text-slate-300 mt-0.5">Wilayah Samudera Hindia</p>
                </div>
                <div class="group p-3 sm:p-3.5 rounded-2xl glass-ocean border border-emerald-500/25 hover:border-emerald-400/60 shadow-xl text-center transition-all duration-200 hover:-translate-y-0.5">
                    <span class="block text-xl sm:text-2xl font-black font-mono text-emerald-400">{{ \App\Support\SeacastFormat::integer($hotspotsCount) }} Sel</span>
                    <span class="text-xs font-semibold text-slate-100">Hotspot Tangkap Hari Ini</span>
                    <p class="text-[11px] text-slate-300 mt-0.5">Kesesuaian HSI ≥ 0,70</p>
                </div>
                <div class="group p-3 sm:p-3.5 rounded-2xl glass-ocean border border-cyan-500/25 hover:border-cyan-400/60 shadow-xl text-center transition-all duration-200 hover:-translate-y-0.5">
                    <span class="block text-xl sm:text-2xl font-black font-mono text-cyan-300">{{ $hotspotsCount > 0 ? 'Tersedia' : 'Menunggu data' }}</span>
                    <span class="text-xs font-semibold text-slate-100">Status Data Hotspot Hari Ini</span>
                    <p class="text-[11px] text-slate-300 mt-0.5">Snapshot terakhir: {{ \App\Support\SeacastFormat::date($latestDate) }} WIB</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Operational Telemetry Snapshot Strip -->
    <section class="bg-white dark:bg-[#0D2B3E] border-b border-slate-200 dark:border-[#244456] py-6 transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <x-ui.stat-card
                    title="Ketersediaan Data Hotspot"
                    value="{{ $hotspotsCount > 0 ? 'Tersedia' : 'Belum tersedia' }}"
                    subtitle="{{ $hotspotsCount > 0 ? 'Data prediksi harian siap digunakan.' : 'Belum ada snapshot prediksi harian.' }}"
                    delta="{{ $hotspotsCount > 0 ? 'Aktif' : 'Kosong' }}"
                    deltaType="{{ $hotspotsCount > 0 ? 'positive' : 'neutral' }}"
                    accent="rose"
                />

                <x-ui.stat-card
                    title="Kondisi Gelombang"
                    value="{{ \App\Support\SeacastFormat::decimal($avgWave, 2) }} m"
                    subtitle="Prakiraan Rata-Rata WPP 573"
                    delta="Waspada"
                    deltaType="neutral"
                    accent="amber"
                />

                <x-ui.stat-card
                    title="Skor HSI Tongkol Krai"
                    value="{{ \App\Support\SeacastFormat::decimal($tongkolHsi, 3) }}"
                    subtitle="Komoditas Pendaratan Utama WPP 573"
                    delta="{{ (float) $tongkolHsi >= 0.7 ? 'Tinggi' : ((float) $tongkolHsi >= 0.4 ? 'Sedang' : 'Rendah') }}"
                    deltaType="{{ (float) $tongkolHsi >= 0.7 ? 'positive' : ((float) $tongkolHsi >= 0.4 ? 'info' : 'warning') }}"
                    accent="cyan"
                />

                <x-ui.stat-card
                    title="Perlindungan Bycatch"
                    value="{{ \App\Support\SeacastFormat::decimal($bycatchSafePct, 1) }}%"
                    subtitle="Standar Mitigasi IOTC"
                    delta="Zona Aman"
                    deltaType="positive"
                    accent="emerald"
                />
            </div>
        </div>
    </section>

    <!-- Species Habitat Dossiers Section -->
    <section class="py-16 bg-[#F6F9FB] dark:bg-[#071B2B] transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-mono font-bold uppercase tracking-wider text-cyan-600 dark:text-cyan-400">Target Komoditas Pelagis Utama</span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tracking-tight mt-1">
                    Evaluasi SDM Ensemble & Habitat Pelagis WPP 573
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-2">
                    Pemodelan kesesuaian habitat spasial berbasis ensemble (MaxEnt, Random Forest, GLM) untuk ketiga komoditas TCT di WPP 573 — disajikan sebagai indeks proxy kesesuaian habitat (<em>PROXY_HSI</em>), bukan konfirmasi lokasi ikan aktual.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Tongkol Lisong / Krai -->
                <x-ui.card hoverable="true">
                    <div class="flex items-center justify-between mb-3">
                        <x-ui.badge variant="emerald" dot="true">Auxis thazard / Euthynnus</x-ui.badge>
                        <span class="text-xs font-mono font-bold text-emerald-500">Proxy AUC {{ \App\Support\SeacastFormat::decimal(0.892, 3) }}*</span>
                    </div>
                    <h3 class="text-lg font-black text-slate-900 dark:text-white mb-1">Tongkol Krai</h3>
                    <p class="text-xs text-slate-600 dark:text-slate-400 mb-4 leading-relaxed">
                        Spesies pelagis neritik dan epipelagis dengan volume pendaratan terbesar di selatan Jawa. Respon sangat kuat terhadap pengkayaan klorofil-a akibat upwelling musiman.
                    </p>
                    <div class="space-y-2 pt-3 border-t border-slate-100 dark:border-[#244456] text-xs min-h-20">
                        <div class="flex justify-between gap-3 text-slate-500"><span>Skor HSI Hari Ini</span><span class="font-mono font-bold text-emerald-500">{{ \App\Support\SeacastFormat::decimal($tongkolHsi, 3) }}</span></div>
                        <div class="flex justify-between gap-3 text-slate-500"><span>Ringkasan</span><span class="font-semibold text-slate-800 dark:text-slate-200 text-right">Pendaratan utama WPP 573</span></div>
                    </div>
                </x-ui.card>

                <!-- Cakalang -->
                <x-ui.card hoverable="true">
                    <div class="flex items-center justify-between mb-3">
                        <x-ui.badge variant="cyan" dot="true">Katsuwonus pelamis</x-ui.badge>
                        <span class="text-xs font-mono font-bold text-slate-500">Proxy AUC {{ \App\Support\SeacastFormat::decimal(0.795, 3) }}*</span>
                    </div>
                    <h3 class="text-lg font-black text-slate-900 dark:text-white mb-1">Cakalang (Skipjack)</h3>
                    <p class="text-xs text-slate-600 dark:text-slate-400 mb-4 leading-relaxed">
                        Spesies pelagis perenang cepat permukaan. Sensitivitas dominan terhadap SST dan kelimpahan Klorofil-a pada koridor paparan selatan Jawa.
                    </p>
                    <div class="space-y-2 pt-3 border-t border-slate-100 dark:border-[#244456] text-xs min-h-20">
                        <div class="flex justify-between gap-3 text-slate-500"><span>Skor HSI Hari Ini</span><span class="font-mono font-bold text-cyan-500">{{ \App\Support\SeacastFormat::decimal($cakalangHsi, 3) }}</span></div>
                        <div class="flex justify-between gap-3 text-slate-500"><span>Ringkasan</span><span class="font-semibold text-slate-800 dark:text-slate-200 text-right">Bobot model 0,320 / 0,355 / 0,325</span></div>
                    </div>
                </x-ui.card>

                <!-- Tuna Sirip Kuning -->
                <x-ui.card hoverable="true">
                    <div class="flex items-center justify-between mb-3">
                        <x-ui.badge variant="amber" dot="true">Thunnus albacares</x-ui.badge>
                        <span class="text-xs font-mono font-bold text-slate-500">Proxy AUC {{ \App\Support\SeacastFormat::decimal(0.784, 3) }}*</span>
                    </div>
                    <h3 class="text-lg font-black text-slate-900 dark:text-white mb-1">Tuna Sirip Kuning (Yellowfin)</h3>
                    <p class="text-xs text-slate-600 dark:text-slate-400 mb-4 leading-relaxed">
                        Tuna epipelagis dan mesopelagis bernilai tinggi. Asosiasi kuat dengan thermal fronts dan koridor lereng benua paparan selatan Jawa.
                    </p>
                    <div class="space-y-2 pt-3 border-t border-slate-100 dark:border-[#244456] text-xs min-h-20">
                        <div class="flex justify-between gap-3 text-slate-500"><span>Skor HSI Hari Ini</span><span class="font-mono font-bold text-amber-500">{{ \App\Support\SeacastFormat::decimal($madidihangHsi, 3) }}</span></div>
                        <div class="flex justify-between gap-3 text-slate-500"><span>Ringkasan</span><span class="font-semibold text-slate-800 dark:text-slate-200 text-right">Bobot model 0,295 / 0,365 / 0,340</span></div>
                    </div>
                </x-ui.card>
            </div>
            <p class="text-[11px] text-center text-slate-500 dark:text-slate-400 mt-5">
                * Catatan ilmiah: Bobot ensemble Cakalang &amp; Tuna Sirip Kuning bersifat provisional pada titik proxy (belum melalui validasi silang blok spasial dengan koordinat tangkapan operasional).
            </p>
        </div>
    </section>

    <!-- Dynamic Ocean Management (DOM) Visualizer Overview -->
    <section class="py-16 bg-white dark:bg-[#091F30] border-t border-slate-200 dark:border-[#244456] transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-5 space-y-4">
                    <x-ui.badge variant="indigo">Dynamic Ocean Management</x-ui.badge>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tracking-tight">
                        Tata Kelola Laut Dinamis & Mitigasi Bycatch IOTC
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                        Z1–Z5 adalah lima zona inti dengan fungsi pengelolaan berbeda; GEN menandai perairan umum di luar klasifikasi zona inti. Nilai indeks 0,0–1,0 menunjukkan tingkat kesesuaian relatif, bukan kepastian keberadaan ikan.
                    </p>
                    <div class="p-4 rounded-xl bg-slate-50 dark:bg-[#071B2B] border border-slate-200 dark:border-[#244456] text-xs font-mono space-y-1.5 text-slate-700 dark:text-slate-300">
                        <div class="font-bold text-cyan-600 dark:text-cyan-400">Aturan Penegakan Hierarki:</div>
                        <div>Z1 Pesisir · Z2 Lepas Pantai · Z3 Inti Makan · Z4 Asuhan · Z5 Mitigasi Bycatch</div>
                        <div>GEN: zona umum tanpa kategori inti; indeks 0,0 = rendah dan 1,0 = tinggi.</div>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <x-ui.scientific-legend type="dom" title="Matriks 5 Zona Dynamic Ocean Management" />
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
