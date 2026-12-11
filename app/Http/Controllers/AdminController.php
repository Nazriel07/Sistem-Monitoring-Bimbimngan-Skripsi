<?php

namespace App\Http\Controllers;

use App\Models\BebanBimbinganTahunan;
use App\Models\BidangKeahlian;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\SkripsiBimbingan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    private function ensureAdmin(): void
    {
        abort_unless(Auth::user()?->role === 'admin', 403, 'Hanya Admin (Staf Prodi) yang berhak mengakses halaman ini.');
    }

    public function index()
    {
        $this->ensureAdmin();

        $users = User::with(['dosen.keahlian', 'mahasiswa.dosenWali.user'])
            ->orderByRaw("FIELD(role, 'dosen', 'koordinator_skripsi', 'mahasiswa', 'admin')")
            ->orderByDesc('id')
            ->get();

        $bebanMap = DB::table('v_beban_bimbingan_dosen')
            ->pluck('total_bimbingan_aktif', 'dosen_id');

        $dosenWaliList = Dosen::with('user')->where('is_dosen_wali', true)->orderBy('nama_dosen')->get();

        $skReadyList = SkripsiBimbingan::with(['mahasiswa', 'pembimbing1.user', 'pembimbing2.user'])
            ->where('status_skripsi', 'aktif')
            ->orderByDesc('id')
            ->get();

        $stats = [
            'dosen' => Dosen::count(),
            'mahasiswa' => Mahasiswa::count(),
            'koordinator_kaprodi' => User::where('role', 'koordinator_skripsi')->count()
                + Dosen::where('is_kaprodi', true)->count(),
            'sk_pending' => SkripsiBimbingan::whereNull('nomor_sk')->orWhereNull('file_sk')->count(),
        ];

        return view('admin.master', compact('users', 'bebanMap', 'dosenWaliList', 'skReadyList', 'stats'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'role_type' => ['required', Rule::in(['dosen', 'mahasiswa', 'koordinator', 'kaprodi'])],
            'nomor_induk' => ['required', 'string', 'max:30', Rule::unique('users', 'nomor_induk')],
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')],
            'no_whatsapp' => ['nullable', 'string', 'max:25'],
            'password' => ['nullable', 'string', 'min:6'],
            'keahlian' => ['nullable', 'string', 'max:500'],
            'kuota_maksimal' => ['nullable', 'integer', 'min:1', 'max:40'],
            'angkatan' => ['nullable', 'integer', 'min:2018', 'max:2030'],
            'prodi' => ['nullable', 'string', 'max:120'],
            'dosen_wali_id' => ['nullable', 'exists:dosen,id'],
        ]);

        $dbRole = match ($data['role_type']) {
            'mahasiswa' => 'mahasiswa',
            'koordinator' => 'koordinator_skripsi',
            default => 'dosen',
        };

        DB::transaction(function () use ($data, $dbRole) {
            $user = User::create([
                'nomor_induk' => trim($data['nomor_induk']),
                'nama_lengkap' => trim($data['nama_lengkap']),
                'email' => trim($data['email']),
                'no_whatsapp' => trim((string) ($data['no_whatsapp'] ?? '')),
                'password' => !empty($data['password']) ? $data['password'] : 'password',
                'role' => $dbRole,
                'is_active' => true,
            ]);

            if ($data['role_type'] === 'mahasiswa') {
                Mahasiswa::create([
                    'user_id' => $user->id,
                    'nim' => trim($data['nomor_induk']),
                    'nama_mahasiswa' => trim($data['nama_lengkap']),
                    'angkatan' => (int) ($data['angkatan'] ?? date('Y')),
                    'prodi' => trim((string) ($data['prodi'] ?? 'Pendidikan Ilmu Komputer')),
                    'dosen_wali_id' => $data['dosen_wali_id'] ?? null,
                    'status_aktif_skripsi' => 'belum_mengajukan',
                    'last_activity_at' => now(),
                ]);
            } elseif (in_array($data['role_type'], ['dosen', 'kaprodi'], true)) {
                $dosen = Dosen::create([
                    'user_id' => $user->id,
                    'nip' => trim($data['nomor_induk']),
                    'nama_dosen' => trim($data['nama_lengkap']),
                    'is_kaprodi' => $data['role_type'] === 'kaprodi',
                    'is_dosen_wali' => true,
                    'kuota_bimbingan_default' => (int) ($data['kuota_maksimal'] ?? 14),
                ]);

                BebanBimbinganTahunan::create([
                    'dosen_id' => $dosen->id,
                    'tahun_akademik' => '2026/2027',
                    'kuota_maksimal' => (int) ($data['kuota_maksimal'] ?? 14),
                    'sisa_angkatan_lama' => 0,
                ]);

                $this->syncDosenKeahlian($dosen, (string) ($data['keahlian'] ?? ''));
            }
        });

        return redirect()->route('admin.master')->with('success', "Data {$data['nama_lengkap']} berhasil disimpan ke database.");
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $this->ensureAdmin();

        $user = User::with(['dosen', 'mahasiswa'])->findOrFail($id);

        $data = $request->validate([
            'role_type' => ['required', Rule::in(['dosen', 'mahasiswa', 'koordinator', 'kaprodi', 'admin'])],
            'nomor_induk' => ['required', 'string', 'max:30', Rule::unique('users', 'nomor_induk')->ignore($user->id)],
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'no_whatsapp' => ['nullable', 'string', 'max:25'],
            'keahlian' => ['nullable', 'string', 'max:500'],
            'kuota_maksimal' => ['nullable', 'integer', 'min:1', 'max:40'],
            'angkatan' => ['nullable', 'integer', 'min:2018', 'max:2030'],
            'prodi' => ['nullable', 'string', 'max:120'],
            'dosen_wali_id' => ['nullable', 'exists:dosen,id'],
        ]);

        DB::transaction(function () use ($user, $data) {
            $user->update([
                'nomor_induk' => trim($data['nomor_induk']),
                'nama_lengkap' => trim($data['nama_lengkap']),
                'email' => trim($data['email']),
                'no_whatsapp' => trim((string) ($data['no_whatsapp'] ?? '')),
            ]);

            if ($user->mahasiswa && $data['role_type'] === 'mahasiswa') {
                $user->mahasiswa->update([
                    'nim' => trim($data['nomor_induk']),
                    'nama_mahasiswa' => trim($data['nama_lengkap']),
                    'angkatan' => (int) ($data['angkatan'] ?? $user->mahasiswa->angkatan),
                    'prodi' => trim((string) ($data['prodi'] ?? $user->mahasiswa->prodi)),
                    'dosen_wali_id' => $data['dosen_wali_id'] ?? $user->mahasiswa->dosen_wali_id,
                ]);
            } elseif ($user->dosen && in_array($data['role_type'], ['dosen', 'kaprodi'], true)) {
                $quota = (int) ($data['kuota_maksimal'] ?? $user->dosen->kuota_bimbingan_default);
                $user->dosen->update([
                    'nip' => trim($data['nomor_induk']),
                    'nama_dosen' => trim($data['nama_lengkap']),
                    'is_kaprodi' => $data['role_type'] === 'kaprodi',
                    'kuota_bimbingan_default' => $quota,
                ]);
                BebanBimbinganTahunan::updateOrCreate(
                    ['dosen_id' => $user->dosen->id, 'tahun_akademik' => '2026/2027'],
                    ['kuota_maksimal' => $quota]
                );
                $this->syncDosenKeahlian($user->dosen, (string) ($data['keahlian'] ?? ''));
            }
        });

        return redirect()->route('admin.master')->with('success', "Data {$data['nama_lengkap']} berhasil diperbarui.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->ensureAdmin();

        $user = User::findOrFail($id);
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Akun Admin yang sedang login tidak dapat dihapus.');
        }

        $name = $user->nama_lengkap;
        $user->delete();

        return redirect()->route('admin.master')->with('success', "Akun {$name} berhasil dihapus dari database.");
    }

    public function issueSk(Request $request, int $skripsiId): RedirectResponse
    {
        $this->ensureAdmin();

        $skripsi = SkripsiBimbingan::with('mahasiswa')->findOrFail($skripsiId);
        $nomorSk = trim((string) $request->input('nomor_sk', '')) ?: sprintf('SK/FPMIPA/%s/%03d', date('Y'), $skripsi->id);

        $skripsi->update([
            'nomor_sk' => $nomorSk,
            'tanggal_sk' => now()->toDateString(),
            'file_sk' => 'sk_pembimbing_' . $skripsi->mahasiswa->nim . '.pdf',
            'ditetapkan_oleh' => Auth::id(),
        ]);

        return redirect()->route('admin.master')->with('success', "SK {$nomorSk} resmi diterbitkan untuk {$skripsi->mahasiswa->nama_mahasiswa}.");
    }

    private function syncDosenKeahlian(Dosen $dosen, string $keahlianCsv): void
    {
        $tags = array_filter(array_map('trim', explode(',', $keahlianCsv)));
        $ids = [];
        foreach ($tags as $tag) {
            $bidang = BidangKeahlian::firstOrCreate(
                ['nama_keahlian' => $tag],
                ['deskripsi' => 'Bidang keahlian ' . $tag]
            );
            $ids[] = $bidang->id;
        }
        $dosen->keahlian()->sync(array_unique($ids));
    }
}
