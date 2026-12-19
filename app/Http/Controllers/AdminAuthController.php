<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    // ── Login ────────────────────────────────────────────────────────────────

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => ['required', 'string', 'min:5', 'max:20', 'regex:/^\S+$/'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.min'      => 'Username minimal 5 karakter.',
            'username.max'      => 'Username maksimal 20 karakter.',
            'username.regex'    => 'Username tidak boleh mengandung spasi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (! Auth::guard('admin')->attempt([
            'username' => $request->input('username'),
            'password' => $request->input('password'),
        ], $request->boolean('remember'))) {
            return back()
                ->withErrors(['username' => 'Username atau kata sandi tidak sesuai. Periksa kembali dan coba lagi.'])
                ->onlyInput('username');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    // ── Logout ───────────────────────────────────────────────────────────────

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    // ── Lupa / Reset Password ────────────────────────────────────────────────

    public function showForgotPassword(): View|RedirectResponse
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.forgot-password');
    }

    /**
     * Verifikasi keberadaan akun (username + email) sebelum menampilkan form reset.
     */
    public function verifyAccount(Request $request): View|RedirectResponse
    {
        $request->validate([
            'username' => ['required', 'string', 'min:5', 'max:20', 'regex:/^\S+$/'],
            'email'    => ['required', 'email', 'max:100'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.min'      => 'Username minimal 5 karakter.',
            'username.max'      => 'Username maksimal 20 karakter.',
            'username.regex'    => 'Username tidak boleh mengandung spasi.',
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
        ]);

        $admin = Admin::query()
            ->where('username', $request->input('username'))
            ->where('email', $request->input('email'))
            ->first();

        if ($admin === null) {
            return back()
                ->withErrors(['username' => 'Username dan email tidak cocok dengan akun yang terdaftar.'])
                ->onlyInput('username', 'email');
        }

        // Simpan id_admin terverifikasi di session agar tidak bisa di-bypass via URL
        $request->session()->put('reset_admin_id', $admin->id_admin);

        return view('admin.auth.reset-password', [
            'username' => $admin->username,
        ]);
    }

    /**
     * Simpan password baru setelah verifikasi akun berhasil.
     */
    public function resetPassword(Request $request): RedirectResponse
    {
        $adminId = $request->session()->get('reset_admin_id');

        if ($adminId === null) {
            return redirect()->route('admin.password.request')
                ->withErrors(['username' => 'Sesi verifikasi tidak ditemukan. Silakan ulangi dari awal.']);
        }

        $request->validate([
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/',
            ],
        ], [
            'password.required'  => 'Kata sandi baru wajib diisi.',
            'password.min'       => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.regex'     => 'Kata sandi harus mengandung huruf besar, huruf kecil, angka, dan simbol.',
        ]);

        $admin = Admin::query()->find($adminId);

        if ($admin === null) {
            return redirect()->route('admin.password.request')
                ->withErrors(['username' => 'Akun tidak ditemukan. Silakan ulangi dari awal.']);
        }

        $admin->password = Hash::make($request->input('password'));
        $admin->save();

        $request->session()->forget('reset_admin_id');

        return redirect()->route('admin.login')
            ->with('success', 'Kata sandi berhasil diperbarui. Silakan masuk dengan kata sandi baru.');
    }
}
