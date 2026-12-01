<x-layouts.public title="Login Ruang Kendali — SEACAST">
    <div class="max-w-4xl mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            <!-- Left Editorial & Persona Quick Select -->
            <div class="space-y-6">
                <div>
                    <span class="text-xs font-mono font-bold uppercase tracking-wider text-cyan-600 dark:text-cyan-400">Portal Autentikasi Persona</span>
                    <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight mt-1">
                        Ruang Kendali Operasional Kelautan WPPNRI 573
                    </h1>
                    <p class="text-xs text-slate-600 dark:text-slate-400 mt-2 leading-relaxed">
                        Akses sistem intelijen oseanografi terintegrasi untuk koridor operasi PPN Prigi (Jawa Timur) &amp; PPS Cilacap (Jawa Tengah).
                    </p>
                </div>

                <!-- Demo Personas Notice -->
                @if ($showDemoCredentials)
                <div class="p-4 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-xs text-amber-900 dark:text-amber-200 space-y-1.5">
                    <div class="font-bold flex items-center gap-2">
                        <svg class="w-4 h-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Status Autentikasi Demo / Testing
                    </div>
                    <p class="text-[11px] leading-relaxed text-amber-800 dark:text-amber-300">
                        Akun berikut merupakan role simulasi pengembangan. Kata sandi default untuk seluruh akun demo adalah: <code class="bg-amber-100 dark:bg-amber-950/80 px-1.5 py-0.5 rounded font-mono font-bold">seacast2026</code>
                    </p>
                </div>

                <!-- Persona Quick Selector -->
                <div class="space-y-2">
                    <p class="text-xs font-bold text-slate-700 dark:text-slate-300">Pilih Persona untuk Mengisi Formulir:</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        @foreach($personas as $p)
                            <button
                                type="button"
                                onclick="document.getElementById('email').value = '{{ $p['email'] }}'; document.getElementById('password').value = 'seacast2026';"
                                class="text-left p-3 rounded-xl border border-slate-200 dark:border-[#244456] bg-white dark:bg-[#0D2B3E] hover:border-cyan-500 transition-colors group"
                            >
                                <div class="font-bold text-xs text-slate-900 dark:text-white group-hover:text-cyan-500 transition-colors">{{ $p['role'] }}</div>
                                <div class="text-[11px] text-slate-500 dark:text-slate-400 font-mono mt-0.5 truncate">{{ $p['email'] }}</div>
                            </button>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Right Login Form Card -->
            <div>
                <x-ui.card title="Masuk Akun Pengguna" subtitle="Gunakan email terdaftar dan kata sandi Anda">
                    <form action="{{ route('login.post') }}" method="POST" class="space-y-4" x-data="{ passwordVisible: false, submitting: false }" @submit="submitting = true">
                        @csrf

                        <x-ui.input
                            id="email"
                            name="email"
                            type="email"
                            label="Alamat Email Resmi"
                            value="{{ old('email') }}"
                            placeholder="nama@seacast.id"
                            autocomplete="email"
                            :error="$errors->first('email')"
                            required
                            autofocus
                        />

                        <x-ui.input
                            id="password"
                            name="password"
                            x-bind:type="passwordVisible ? 'text' : 'password'"
                            label="Kata Sandi Keamanan"
                            placeholder="••••••••••••"
                            autocomplete="current-password"
                            :error="$errors->first('password')"
                            required
                        />

                        <button type="button" @click="passwordVisible = !passwordVisible"
                            :aria-label="passwordVisible ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'"
                            class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-lg text-slate-500 hover:text-cyan-600 dark:text-slate-300 dark:hover:text-cyan-300 focus:outline-none focus:ring-2 focus:ring-cyan-500"
                            aria-controls="password">
                            <span x-text="passwordVisible ? 'Sembunyikan sandi' : 'Lihat sandi'"></span>
                        </button>

                        <div class="flex items-center justify-between text-xs">
                            <label for="remember" class="flex items-center gap-2 text-slate-600 dark:text-slate-400 cursor-pointer">
                                <input id="remember" type="checkbox" name="remember" autocomplete="on" class="rounded border-slate-300 dark:border-slate-700 text-cyan-600 focus:ring-cyan-500">
                                <span>Ingat sesi saya</span>
                            </label>
                            <span class="text-slate-400 text-floor">Session CSRF Protected</span>
                        </div>

                        <div class="pt-2">
                            <button type="submit" :disabled="submitting" class="w-full inline-flex items-center justify-center rounded-xl bg-cyan-500 px-4 py-3 min-h-11 text-sm font-bold text-slate-950 hover:bg-cyan-400 disabled:cursor-wait disabled:opacity-60">
                                <span x-show="!submitting">Masuk ke Ruang Kendali</span>
                                <span x-show="submitting" x-cloak>Memproses...</span>
                            </button>
                        </div>
                    </form>
                    <div class="mt-5 space-y-3 text-xs text-slate-600 dark:text-slate-300">
                        <p>Lupa kata sandi atau butuh akses akun? Hubungi Admin Operasional SEACAST / PPN Prigi.</p>
                        <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center font-semibold text-cyan-700 hover:text-cyan-500 dark:text-cyan-300">Kembali ke Beranda</a>
                    </div>
                </x-ui.card>
            </div>
        </div>
    </div>
</x-layouts.public>

