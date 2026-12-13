@extends('layouts.app', ['role' => 'koordinator'])

@section('title', 'Koordinator: Daftar Dosen Pembimbing — MOBKRIP')

@section('content')
<div class="v-page-header">
    <div>
        <h1 class="v-h2">Daftar Dosen Pembimbing</h1>
        <p class="v-sub" style="margin-top:4px;">Pilih dosen untuk melihat mahasiswa yang sedang dibimbing.</p>
    </div>
</div>

<div class="v-grid-2">
    @forelse ($dosen as $item)
        <div class="v-card" style="display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;">
            <div>
                <div class="v-h4">{{ $item->fullName() }}</div>
                <div class="font-mono" style="font-size:12px;color:var(--v-text-sec);margin-top:4px;">
                    {{ $assignments[$item->id] ?? 0 }} mahasiswa bimbingan aktif
                </div>
            </div>
            <a href="{{ route('koordinator.dosen.detail', $item->id) }}" class="v-btn v-btn-primary v-btn-sm">Detail</a>
        </div>
    @empty
        <div class="v-card v-sub">Belum ada data dosen.</div>
    @endforelse
</div>
@endsection
