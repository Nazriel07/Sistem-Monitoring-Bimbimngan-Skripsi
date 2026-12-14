@extends('layouts.app', ['role' => 'mahasiswa'])

@section('title', 'Chat Bimbingan — MOBKRIP')
@section('breadcrumb', 'Mahasiswa  /  Chat Bimbingan')

@section('content')
<div class="v-page-header">
    <div>
        <h1 class="v-h2">Chat Bimbingan</h1>
        <p class="v-sub" style="margin-top:4px;">Kirim pertanyaan atau konfirmasi revisi langsung ke dosen pembimbing Anda.</p>
    </div>
    <span class="v-chip v-chip-info">{{ $mahasiswa->nim }}</span>
</div>

@if (! $skripsi || $dosenList->isEmpty())
    <div class="v-card">
        <div class="v-h4">Pembimbing Belum Ditetapkan</div>
        <p class="v-sub" style="margin-top:6px;">Chat akan tersedia setelah pengajuan judul disetujui dan Koordinator Skripsi menetapkan dosen pembimbing.</p>
    </div>
@else
    <div class="v-chat-layout">
        <div class="v-card v-chat-list">
            <div class="v-chat-list-title">DOSEN PEMBIMBING</div>
            @foreach ($dosenList as $d)
                <a href="{{ route('mahasiswa.chat', ['dosen' => $d->id]) }}"
                   class="v-chat-contact {{ $dosen && $dosen->id === $d->id ? 'active' : '' }}">
                    <span class="v-avatar v-av-36" style="background:var(--v-sage);">{{ strtoupper(substr($d->fullName(), 0, 1)) }}</span>
                    <span class="v-chat-contact-text">
                        <span class="v-chat-contact-name">{{ $d->fullName() }}</span>
                        <span class="v-chat-contact-sub">{{ $d->id === $skripsi->pembimbing_1_id ? 'PEMBIMBING 1' : 'PEMBIMBING 2' }}</span>
                    </span>
                    @if (($belumDibaca->get($d->id) ?? 0) > 0)
                        <span class="v-chat-badge">{{ $belumDibaca->get($d->id) }}</span>
                    @endif
                </a>
            @endforeach
        </div>

        <div class="v-card-stripped v-chat-panel">
            <div class="v-card-strip">
                <span>{{ strtoupper($dosen->fullName()) }}</span>
                <span class="font-mono">{{ $skripsi->tahap_saat_ini }}</span>
            </div>

            <div class="v-chat-messages" id="chatMessages">
                @include('chat._pesan', [
                    'pesans' => $pesans,
                    'pengirimSaya' => 'mahasiswa',
                    'namaSaya' => $mahasiswa->nama_mahasiswa,
                ])
            </div>

            <form action="{{ route('mahasiswa.chat.store') }}" method="POST" class="v-chat-form">
                @csrf
                <input type="hidden" name="dosen_id" value="{{ $dosen->id }}">
                <input type="text" name="isi_pesan" class="v-input" maxlength="1000" autocomplete="off"
                       placeholder="Tulis pesan untuk {{ $dosen->fullName() }}..." required>
                <button type="submit" class="v-btn v-btn-primary">Kirim Pesan</button>
            </form>
        </div>
    </div>
@endif
@endsection
