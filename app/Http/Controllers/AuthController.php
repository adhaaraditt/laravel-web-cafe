<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Support\Audit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function customerLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = Str::lower($credentials['email']) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            Audit::log('auth.login.throttled', ['email' => $credentials['email']]);

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Terlalu banyak percobaan. Coba lagi dalam ' . RateLimiter::availableIn($throttleKey) . ' detik.']);
        }

        RateLimiter::hit($throttleKey, 60);

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! $user->is_aktif || ! Hash::check($credentials['password'], $user->password)) {
            Audit::log('auth.login.failed', ['email' => $credentials['email']]);

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau kata sandi tidak valid.']);
        }

        Auth::login($user, $user->role === 'pelanggan');
        $request->session()->regenerate();

        RateLimiter::clear($throttleKey);

        Audit::log('auth.login.success', ['email' => $user->email, 'role' => $user->role]);

        $user->update(['login_terakhir' => now()]);

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'kasir') {
            return redirect()->route('kasir.menu');
        }

        return redirect()->route('frontend.reservation');
    }

    public function customerRegister(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $user = User::create([
            'nama' => $data['name'],
            'email' => $data['email'],
            'no_hp' => !empty($data['phone']) ? '+62' . ltrim($data['phone']) : null,
            'password' => Hash::make($data['password']),
            'role' => 'pelanggan',
            'is_aktif' => true,
            'login_terakhir' => now(),
        ]);

        Auth::login($user, true);
        $request->session()->regenerate();

        $sent = true;

        try {
            $user->sendEmailVerificationNotification();
        } catch (\Throwable $e) {
            $sent = false;
            Log::warning('Email verifikasi gagal dikirim untuk user ' . $user->id . ': ' . $e->getMessage());
        }

        if ($sent && config('security.require_verified_email')) {
            return redirect()->route('verification.notice')
                ->with('success', 'Akun berhasil dibuat. Silakan verifikasi email Anda.');
        }

        return redirect()->route('frontend.reservation');
    }

    public function profileEdit()
    {
        return view('frontend.profile');
    }

    public function profileUpdate(Request $request)
    {
        $user = auth()->user();

        if ($request->input('type') === 'username') {
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
            ], [
                'name.required' => 'Nama tidak boleh kosong.',
                'name.max' => 'Nama maksimal 255 karakter.',
            ]);

            $user->update(['nama' => $request->input('name')]);

            return back()->with('success', 'Nama berhasil diperbarui.');
        }

        if ($request->input('type') === 'password') {
            $request->validate([
                'current_password' => ['required', 'string'],
                'new_password' => ['required', 'string', 'min:8', 'confirmed'],
            ], [
                'current_password.required' => 'Kata sandi saat ini wajib diisi.',
                'new_password.required' => 'Kata sandi baru wajib diisi.',
                'new_password.min' => 'Kata sandi baru minimal 8 karakter.',
                'new_password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            ]);

            if (! Hash::check($request->input('current_password'), $user->password)) {
                return back()->withErrors(['current_password' => 'Kata sandi saat ini salah.']);
            }

            $user->update(['password' => Hash::make($request->input('new_password'))]);
            $request->session()->regenerate();

            return back()->with('success', 'Kata sandi berhasil diubah.');
        }

        return back();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('frontend.home');
    }

    public function redirectToGoogle()
    {
        $state = Str::random(40);

        session(['google_oauth_state' => $state]);

        $query = http_build_query([
            'client_id' => config('services.google.client_id'),
            'redirect_uri' => config('services.google.redirect'),
            'response_type' => 'code',
            'scope' => 'openid profile email',
            'state' => $state,
            'access_type' => 'offline',
            'prompt' => 'select_account',
        ]);

        return redirect('https://accounts.google.com/o/oauth2/v2/auth?'.$query);
    }

    public function handleGoogleCallback(Request $request)
    {
        if ($request->has('error')) {
            return redirect()->route('login')
                ->withErrors(['google' => 'Login Google dibatalkan atau gagal.']);
        }

        if (! $request->filled('code') || $request->input('state') !== session()->pull('google_oauth_state')) {
            return redirect()->route('login')
                ->withErrors(['google' => 'Sesi login Google tidak valid. Silakan coba lagi.']);
        }

        $tokenResponse = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'redirect_uri' => config('services.google.redirect'),
            'grant_type' => 'authorization_code',
            'code' => $request->input('code'),
        ]);

        if (! $tokenResponse->successful() || ! $tokenResponse->json('access_token')) {
            return redirect()->route('login')
                ->withErrors(['google' => 'Gagal mengambil token Google. Silakan coba lagi.']);
        }

        $googleUserResponse = Http::withToken($tokenResponse->json('access_token'))
            ->get('https://www.googleapis.com/oauth2/v3/userinfo');

        if (! $googleUserResponse->successful() || ! $googleUserResponse->json('email')) {
            return redirect()->route('login')
                ->withErrors(['google' => 'Gagal mengambil profil Google. Silakan coba lagi.']);
        }

        $googleUser = $googleUserResponse->json();

        if (! ($googleUser['email_verified'] ?? false)) {
            return redirect()->route('login')
                ->withErrors(['google' => 'Email Google belum terverifikasi.']);
        }

        $user = User::where('google_id', $googleUser['sub'])->first();

        if (! $user) {
            $existing = User::where('email', $googleUser['email'])->first();

            if ($existing) {
                Audit::log('auth.google.rejected', ['email' => $googleUser['email'], 'reason' => 'email_taken']);

                return redirect()->route('login')
                    ->withErrors(['google' => 'Email ini sudah terdaftar. Masuk dengan kata sandi.']);
            }

            $user = User::create([
                'nama' => $googleUser['name'] ?? Str::before($googleUser['email'], '@'),
                'email' => $googleUser['email'],
                'google_id' => $googleUser['sub'],
                'avatar' => $googleUser['picture'] ?? null,
                'email_verified_at' => now(),
                'password' => Hash::make(Str::random(32)),
                'role' => 'pelanggan',
                'is_aktif' => true,
                'login_terakhir' => now(),
            ]);
        }

        if (! $user->is_aktif) {
            Audit::log('auth.google.rejected', ['email' => $user->email, 'reason' => 'inactive']);

            return redirect()->route('login')
                ->withErrors(['google' => 'Akun dinonaktifkan. Hubungi admin.']);
        }

        $user->update([
            'google_id' => $googleUser['sub'],
            'avatar' => $googleUser['picture'] ?? $user->avatar,
            'login_terakhir' => now(),
        ]);

        Auth::login($user, $user->role === 'pelanggan');
        $request->session()->regenerate();

        Audit::log('auth.google.success', ['email' => $user->email, 'role' => $user->role]);

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'kasir') {
            return redirect()->route('kasir.menu');
        }

        return redirect()->route('frontend.reservation');
    }
}


