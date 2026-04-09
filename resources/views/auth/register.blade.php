<x-guest-layout>
    <div class="min-h-[calc(100vh-4rem)] flex items-center justify-center bg-white px-4 py-10">
        <div class="w-full max-w-2xl overflow-hidden rounded-[2rem] border shadow-xl" style="border-color: #dbd3c4; background: #fff;">
            <div class="grid grid-cols-1 lg:grid-cols-2">
                <div class="hidden lg:flex flex-col justify-between gap-6 p-10" style="background: #f0ece3;">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.24em]" style="color: #7a6f5a;">Bergabung sekarang</p>
                        <h2 class="mt-4 text-3xl font-semibold" style="color: #3a3226;">Buat akun baru</h2>
                        <p class="mt-3 text-sm leading-relaxed" style="color: #7a6f5a;">
                            Daftar untuk mulai mengelola siswa, jurusan, dan mata pelajaran dengan tampilan yang rapi dan nyaman.
                        </p>

                        <div class="mt-6 rounded-3xl p-5" style="background: #fff; border: 0.5px solid #dbd3c4;">
                            <p class="text-sm" style="color: #7a6f5a;">Sudah punya akun?</p>
                            <a
                                href="{{ route('login') }}"
                                class="mt-3 inline-flex items-center rounded-full px-4 py-2 text-sm font-semibold transition"
                                style="background: #3a3226; color: #f5f0e8;"
                                onmouseover="this.style.background='#2b261e'"
                                onmouseout="this.style.background='#3a3226'"
                            >
                                Masuk
                            </a>
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <span class="inline-block h-2.5 w-2.5 rounded-full" style="background: #c4b89a;"></span>
                        <span class="inline-block h-2.5 w-2.5 rounded-full" style="background: #a8956e;"></span>
                        <span class="inline-block h-2.5 w-2.5 rounded-full" style="background: #8a7352;"></span>
                    </div>
                </div>

                <div class="p-8 sm:p-10 lg:p-12" style="background: #ffffff;">
                    <div class="mb-8 text-center lg:text-left">
                        <h1 class="text-3xl font-semibold" style="color: #3a3226;">Daftar Akun</h1>
                        <p class="mt-2 text-sm" style="color: #7a6f5a;">Isi data di bawah untuk membuat akses admin baru.</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}" class="space-y-5">
                        @csrf

                        <div>
                            <label for="name" class="mb-2 block text-sm font-medium" style="color: #6b5c3e;">Nama Lengkap</label>
                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                autocomplete="name"
                                class="block w-full rounded-3xl px-4 py-3 text-sm"
                                style="border: 0.5px solid #d4c8b4; background: #fff; color: #3a3226; outline: none;"
                                onfocus="this.style.borderColor='#8a6f3e'; this.style.boxShadow='0 0 0 3px rgba(138,111,62,0.1)'"
                                onblur="this.style.borderColor='#d4c8b4'; this.style.boxShadow='none'"
                                placeholder="Nama lengkap Anda"
                            />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div>
                            <label for="email" class="mb-2 block text-sm font-medium" style="color: #6b5c3e;">Email</label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="username"
                                class="block w-full rounded-3xl px-4 py-3 text-sm"
                                style="border: 0.5px solid #d4c8b4; background: #fff; color: #3a3226; outline: none;"
                                onfocus="this.style.borderColor='#8a6f3e'; this.style.boxShadow='0 0 0 3px rgba(138,111,62,0.1)'"
                                onblur="this.style.borderColor='#d4c8b4'; this.style.boxShadow='none'"
                                placeholder="email@sekolah.ac.id"
                            />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div>
                            <label for="password" class="mb-2 block text-sm font-medium" style="color: #6b5c3e;">Password</label>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="new-password"
                                class="block w-full rounded-3xl px-4 py-3 text-sm"
                                style="border: 0.5px solid #d4c8b4; background: #fff; color: #3a3226; outline: none;"
                                onfocus="this.style.borderColor='#8a6f3e'; this.style.boxShadow='0 0 0 3px rgba(138,111,62,0.1)'"
                                onblur="this.style.borderColor='#d4c8b4'; this.style.boxShadow='none'"
                                placeholder="Masukkan password"
                            />
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div>
                            <label for="password_confirmation" class="mb-2 block text-sm font-medium" style="color: #6b5c3e;">Konfirmasi Password</label>
                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                class="block w-full rounded-3xl px-4 py-3 text-sm"
                                style="border: 0.5px solid #d4c8b4; background: #fff; color: #3a3226; outline: none;"
                                onfocus="this.style.borderColor='#8a6f3e'; this.style.boxShadow='0 0 0 3px rgba(138,111,62,0.1)'"
                                onblur="this.style.borderColor='#d4c8b4'; this.style.boxShadow='none'"
                                placeholder="Ulangi password"
                            />
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                        </div>

                        <button
                            type="submit"
                            class="mt-6 w-full rounded-3xl py-3 text-base font-semibold text-white transition"
                            style="background: #5c4a2a;"
                            onmouseover="this.style.background='#4a3a1e'"
                            onmouseout="this.style.background='#5c4a2a'"
                        >
                            Daftar
                        </button>
                    </form>

                    <div class="mt-6 rounded-3xl border px-4 py-4 text-sm" style="border-color: #e6ddcf; background: #fcfaf6; color: #7a6f5a;">
                        Setelah klik <span class="font-semibold" style="color: #3a3226;">Daftar</span>, sistem akan mengirim kode OTP ke email Anda untuk verifikasi pendaftaran.
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
