<?php

namespace App\Http\Controllers;

use App\Models\BebanBimbinganTahunan;
use App\Models\BidangKeahlian;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class AdminController extends Controller
{
    private function ensureAdmin(): void
    {
        abort_unless(Auth::user()?->role === 'admin', 403, 'Hanya Admin (Staf Prodi) yang berhak mengakses halaman ini.');
    }

    public function index(Request $request)
    {
        $this->ensureAdmin();
        $activeMasterView = $request->query('view');
        if (!in_array($activeMasterView, ['dosen', 'mahasiswa', 'koordinator'], true)) {
            $activeMasterView = null;
        }

        $users = User::with(['dosen.keahlian', 'mahasiswa.dosenWali.user'])
            ->orderByRaw("FIELD(role, 'dosen', 'koordinator_skripsi', 'mahasiswa', 'admin')")
            ->orderByDesc('id')
            ->when($activeMasterView === 'dosen', fn ($q) => $q->where('role', 'dosen'))
            ->when($activeMasterView === 'mahasiswa', fn ($q) => $q->where('role', 'mahasiswa'))
            ->when($activeMasterView === 'koordinator', fn ($q) => $q->where('role', 'koordinator_skripsi'))
            ->get();

        $bebanMap = DB::table('v_beban_bimbingan_dosen')
            ->pluck('total_bimbingan_aktif', 'dosen_id');

        $dosenWaliList = Dosen::with('user')->where('is_dosen_wali', true)->orderBy('nama_dosen')->get();

        $stats = [
            'dosen' => Dosen::count(),
            'mahasiswa' => Mahasiswa::count(),
            'koordinator_kaprodi' => User::where('role', 'koordinator_skripsi')->count()
                + Dosen::where('is_kaprodi', true)->count(),
        ];

        return view('admin.master', compact('users', 'bebanMap', 'dosenWaliList', 'stats', 'activeMasterView'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'role_type' => ['required', Rule::in(['dosen', 'mahasiswa', 'koordinator', 'kaprodi'])],
            'dosen_roles' => ['nullable', 'array', 'max:2'],
            'dosen_roles.*' => ['nullable', 'in:kaprodi,dosen_pembimbing,dosen_wali'],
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
            'dokumen_mahasiswa' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
        ]);

        $dbRole = match ($data['role_type']) {
            'mahasiswa' => 'mahasiswa',
            'koordinator' => 'koordinator_skripsi',
            default => 'dosen',
        };

        DB::transaction(function () use ($data, $dbRole, $request) {
            $dokumenPath = null;
            if ($request->hasFile('dokumen_mahasiswa')) {
                $dokumenPath = $request->file('dokumen_mahasiswa')->store('documents/mahasiswa', 'public');
            }

            $user = User::create([
                'nomor_induk' => trim($data['nomor_induk']),
                'nama_lengkap' => trim($data['nama_lengkap']),
                'email' => trim($data['email']),
                'no_whatsapp' => trim((string) ($data['no_whatsapp'] ?? '')),
                'password' => !empty($data['password']) ? $data['password'] : trim($data['nomor_induk']),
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
                    'dokumen_mahasiswa' => $dokumenPath,
                    'status_aktif_skripsi' => 'belum_mengajukan',
                    'last_activity_at' => now(),
                ]);
            } elseif (in_array($data['role_type'], ['dosen', 'kaprodi'], true)) {
                $roles = array_filter($data['dosen_roles'] ?? []);
                $dosen = Dosen::create([
                    'user_id' => $user->id,
                    'nip' => trim($data['nomor_induk']),
                    'nama_dosen' => trim($data['nama_lengkap']),
                    'is_kaprodi' => in_array('kaprodi', $roles, true) || $data['role_type'] === 'kaprodi',
                    'is_dosen_wali' => in_array('dosen_wali', $roles, true),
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
            'dosen_roles' => ['nullable', 'array', 'max:2'],
            'dosen_roles.*' => ['nullable', 'in:kaprodi,dosen_pembimbing,dosen_wali'],
            'nomor_induk' => ['required', 'string', 'max:30', Rule::unique('users', 'nomor_induk')->ignore($user->id)],
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'no_whatsapp' => ['nullable', 'string', 'max:25'],
            'password' => ['nullable', 'string', 'min:6'],
            'keahlian' => ['nullable', 'string', 'max:500'],
            'kuota_maksimal' => ['nullable', 'integer', 'min:1', 'max:40'],
            'angkatan' => ['nullable', 'integer', 'min:2018', 'max:2030'],
            'prodi' => ['nullable', 'string', 'max:120'],
            'dosen_wali_id' => ['nullable', 'exists:dosen,id'],
            'dokumen_mahasiswa' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
        ]);

        DB::transaction(function () use ($user, $data, $request) {
            $dokumenPath = $user->mahasiswa?->dokumen_mahasiswa;
            if ($request->hasFile('dokumen_mahasiswa')) {
                $oldDocument = $dokumenPath;
                $dokumenPath = $request->file('dokumen_mahasiswa')->store('documents/mahasiswa', 'public');
                if ($oldDocument) {
                    Storage::disk('public')->delete($oldDocument);
                }
            }

            $userData = [
                'nomor_induk' => trim($data['nomor_induk']),
                'nama_lengkap' => trim($data['nama_lengkap']),
                'email' => trim($data['email']),
                'no_whatsapp' => trim((string) ($data['no_whatsapp'] ?? '')),
            ];
            if (!empty($data['password'])) {
                $userData['password'] = $data['password'];
            }
            $user->update($userData);

            if ($user->mahasiswa && $data['role_type'] === 'mahasiswa') {
                $user->mahasiswa->update([
                    'nim' => trim($data['nomor_induk']),
                    'nama_mahasiswa' => trim($data['nama_lengkap']),
                    'angkatan' => (int) ($data['angkatan'] ?? $user->mahasiswa->angkatan),
                    'prodi' => trim((string) ($data['prodi'] ?? $user->mahasiswa->prodi)),
                    'dosen_wali_id' => $data['dosen_wali_id'] ?? $user->mahasiswa->dosen_wali_id,
                    'dokumen_mahasiswa' => $dokumenPath,
                ]);
            } elseif ($user->dosen && in_array($data['role_type'], ['dosen', 'kaprodi'], true)) {
                $quota = (int) ($data['kuota_maksimal'] ?? $user->dosen->kuota_bimbingan_default);
                $roles = array_filter($data['dosen_roles'] ?? []);
                $user->dosen->update([
                    'nip' => trim($data['nomor_induk']),
                    'nama_dosen' => trim($data['nama_lengkap']),
                    'is_kaprodi' => in_array('kaprodi', $roles, true) || $data['role_type'] === 'kaprodi',
                    'is_dosen_wali' => in_array('dosen_wali', $roles, true),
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

    public function downloadTemplate(string $type)
    {
        $this->ensureAdmin();

        if ($type === 'mahasiswa') {
            $headers = ['nim', 'nama_lengkap', 'email', 'no_whatsapp', 'password', 'angkatan', 'prodi', 'dosen_wali_nip'];
            $example = ['2205101', 'Nama Mahasiswa', 'mahasiswa@upi.edu', '081200000000', '2205101', '2025', 'Pendidikan Ilmu Komputer', '198807152015042001'];
            $filename = 'template_mahasiswa.csv';
        } elseif ($type === 'dosen') {
            $headers = ['nip', 'nama_lengkap', 'email', 'no_whatsapp', 'password', 'kuota_maksimal', 'keahlian', 'is_dosen_wali'];
            $example = ['199104222019031004', 'Dr. Nama Dosen, M.Kom.', 'dosen@upi.edu', '081200000000', '199104222019031004', '14', 'Computer Vision, NLP', '1'];
            $filename = 'template_dosen_pembimbing.csv';
        } else {
            abort(404);
        }

        $stream = fopen('php://temp', 'r+');
        fputcsv($stream, $headers);
        fputcsv($stream, $example);
        rewind($stream);
        $csv = stream_get_contents($stream);
        fclose($stream);

        return response("\xEF\xBB\xBF" . $csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function importExcel(Request $request, string $type): RedirectResponse
    {
        $this->ensureAdmin();

        if (!in_array($type, ['mahasiswa', 'dosen'], true)) {
            abort(404);
        }

        $request->validate([
            'excel_file' => ['required', 'file', 'extensions:xlsx,xls,csv', 'max:10240'],
        ]);

        $collections = Excel::toCollection(null, $request->file('excel_file'));
        $rows = $collections->first()?->slice(1) ?? collect();
        $headerRows = $collections->first()?->take(1)->first();
        $headers = collect($headerRows)->map(function ($header) {
            return strtolower(trim((string) preg_replace('/[^a-zA-Z0-9]+/', '_', (string) $header), '_'));
        })->values()->all();

        $created = 0;
        $skipped = 0;

        foreach ($rows as $row) {
            $values = array_pad(is_array($row) ? array_values($row) : $row->toArray(), count($headers), null);
            $data = array_combine($headers, array_slice($values, 0, count($headers)));
            if (!is_array($data)) {
                continue;
            }

            $code = trim((string) ($type === 'mahasiswa'
                ? ($data['nim'] ?? '')
                : ($data['nip'] ?? '')));
            $name = trim((string) ($data['nama_lengkap'] ?? ''));
            $email = trim((string) ($data['email'] ?? ''));

            if ($code === '' || $name === '' || $email === '') {
                $skipped++;
                continue;
            }

            if (User::where('nomor_induk', $code)->orWhere('email', $email)->exists()) {
                $skipped++;
                continue;
            }

            DB::transaction(function () use ($type, $data, $code, $name, $email) {
                $password = trim((string) ($data['password'] ?? ''));
                if ($password === '') {
                    $password = $code;
                }
                $user = User::create([
                    'nomor_induk' => $code,
                    'nama_lengkap' => $name,
                    'email' => $email,
                    'no_whatsapp' => trim((string) ($data['no_whatsapp'] ?? '')),
                    'password' => $password,
                    'role' => $type === 'mahasiswa' ? 'mahasiswa' : 'dosen',
                    'is_active' => true,
                ]);

                if ($type === 'mahasiswa') {
                    $wali = null;
                    $waliNip = trim((string) ($data['dosen_wali_nip'] ?? ''));
                    if ($waliNip !== '') {
                        $wali = Dosen::where('nip', $waliNip)->first();
                    }
                    Mahasiswa::create([
                        'user_id' => $user->id,
                        'nim' => $code,
                        'nama_mahasiswa' => $name,
                        'angkatan' => (int) ($data['angkatan'] ?? date('Y')),
                        'prodi' => trim((string) ($data['prodi'] ?? 'Pendidikan Ilmu Komputer')),
                        'dosen_wali_id' => $wali?->id,
                        'status_aktif_skripsi' => 'belum_mengajukan',
                        'last_activity_at' => now(),
                    ]);
                } else {
                    $dosen = Dosen::create([
                        'user_id' => $user->id,
                        'nip' => $code,
                        'nama_dosen' => $name,
                        'is_kaprodi' => false,
                        'is_dosen_wali' => (bool) (int) ($data['is_dosen_wali'] ?? 0),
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

            $created++;
        }

        $label = $type === 'mahasiswa' ? 'mahasiswa' : 'dosen pembimbing';
        $redirect = redirect()->route('admin.master', $type === 'mahasiswa'
            ? ['view' => 'mahasiswa']
            : ['view' => 'dosen']);

        return $redirect->with(
            'success',
            "{$created} data {$label} berhasil diimpor, {$skipped} baris dilewati."
        );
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
