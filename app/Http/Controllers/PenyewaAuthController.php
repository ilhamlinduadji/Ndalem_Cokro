<?php

namespace App\Http\Controllers;

use App\Models\Penyewa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PenyewaAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('penyewa')->check()) {
            return redirect()->route('reservasi.index');
        }

        return view('public.auth.login');
    }

    public function redirectGoogle(Request $request)
    {
        $clientId = config('services.google.client_id') ?? env('GOOGLE_CLIENT_ID');

        if (empty($clientId)) {
            if (app()->environment('local')) {
                $email = $request->query('email', 'penyewa.demo@ndalemcokro.test');
                $nama = $request->query('nama', 'Tamu Demo Google');
                $googleId = 'dev-google-' . md5(strtolower($email));

                $penyewa = Penyewa::updateOrCreate(
                    ['email' => strtolower($email)],
                    [
                        'nama' => $nama,
                        'google_id' => $googleId,
                    ]
                );

                Auth::guard('penyewa')->login($penyewa);
                $request->session()->regenerate();

                return redirect()->route('penyewa.login.success');
            }

            return redirect()
                ->route('penyewa.login')
                ->with('error', 'Konfigurasi GOOGLE_CLIENT_ID belum diatur.');
        }

        if (!class_exists(\Laravel\Socialite\Facades\Socialite::class)) {
            return redirect()
                ->route('penyewa.login')
                ->with('error', 'Paket laravel/socialite belum terpasang.');
        }

        return \Laravel\Socialite\Facades\Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        $clientId = config('services.google.client_id') ?? env('GOOGLE_CLIENT_ID');

        if (empty($clientId) && app()->environment('local')) {
            return $this->redirectGoogle($request);
        }

        try {
            $googleUser = \Laravel\Socialite\Facades\Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()
                ->route('penyewa.login')
                ->with('error', 'Gagal memproses login Google. Silakan coba lagi.');
        }

        $email = strtolower((string) $googleUser->getEmail());
        if ($email === '') {
            return redirect()
                ->route('penyewa.login')
                ->with('error', 'Akun Google tidak menyertakan alamat email.');
        }

        $penyewa = Penyewa::where('email', $email)->first();

        if ($penyewa) {
            $penyewa->update([
                'nama' => $googleUser->getName() ?: $penyewa->nama,
                'google_id' => (string) $googleUser->getId(),
            ]);
        } else {
            $penyewa = Penyewa::create([
                'nama' => $googleUser->getName() ?: Str::before($email, '@'),
                'email' => $email,
                'google_id' => (string) $googleUser->getId(),
            ]);
        }

        Auth::guard('penyewa')->login($penyewa);
        $request->session()->regenerate();

        return redirect()->route('penyewa.login.success');
    }

    public function loginSuccess()
    {
        if (!Auth::guard('penyewa')->check()) {
            return redirect()->route('penyewa.login');
        }

        return view('public.auth.success', [
            'penyewa' => Auth::guard('penyewa')->user(),
        ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('penyewa')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('penyewa.login')->with('success', 'Anda telah keluar dari akun penyewa.');
    }
}