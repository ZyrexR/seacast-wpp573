<footer class="border-t border-slate-200 dark:border-[#244456] bg-slate-50 dark:bg-[#061524] py-12 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
            <div class="md:col-span-2 space-y-3">
                <x-ui.brand-logo size="sm" :withText="true" :withLink="true" />
                <p class="text-xs text-slate-600 dark:text-slate-400 max-w-md leading-relaxed">
                    Platform Intelijen Oseanografi dan Prediksi Kesesuaian Daerah Penangkapan Ikan TCT (Tongkol Krai, Cakalang, Tuna Sirip Kuning) berbasiskan 8.129 sel kanonikal WPPNRI 573.
                </p>
                <div class="flex items-center gap-2 text-floor text-slate-500 font-mono">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>PostGIS 17 Kanonik &bull; 8.129 Poligon EPSG:4326</span>
                </div>
            </div>

            <div>
                <h5 class="text-xs font-bold text-slate-900 dark:text-slate-100 uppercase tracking-wider mb-3">Portal Informasi</h5>
                <ul class="space-y-2 text-xs text-slate-600 dark:text-slate-400">
                    <li><a href="{{ route('home') }}" class="hover:text-cyan-500 transition-colors">Beranda Utama</a></li>
                    <li><a href="{{ route('science') }}" class="hover:text-cyan-500 transition-colors">Sains & Model</a></li>
                    <li><a href="{{ route('ocean-data') }}" class="hover:text-cyan-500 transition-colors">Data Oseanografi</a></li>
                    <li><a href="{{ route('documentation') }}" class="hover:text-cyan-500 transition-colors">Dokumentasi</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-cyan-500 transition-colors">Tentang SEACAST</a></li>
                </ul>
            </div>

            <div>
                <h5 class="text-xs font-bold text-slate-900 dark:text-slate-100 uppercase tracking-wider mb-3">Akses Operasional</h5>
                <ul class="space-y-2 text-xs text-slate-600 dark:text-slate-400">
                    <li><a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 hover:text-cyan-500 transition-colors"><span aria-hidden="true">🔒</span> Ruang Kendali Operasional <span class="text-floor">Login</span></a></li>
                    <li><a href="{{ route('dashboard.trip-planner') }}" class="inline-flex items-center gap-1.5 hover:text-cyan-500 transition-colors"><span aria-hidden="true">🔒</span> Trip Planner &amp; SPB <span class="text-floor">Login</span></a></li>
                    <li><a href="{{ route('dashboard.dpi-radar') }}" class="inline-flex items-center gap-1.5 hover:text-cyan-500 transition-colors"><span aria-hidden="true">🔒</span> DPI Radar Spasial <span class="text-floor">Login</span></a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-cyan-500 transition-colors">Login Ruang Kendali</a></li>
                </ul>
            </div>
        </div>

        <div class="pt-6 border-t border-slate-200 dark:border-[#244456]/60 flex flex-col sm:flex-row items-center justify-between gap-4 text-floor text-slate-500 dark:text-slate-400">
            <div>
                &copy; {{ date('Y') }} SEACAST — Scientific Ocean Intelligence & Fisheries Decision Support. Seluruh hak cipta dilindungi.
            </div>
        </div>
    </div>
</footer>

