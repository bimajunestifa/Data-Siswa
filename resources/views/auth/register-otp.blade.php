<x-guest-layout>
    <div class="min-h-[calc(100vh-4rem)] flex items-center justify-center bg-white px-4 py-10">
        <div class="w-full max-w-xl overflow-hidden rounded-[2rem] border shadow-xl" style="border-color: #cfe0c7; background: #fff;">
            <div class="grid grid-cols-1">
                <div class="p-8 sm:p-10 lg:p-12" style="background: #ffffff;">
                    <div class="mb-8 text-center">
                        <span class="inline-flex rounded-full px-4 py-2 text-xs font-semibold uppercase tracking-[0.22em]" style="background: #edf5e8; color: #47623d;">
                            Verifikasi OTP
                        </span>
                        <h1 class="mt-4 text-3xl font-semibold" style="color: #24422a;">Cek email Anda</h1>
                        <p class="mt-3 text-sm leading-relaxed" style="color: #6d7f70;">
                            Kami sudah mengirim kode OTP 6 digit ke
                            <span class="font-semibold" style="color: #24422a;">{{ $pendingRegistration['email'] }}</span>.
                        </p>
                    </div>

                    @if (session('otp_status'))
                        <div class="mb-5 rounded-2xl border px-4 py-3 text-sm" style="border-color: #c7d7ba; background: #f2f7ed; color: #47623d;">
                            {{ session('otp_status') }}
                        </div>
                    @endif

                    <div class="mb-6 rounded-3xl border px-5 py-4" style="border-color: #dce8d6; background: #f9fcf7;">
                        <p class="text-sm font-medium" style="color: #47623d;">Waktu OTP tersisa</p>
                        <p id="otp-countdown" class="mt-2 text-3xl font-bold tracking-[0.18em]" style="color: #24422a;">00:00</p>
                        <p class="mt-2 text-xs" style="color: #7a8f7b;">Setelah waktu habis, silakan kirim ulang OTP.</p>
                    </div>

                    <form method="POST" action="{{ route('register.verify-otp') }}" class="space-y-5">
                        @csrf

                        <div>
                            <label for="otp" class="mb-2 block text-sm font-medium" style="color: #47623d;">Kode OTP</label>
                            <input
                                id="otp"
                                type="text"
                                name="otp"
                                value="{{ old('otp') }}"
                                inputmode="numeric"
                                maxlength="6"
                                required
                                autofocus
                                class="block w-full rounded-3xl px-4 py-3 text-center text-lg tracking-[0.45em]"
                                style="border: 0.5px solid #bcd0b1; background: #fff; color: #24422a; outline: none;"
                                placeholder="000000"
                            />
                            <x-input-error :messages="$errors->get('otp')" class="mt-2" />
                        </div>

                        <button
                            type="submit"
                            class="w-full rounded-3xl py-3 text-base font-semibold text-white transition"
                            style="background: #3d5a3e;"
                            onmouseover="this.style.background='#2e4530'"
                            onmouseout="this.style.background='#3d5a3e'"
                        >
                            Verifikasi dan Buat Akun
                        </button>
                    </form>

                    <form method="POST" action="{{ route('register.resend-otp') }}" class="mt-4">
                        @csrf
                        <button
                            type="submit"
                            class="w-full rounded-3xl py-3 text-sm font-semibold transition"
                            style="border: 0.5px solid #cbdabf; color: #47623d; background: #fff;"
                        >
                            Kirim Ulang OTP
                        </button>
                    </form>

                    <div class="mt-6 text-center text-sm" style="color: #7a8f7b;">
                        Salah email?
                        <a href="{{ route('register') }}" class="font-semibold" style="color: #3d5a3e;">Kembali ke formulir daftar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    (function () {
        const countdownElement = document.getElementById('otp-countdown');
        const expiresAt = {{ (int) $expiresAt }} * 1000;

        function renderCountdown() {
            const distance = expiresAt - Date.now();

            if (distance <= 0) {
                countdownElement.textContent = '00:00';
                return;
            }

            const totalSeconds = Math.floor(distance / 1000);
            const minutes = String(Math.floor(totalSeconds / 60)).padStart(2, '0');
            const seconds = String(totalSeconds % 60).padStart(2, '0');

            countdownElement.textContent = `${minutes}:${seconds}`;
            window.requestAnimationFrame(() => {
                window.setTimeout(renderCountdown, 250);
            });
        }

        renderCountdown();
    })();
    </script>
</x-guest-layout>


