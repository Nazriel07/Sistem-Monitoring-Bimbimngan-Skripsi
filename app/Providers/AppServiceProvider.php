<?php

namespace App\Providers;

use App\Models\NotifikasiPengingat;
use App\Models\SkripsiBimbingan;
use App\Models\Dosen;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (config('app.env') !== 'local') {
            URL::forceScheme('https');
        }

        View::composer('layouts.app', function ($view) {
            $user = Auth::user();
            if (!$user) {
                $view->with('topNotifications', collect())
                    ->with('topDeadlineReminders', collect())
                    ->with('topInactiveStudents', collect());
                return;
            }

            $topNotifications = NotifikasiPengingat::where('user_id', $user->id)
                ->latest('id')
                ->limit(4)
                ->get();

            $topDeadlineReminders = DB::table('v_pengingat_tenggat_revisi')
                ->whereIn('kategori_pengingat', ['h_min_1_revisi', 'hari_h_revisi'])
                ->limit(2)
                ->get();

            $topInactiveStudents = DB::table('v_monitoring_ketidakaktifan')
                ->where('is_pasif_lebih_sebulan', 1)
                ->limit(2)
                ->get();

            $dosenStudents = collect();
            if ($user->dosen) {
                $dosenStudents = SkripsiBimbingan::with('mahasiswa')
                    ->where('status_skripsi', 'aktif')
                    ->where(function ($query) use ($user) {
                        $query->where('pembimbing_1_id', $user->dosen->id)
                            ->orWhere('pembimbing_2_id', $user->dosen->id);
                    })
                    ->orderByDesc('updated_at')
                    ->get()
                    ->map(fn ($skripsi) => $skripsi->mahasiswa)
                    ->filter()
                    ->unique('nim')
                    ->values();
            }

            $dosenWaliList = Dosen::with('user')
                ->where('is_dosen_wali', true)
                ->orderBy('nama_dosen')
                ->get();

            $view->with(compact('topNotifications', 'topDeadlineReminders', 'topInactiveStudents', 'dosenStudents', 'dosenWaliList'));
        });
    }
}
