@extends('layouts.app', ['role' => 'dosen'])

@section('title', 'Chat Bimbingan — MOBKRIP')
@section('breadcrumb', 'Dosen Pembimbing  /  Chat Bimbingan')

@section('content')
<div class="v-page-header">
    <div>
        <h1 class="v-h2">Chat Bimbingan</h1>
        <p class="v-sub" style="margin-top:4px;">Berkirim pesan langsung dengan mahasiswa bimbingan Anda. Pesan dan status baca tersimpan di database.</p>
    </div>
    <span class="v-chip v-chip-acc">{{ $skripsiList->count() }} MAHASISWA BIMBINGAN</span>
</div>

@if ($skripsiList->isEmpty())
    <div class="v-card">
        <div class="v-h4">Belum Ada Mahasiswa Bimbingan</div>
        <p class="v-sub" style="margin-top:6px;">Chat akan tersedia setelah Koordinator Skripsi menetapkan Anda sebagai pembimbing.</p>
    </div>
@else
    <div class="v-chat-layout">
        <div class="v-card v-chat-list">
            <div class="v-chat-list-title">MAHASISWA BIMBINGAN</div>
            @foreach ($skripsiList as $s)
                <a href="{{ route('dosen.chat', ['nim' => $s->mahasiswa->nim]) }}"
                   class="v-chat-contact {{ $skripsi && $skripsi->id === $s->id ? 'active' : '' }}">
                    <span class="v-avatar v-av-36">{{ strtoupper(substr($s->mahasiswa->nama_mahasiswa, 0, 1)) }}</span>
                    <span class="v-chat-contact-text">
                        <span class="v-chat-contact-name">{{ $s->mahasiswa->nama_mahasiswa }}</span>
                        <span class="v-chat-contact-sub font-mono">{{ $s->mahasiswa->nim }}</span>
                    </span>
                    @if (($belumDibaca->get($s->id) ?? 0) > 0)
                        <span class="v-chat-badge">{{ $belumDibaca->get($s->id) }}</span>
                    @endif
                </a>
            @endforeach
        </div>

        <div class="v-card-stripped v-chat-panel">
            <div class="v-card-strip">
                <span>{{ strtoupper($skripsi->mahasiswa->nama_mahasiswa) }} • <span class="font-mono">{{ $skripsi->mahasiswa->nim }}</span></span>
                <span class="font-mono">{{ $skripsi->tahap_saat_ini }}</span>
            </div>

            <div class="v-chat-messages" id="chatMessages">
                @include('chat._pesan', [
                    'pesans' => $pesans,
                    'pengirimSaya' => 'dosen',
                    'namaSaya' => $dosen->fullName(),
                ])
            </div>

            <form action="{{ route('dosen.chat.store', ['nim' => $skripsi->mahasiswa->nim]) }}" method="POST" class="v-chat-form">
                @csrf
                <input type="text" name="isi_pesan" class="v-input" maxlength="1000" autocomplete="off"
                       placeholder="Tulis pesan untuk {{ $skripsi->mahasiswa->nama_mahasiswa }}..." required>
                <button type="submit" class="v-btn v-btn-primary">Kirim Pesan</button>
            </form>
        </div>
    </div>
@endif
@endsection
