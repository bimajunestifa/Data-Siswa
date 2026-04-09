<x-guest-layout>
    <div class="min-h-[calc(100vh-4rem)] flex items-center justify-center bg-white px-4 py-10">
        <div class="w-full max-w-5xl overflow-hidden rounded-[2rem] border shadow-2xl" style="border-color: #d9e4d2; background: #fff;">
            <div class="grid grid-cols-1 lg:grid-cols-2">
                <div class="hidden lg:flex flex-col justify-between gap-8 p-12 text-white" style="background: #3d5a3e;">
                    <div>
                        <span class="inline-flex items-center rounded-full px-4 py-2 text-xs uppercase tracking-[0.24em]" style="background: rgba(255,255,255,0.12); color: #d4e8c2;">
                            Reset Akses
                        </span>
                        <h1 class="mt-8 text-4xl font-semibold leading-tight tracking-tight" style="color: #f0f5eb;">
                            Atur ulang password
                            <br>
                            akun admin Anda.
                        </h1>
                        <p class="mt-6 max-w-sm text-sm leading-relaxed" style="color: #b8d4a0;">
                            Masukkan email yang terdaftar. Sistem akan mengirim link reset password agar Anda bisa membuat kata sandi baru dengan aman.
                        </p>
                    </div>

                    <div class="grid gap-4">
                        <div class="rounded-3xl p-5" style="border: 0.5px solid rgba(255,255,255,0.15); background: rgba(255,255,255,0.08);">
                            <p class="text-sm uppercase tracking-[0.18em]" style="color: #b8d4a0;">Yang akan Anda dapatkan</p>
                            <ul class="mt-4 space-y-3 text-sm" style="color: #daf0c8;">
                                <li class="flex items-center gap-2">
                                    <span class="inline-block h-1.5 w-1.5 rounded-full" style="background: #7ec97d;"></span>
                                    Link reset password langsung ke email
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="inline-block h-1.5 w-1.5 rounded-full" style="background: #7ec97d;"></span>
                                    Proses aman untuk akun admin
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="inline-block h-1.5 w-1.5 rounded-full" style="background: #7ec97d;"></span>
                                    Akses kembali ke dashboard dengan cepat
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="p-8 sm:p-10 lg:p-12" style="background: #ffffff;">
                    <div class="mb-8">
                        <h2 class="text-3xl font-semibold" style="color: #1a2e1b;">Lupa Password</h2>
                        <p class="mt-3 text-sm leading-relaxed" style="color: #7a8f7b;">
                            Masukkan email akun Anda, lalu kami akan mengirimkan link untuk membuat password baru.
                        </p>
                    </div>

                    <x-auth-session-status
                        class="mb-6 rounded-2xl p-4 text-sm"
                        style="background: #edf5e8; border: 0.5px solid #b2d4a4; color: #3a6535;"
                        :status="session('status')"
                    />

                    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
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

                        <button
                            type="submit"
                            class="w-full rounded-3xl py-3 text-base font-semibold text-white transition"
                            style="background: #3d5a3e;"
                            onmouseover="this.style.background='#2e4530'"
                            onmouseout="this.style.background='#3d5a3e'"
                        >
                            Kirim Link Reset Password
                        </button>
                    </form>

                    <div class="mt-8 border-t pt-6 text-sm" style="border-color: #dde8d5; color: #7a8f7b;">
                        <p>Sudah ingat password?
                            <a href="{{ route('login') }}" class="font-semibold" style="color: #3d5a3e;">
                                Kembali ke login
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
</x-guest-layout>
