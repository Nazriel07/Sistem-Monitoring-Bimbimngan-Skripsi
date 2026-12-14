@forelse ($pesans as $p)
    @php
        $mine = $p->pengirim === $pengirimSaya;
        $nama = $mine
            ? $namaSaya
            : ($p->pengirim === 'dosen' ? ($p->dosen?->fullName() ?? 'Dosen Pembimbing') : ($p->mahasiswa?->nama_mahasiswa ?? 'Mahasiswa'));
    @endphp
    <div class="v-chat-row {{ $mine ? 'v-chat-row--mine' : '' }}">
        <div class="v-chat-bubble">
            <div class="v-chat-sender">{{ $nama }}</div>
            <div class="v-chat-isi">{{ $p->isi_pesan }}</div>
            <div class="v-chat-meta">
                {{ $p->created_at->format('d/m/Y H:i') }}
                @if ($p->dibaca_at) • Dibaca @endif
            </div>
        </div>
    </div>
@empty
    <div class="v-chat-empty">Belum ada pesan. Kirim pesan pertama untuk memulai percakapan.</div>
@endforelse
