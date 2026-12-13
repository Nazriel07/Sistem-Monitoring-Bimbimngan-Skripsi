<?php

namespace App\Http\Controllers;

use App\Models\BidangKeahlian;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        /** @var User $user */
        $user = Auth::user()->load(['dosen.keahlian', 'mahasiswa.dosenWali.user']);

        // Admin dapat melihat/mengedit profil user tertentu via ?user_id=
        if ($user->role === 'admin' && $request->filled('user_id')) {
            $target = User::with(['dosen.keahlian', 'mahasiswa.dosenWali.user'])->find($request->integer('user_id'));
            if ($target) {
                $user = $target;
            }
        }

        $activeRole = $user->portalRole();
        $keahlianList = $user->dosen
            ? $user->dosen->keahlian->pluck('nama_keahlian')->values()->all()
            : [];

        $bebanAktif = 0;
        if ($user->dosen) {
            $bebanAktif = (int) (DB::table('v_beban_bimbingan_dosen')
                ->where('dosen_id', $user->dosen->id)
                ->value('total_bimbingan_aktif') ?? 0);
        }

        return view('profile.edit', [
            'role' => Auth::user()->portalRole(),
            'profileUser' => $user,
            'activeRole' => $activeRole,
            'keahlianList' => $keahlianList,
            'bebanAktif' => $bebanAktif,
            'dosenWaliList' => Dosen::with('user')->where('is_dosen_wali', true)->orderBy('nama_dosen')->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        /** @var User $authUser */
        $authUser = Auth::user();
        $targetId = ($authUser->role === 'admin' && $request->filled('target_user_id'))
            ? $request->integer('target_user_id')
            : $authUser->id;

        $targetUser = User::with('dosen')->findOrFail($targetId);

        $validated = $request->validate([
            'no_whatsapp' => ['nullable', 'string', 'max:25'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($targetUser->id)],
            'keahlian' => ['nullable', 'string', 'max:500'],
            'foto_profil' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'nomor_induk' => ['required', 'string', 'max:30', Rule::unique('users', 'nomor_induk')->ignore($targetUser->id)],
            'angkatan' => ['nullable', 'integer', 'min:2018', 'max:2030'],
            'prodi' => ['nullable', 'string', 'max:120'],
            'dosen_wali_id' => ['nullable', 'exists:dosen,id'],
            'kuota_maksimal' => ['nullable', 'integer', 'min:1', 'max:40'],
            'dokumen_mahasiswa' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
        ]);

        DB::transaction(function () use ($targetUser, $validated, $request) {
            $fotoPath = $targetUser->foto_profil;
            if ($request->hasFile('foto_profil')) {
                $oldPhoto = $targetUser->foto_profil;
                $fotoPath = $request->file('foto_profil')->store('avatars', 'public');
                if ($oldPhoto) {
                    Storage::disk('public')->delete($oldPhoto);
                }
            }

            $targetUser->update([
                'nama_lengkap' => trim($validated['nama_lengkap']),
                'nomor_induk' => trim($validated['nomor_induk']),
                'no_whatsapp' => trim((string) ($validated['no_whatsapp'] ?? '')),
                'email' => trim($validated['email']),
                'foto_profil' => $fotoPath,
            ]);

            if ($targetUser->dosen) {
                $targetUser->dosen->update([
                    'nama_dosen' => trim($validated['nama_lengkap']),
                    'nip' => trim($validated['nomor_induk']),
                    'kuota_bimbingan_default' => (int) ($validated['kuota_maksimal'] ?? $targetUser->dosen->kuota_bimbingan_default),
                ]);
                $rawTags = array_filter(array_map('trim', explode(',', (string) ($validated['keahlian'] ?? ''))));
                $tagIds = [];
                foreach ($rawTags as $name) {
                    $bidang = BidangKeahlian::firstOrCreate(
                        ['nama_keahlian' => $name],
                        ['deskripsi' => 'Bidang keahlian pembimbingan ' . $name]
                    );
                    $tagIds[] = $bidang->id;
                }
                $targetUser->dosen->keahlian()->sync(array_unique($tagIds));
            }

            if ($targetUser->mahasiswa) {
                $dokumenPath = $targetUser->mahasiswa->dokumen_mahasiswa;
                if ($request->hasFile('dokumen_mahasiswa')) {
                    $oldDocument = $dokumenPath;
                    $dokumenPath = $request->file('dokumen_mahasiswa')->store('documents/mahasiswa', 'public');
                    if ($oldDocument) {
                        Storage::disk('public')->delete($oldDocument);
                    }
                }
                $targetUser->mahasiswa->update([
                    'nim' => trim($validated['nomor_induk']),
                    'nama_mahasiswa' => trim($validated['nama_lengkap']),
                    'angkatan' => (int) ($validated['angkatan'] ?? $targetUser->mahasiswa->angkatan),
                    'prodi' => trim((string) ($validated['prodi'] ?? $targetUser->mahasiswa->prodi)),
                    'dosen_wali_id' => $validated['dosen_wali_id'] ?? $targetUser->mahasiswa->dosen_wali_id,
                    'dokumen_mahasiswa' => $dokumenPath,
                ]);
            }
        });

        return back()->with('success', 'Profil & bidang keahlian berhasil disimpan ke database.');
    }
}
