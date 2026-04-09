<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\RegisterOtpMail;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    private const OTP_SESSION_KEY = 'registration.pending';
    private const OTP_EXPIRES_MINUTES = 10;

    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    public function showOtpForm(Request $request): RedirectResponse|View
    {
        $pendingRegistration = $request->session()->get(self::OTP_SESSION_KEY);

        if (! $pendingRegistration) {
            return redirect()->route('register');
        }

        return view('auth.register-otp', [
            'pendingRegistration' => $pendingRegistration,
            'expiresAt' => Arr::get($pendingRegistration, 'expires_at'),
        ]);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $otp = $this->generateOtp();

        $request->session()->put(self::OTP_SESSION_KEY, [
            'name' => $request->string('name')->value(),
            'email' => $request->string('email')->lower()->value(),
            'password' => Hash::make($request->string('password')->value()),
            'otp' => Hash::make($otp),
            'expires_at' => now()->addMinutes(self::OTP_EXPIRES_MINUTES)->timestamp,
        ]);

        Mail::to($request->email)->send(
            new RegisterOtpMail($request->name, $otp, self::OTP_EXPIRES_MINUTES)
        );

        return redirect()
            ->route('register.otp')
            ->with('otp_status', 'Kode OTP sudah dikirim ke email Anda. Masukkan kode untuk menyelesaikan pendaftaran.');
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $pendingRegistration = $request->session()->get(self::OTP_SESSION_KEY);

        if (! $pendingRegistration) {
            return redirect()->route('register')->withErrors([
                'otp' => 'Data pendaftaran tidak ditemukan. Silakan isi formulir lagi.',
            ]);
        }

        if (now()->timestamp > Arr::get($pendingRegistration, 'expires_at', 0)) {
            $request->session()->forget(self::OTP_SESSION_KEY);

            return redirect()->route('register')->withErrors([
                'otp' => 'Kode OTP sudah kedaluwarsa. Silakan daftar ulang atau kirim ulang OTP.',
            ]);
        }

        if (! Hash::check($request->string('otp')->value(), $pendingRegistration['otp'])) {
            return back()->withErrors([
                'otp' => 'Kode OTP tidak valid.',
            ]);
        }

        $existingUser = User::where('email', $pendingRegistration['email'])->first();

        if ($existingUser) {
            $request->session()->forget(self::OTP_SESSION_KEY);

            return redirect()->route('login')->withErrors([
                'email' => 'Email tersebut sudah terdaftar. Silakan login.',
            ]);
        }

        $user = User::create([
            'name' => $pendingRegistration['name'],
            'email' => $pendingRegistration['email'],
            'password' => $pendingRegistration['password'],
        ]);

        event(new Registered($user));

        $request->session()->forget(self::OTP_SESSION_KEY);

        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            $request->session()->regenerate();
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function resendOtp(Request $request): RedirectResponse
    {
        $pendingRegistration = $request->session()->get(self::OTP_SESSION_KEY);

        if (! $pendingRegistration) {
            return redirect()->route('register')->withErrors([
                'otp' => 'Tidak ada pendaftaran yang menunggu OTP. Silakan isi formulir terlebih dahulu.',
            ]);
        }

        $otp = $this->generateOtp();

        $pendingRegistration['otp'] = Hash::make($otp);
        $pendingRegistration['expires_at'] = now()->addMinutes(self::OTP_EXPIRES_MINUTES)->timestamp;

        $request->session()->put(self::OTP_SESSION_KEY, $pendingRegistration);

        Mail::to($pendingRegistration['email'])->send(
            new RegisterOtpMail($pendingRegistration['name'], $otp, self::OTP_EXPIRES_MINUTES)
        );

        return redirect()
            ->route('register.otp')
            ->with('otp_status', 'Kode OTP baru sudah dikirim ke email Anda.');
    }

    private function generateOtp(): string
    {
        return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }
}
