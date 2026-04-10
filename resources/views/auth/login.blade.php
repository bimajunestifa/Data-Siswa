<x-guest-layout>
    <div class="min-h-[calc(100vh-4rem)] flex items-center justify-center bg-white px-4 py-10">
        <div class="w-full max-w-6xl overflow-hidden rounded-[2rem] border shadow-2xl" style="border-color: #dde8d5; background: #fff;">
            <div class="grid grid-cols-1 lg:grid-cols-2">
                <div class="hidden lg:flex flex-col justify-between gap-8 p-12 text-white" style="background: #3d5a3e;">
                    <div>
                        <span class="inline-flex items-center gap-3 rounded-full px-4 py-2 text-xs uppercase tracking-[0.24em]" style="background: rgba(255,255,255,0.12); color: #d4e8c2;">
                            Selamat datang
                        </span>
                        <h1 class="mt-8 text-4xl font-semibold leading-tight tracking-tight" style="color: #f0f5eb;">
                            Kelola data siswa<br>dan jurusan dengan cepat.
                        </h1>
                        <p class="mt-6 max-w-sm text-sm leading-relaxed" style="color: #b8d4a0;">
                            Akses admin dashboard mudah dan modern, dengan tampilan yang bersih dan profesional.
                        </p>
                    </div>

                    <div class="grid gap-4">
                        <div class="rounded-3xl p-5" style="border: 0.5px solid rgba(255,255,255,0.15); background: rgba(255,255,255,0.08);">
                            <p class="text-sm uppercase tracking-[0.18em]" style="color: #b8d4a0;">Fitur utama</p>
                            <ul class="mt-4 space-y-3 text-sm" style="color: #daf0c8;">
                                <li class="flex items-center gap-2">
                                    <span class="inline-block h-1.5 w-1.5 rounded-full" style="background: #7ec97d;"></span>
                                    Data siswa &amp; jurusan
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="inline-block h-1.5 w-1.5 rounded-full" style="background: #7ec97d;"></span>
                                    Dashboard responsif
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="inline-block h-1.5 w-1.5 rounded-full" style="background: #7ec97d;"></span>
                                    Tampilan modern
                                </li>
                            </ul>
                        </div>
                        <div class="rounded-3xl p-5" style="border: 0.5px solid rgba(255,255,255,0.15); background: rgba(255,255,255,0.08);">
                            <p class="text-sm uppercase tracking-[0.18em]" style="color: #b8d4a0;">Keamanan</p>
                            <p class="mt-3 text-sm leading-relaxed" style="color: #daf0c8;">
                                Login aman dengan sesi terenkripsi untuk semua pengguna.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-8 sm:p-10 lg:p-12" style="background: #ffffff;">
                
                <!-- HEADER LOGIN (SUDAH RAPI) -->
                <div class="mb-8">
                    <div class="flex items-center gap-3">
                        <img src="/images/Foto.png" alt="Logo" class="h-10 w-10 object-contain">

                        <h2 class="text-3xl font-semibold" style="color: #1a2e1b;">
                            Masuk ke akun Anda
                        </h2>
                    </div>

                    <p class="mt-3 text-sm" style="color: #7a8f7b;">
                        Gunakan email dan password yang terdaftar untuk melanjutkan.
                    </p>
                </div>

                    <x-auth-session-status
                        class="mb-6 rounded-2xl p-4 text-sm"
                        style="background: #edf5e8; border: 0.5px solid #b2d4a4; color: #3a6535;"
                        :status="session('status')"
                    />

                    <form method="POST" action="{{ route('login') }}" class="space-y-6">
                        @csrf

                        <div>
                            <label for="email" class="mb-2 block text-sm font-medium" style="color: #4a6741;">Email</label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                                class="block w-full rounded-3xl px-4 py-3 text-sm shadow-sm"
                                style="border: 0.5px solid #c2d4b8; background: #fff; color: #1a2e1b; outline: none;"
                                onfocus="this.style.borderColor='#5a8a54'; this.style.boxShadow='0 0 0 3px rgba(90,138,84,0.12)'"
                                onblur="this.style.borderColor='#c2d4b8'; this.style.boxShadow='none'"
                                placeholder="nama@sekolah.ac.id"
                            />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div>
                            <label for="password" class="mb-2 block text-sm font-medium" style="color: #4a6741;">Password</label>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                class="block w-full rounded-3xl px-4 py-3 text-sm shadow-sm"
                                style="border: 0.5px solid #c2d4b8; background: #fff; color: #1a2e1b; outline: none;"
                                onfocus="this.style.borderColor='#5a8a54'; this.style.boxShadow='0 0 0 3px rgba(90,138,84,0.12)'"
                                onblur="this.style.borderColor='#c2d4b8'; this.style.boxShadow='none'"
                                placeholder="Masukkan password"
                            />
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <label for="remember_me" class="inline-flex items-center gap-2 text-sm" style="color: #5a7a5b;">
                                <input
                                    id="remember_me"
                                    type="checkbox"
                                    name="remember"
                                    class="h-4 w-4 rounded"
                                    style="accent-color: #5a8a54;"
                                />
                                Ingat saya
                            </label>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-sm font-medium" style="color: #5a8a54;">
                                    Lupa password?
                                </a>
                            @endif
                        </div>

                        <button
                            type="submit"
                            class="w-full rounded-3xl py-3 text-base font-semibold text-white transition"
                            style="background: #3d5a3e;"
                            onmouseover="this.style.background='#2e4530'"
                            onmouseout="this.style.background='#3d5a3e'"
                        >
                            Masuk
                        </button>
                    </form>

                    <div class="my-6 flex items-center gap-3">
                        <span class="h-px flex-1 bg-[#dde8d5]"></span>
                        <span class="text-xs uppercase tracking-[0.24em]" style="color: #a0b49a;">atau</span>
                        <span class="h-px flex-1 bg-[#dde8d5]"></span>
                    </div>

                    <a
                        href="{{ route('auth.google.redirect') }}"
                        class="flex w-full items-center justify-center gap-3 rounded-3xl border border-[#d7e2cf] bg-white px-4 py-3 text-sm font-semibold text-[#35563a] transition hover:bg-[#f4f8f1]"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#EA4335" d="M12 11.8v3.9h5.5c-.2 1.3-1.6 3.9-5.5 3.9-3.3 0-6-2.8-6-6.2s2.7-6.2 6-6.2c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.8 4.6 14.6 3.7 12 3.7 7.2 3.7 3.3 7.5 3.3 12s3.9 8.3 8.7 8.3c5 0 8.3-3.5 8.3-8.5 0-.6-.1-1.1-.2-1.6H12z"/>
                            <path fill="#4285F4" d="M3.3 7.2l3.2 2.3C7.3 7.8 9.4 6.2 12 6.2c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.8 4.6 14.6 3.7 12 3.7c-3.4 0-6.3 1.9-7.8 4.7z"/>
                            <path fill="#FBBC05" d="M12 20.3c2.5 0 4.7-.8 6.3-2.3l-3-2.4c-.8.6-1.9 1-3.3 1-2.5 0-4.7-1.7-5.4-4l-3.3 2.5c1.5 3 4.6 5.2 8.7 5.2z"/>
                            <path fill="#34A853" d="M3.3 16.3l3.3-2.5c-.2-.6-.4-1.2-.4-1.8s.1-1.2.4-1.8L3.3 7.7c-.6 1.2-1 2.7-1 4.3s.4 3 1 4.3z"/>
                        </svg>
                        Masuk atau daftar dengan Google
                    </a>

                    @if (Route::has('magic-link.send'))
                        <div class="my-6 flex items-center gap-3">
                            <span class="h-px flex-1 bg-[#dde8d5]"></span>
                            <span class="text-xs uppercase tracking-[0.24em]" style="color: #a0b49a;">opsional</span>
                            <span class="h-px flex-1 bg-[#dde8d5]"></span>
                        </div>

                        <div>
                            <button
                                type="button"
                                onclick="toggleMagic()"
                                class="w-full rounded-3xl py-3 text-sm font-medium transition"
                                style="background: #edf5e8; color: #3d5a3e; border: 0.5px solid #b2d4a4;"
                            >
                                Login dengan Magic Link
                            </button>

                            <div id="magic-wrap" class="hidden mt-3 space-y-3">
                                <form method="POST" action="{{ route('magic-link.send') }}">
                                    @csrf
                                    <input
                                        type="email"
                                        name="email"
                                        class="block w-full rounded-3xl px-4 py-3 text-sm shadow-sm"
                                        style="border: 0.5px solid #c2d4b8; background: #fff; color: #1a2e1b; outline: none;"
                                        placeholder="Masukkan email Anda"
                                        required
                                    />
                                    <button
                                        type="submit"
                                        class="mt-2 w-full rounded-3xl py-3 text-sm font-semibold text-white transition"
                                        style="background: #3d5a3e;"
                                    >
                                        Kirim Magic Link
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif

                    <div class="mt-8 border-t pt-6 text-sm" style="border-color: #dde8d5; color: #7a8f7b;">
                        <p>Belum punya akun?
                            <a href="{{ route('register') }}" class="font-semibold" style="color: #3d5a3e;">
                                Daftar sekarang
                            </a>.
                        </p>
                    </div>
                    <div class="mt-4 border-t pt-6 text-sm" style="border-color: #dde8d5; color: #7a8f7b;">
                        <a href="{{ route('welcome') }}" class="font-semibold" style="color: #3d5a3e;">
                            &larr; Kembali ke homepage
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    function toggleMagic() {
        const wrap = document.getElementById('magic-wrap');

        if (wrap) {
            wrap.classList.toggle('hidden');
        }
    }
    </script>
</x-guest-layout>
