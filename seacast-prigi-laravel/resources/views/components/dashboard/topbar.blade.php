<header class="h-16 bg-[#071928]/85 backdrop-blur-xl border-b border-[#1F4054] px-3 sm:px-6 flex items-center justify-between gap-2 sticky top-0 z-30">
    <div class="flex items-center gap-2 sm:gap-3 min-w-0">
        <!-- Mobile Sidebar Toggle -->
        <button 
            type="button"
            @click="$dispatch('toggle-sidebar')" 
            aria-label="Buka Menu Navigasi"
            class="lg:hidden w-11 h-11 flex items-center justify-center rounded-xl text-slate-200 hover:text-white hover:bg-[#12364A] transition-colors shrink-0"
        >
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <!-- Current Page Title -->
        <div class="flex items-center gap-2 text-xs sm:text-sm font-bold text-slate-100 min-w-0">
            <span class="relative flex h-2.5 w-2.5 shrink-0">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-cyan-400 opacity-60"></span>
                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-cyan-400"></span>
            </span>
            <span class="tracking-tight truncate">{{ $title ?? 'Ruang Kendali Operasional' }}</span>
        </div>
    </div>

    <!-- Right Controls -->
    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
        <!-- Sunlight High-Contrast Toggle for Outdoor Mobile Readability -->
        <button
            type="button"
            x-data="{ sunlight: document.documentElement.getAttribute('data-contrast') === 'sunlight' }"
            @click="sunlight = !sunlight; if (sunlight) { document.documentElement.setAttribute('data-contrast', 'sunlight'); localStorage.setItem('seacast_contrast', 'sunlight'); } else { document.documentElement.removeAttribute('data-contrast'); localStorage.removeItem('seacast_contrast'); }"
            :aria-pressed="sunlight"
            aria-label="Mode Kontras Tinggi Siang"
            title="Mode Kontras Tinggi untuk Luar Ruangan"
            :class="sunlight ? 'bg-amber-400/20 border-amber-400/60 text-amber-200' : 'bg-[#0D2B3E]/90 border-[#244456] text-slate-300 hover:text-white'"
            class="inline-flex min-h-11 min-w-11 items-center justify-center gap-1.5 px-2.5 rounded-xl border text-xs font-semibold transition-colors"
        >
            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            <span class="hidden md:inline" x-text="sunlight ? 'Kontras Tinggi' : 'Mode Siang'"></span>
        </button>

        <!-- Dual Hub Scope Badge -->
        <div class="hidden xl:flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#0D2B3E]/90 border border-cyan-500/25 text-xs text-slate-200 shadow-inner">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
            <span class="font-mono text-cyan-300 font-semibold">PPN Prigi &bull; PPS Cilacap</span>
        </div>

        <!-- User Persona / Session -->
        @auth
            <div class="flex items-center gap-2 pl-2 border-l border-[#1F4054]">
                <div class="text-right hidden md:block">
                    <p class="text-xs font-bold text-slate-100 leading-tight">{{ auth()->user()->name }}</p>
                    <p class="text-[11px] text-cyan-400 font-mono uppercase tracking-wider">{{ auth()->user()->role ?? 'Operator' }}</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" aria-label="Keluar Akun" title="Keluar Akun" class="w-11 h-11 flex items-center justify-center rounded-xl text-slate-300 hover:text-rose-400 hover:bg-[#12364A] transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        @else
            <a href="{{ route('login') }}" class="px-3 py-2 min-h-11 min-w-11 flex items-center justify-center rounded-xl bg-[#12364A] hover:bg-[#1a4a63] border border-[#244456] text-xs font-semibold text-[#13B8C8] transition-colors">
                Masuk Akun
            </a>
        @endauth
    </div>
</header>

