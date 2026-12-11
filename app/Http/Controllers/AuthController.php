<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        $demoAccounts = [
            'admin' => User::where('role', 'admin')->where('is_active', true)->first(),
            'mahasiswa' => User::where('role', 'mahasiswa')->where('is_active', true)->first(),
            'dosen' => User::where('role', 'dosen')->where('is_active', true)
                ->whereHas('dosen', fn ($q) => $q->where('is_kaprodi', false))->first(),
            'koordinator' => User::where('role', 'koordinator_skripsi')->where('is_active', true)->first(),
            'kaprodi' => User::where('role', 'dosen')->where('is_active', true)
                ->whereHas('dosen', fn ($q) => $q->where('is_kaprodi', true))->first(),
        ];

        return view('auth.login', compact('demoAccounts'));
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'nomor_induk' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'nomor_induk.required' => 'NIM atau NIP wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (!Auth::attempt([
            'nomor_induk' => trim($credentials['nomor_induk']),
            'password' => $credentials['password'],
            'is_active' => 1,
        ])) {
            return redirect()
                ->route('login')
                ->withInput($request->only('nomor_induk'))
                ->with('login_error', 'NIM/NIP atau Password SSO UPI tidak valid atau akun nonaktif.');
        }

        $request->session()->regenerate();
        return $this->redirectToPortal(Auth::user());
    }

    public function quickLogin(Request $request, string $portal): RedirectResponse
    {
        $user = match ($portal) {
            'admin' => User::where('role', 'admin')->where('is_active', true)->first(),
            'koordinator' => User::where('role', 'koordinator_skripsi')->where('is_active', true)->first(),
            'kaprodi' => User::where('role', 'dosen')->where('is_active', true)
                ->whereHas('dosen', fn ($q) => $q->where('is_kaprodi', true))->first(),
            'dosen' => User::where('role', 'dosen')->where('is_active', true)
                ->whereHas('dosen', fn ($q) => $q->where('is_kaprodi', false))->first(),
            default => User::where('role', 'mahasiswa')->where('is_active', true)->first(),
        };

        if (!$user) {
            return redirect()->route('login')->with('login_error', 'Akun portal tidak ditemukan di database.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectToPortal($user);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari sistem.');
    }

    private function redirectToPortal(User $user): RedirectResponse
    {
        return match ($user->portalRole()) {
            'admin' => redirect()->route('admin.master'),
            'koordinator' => redirect()->route('koordinator.penetapan'),
            'kaprodi' => redirect()->route('kaprodi.overview'),
            'dosen' => redirect()->route('dosen.dashboard'),
            default => redirect()->route('mahasiswa.pengajuan'),
        };
    }
}
