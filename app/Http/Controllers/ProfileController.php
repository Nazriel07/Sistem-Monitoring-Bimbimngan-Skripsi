<?php

namespace App\Http\Controllers;

use App\Models\BidangKeahlian;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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
        ]);

        DB::transaction(function () use ($targetUser, $validated) {
            $targetUser->update([
                'no_whatsapp' => trim((string) ($validated['no_whatsapp'] ?? '')),
                'email' => trim($validated['email']),
            ]);

            if ($targetUser->dosen) {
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
        });

        return back()->with('success', 'Profil & bidang keahlian berhasil disimpan ke database.');
    }
}
