@extends('layouts.app')

@section('title', 'Log ' . $pemeliharaan->kode_log)
@section('header', 'Detail Pengecekan & Pemeliharaan')
@section('subheader', $pemeliharaan->kode_log . ' — ' . $pemeliharaan->perangkat->nama_perangkat)

@section('content')
    @php($canManage = auth()->user()->isAdmin() || ($pemeliharaan->user_id === auth()->id() && $pemeliharaan->status_penanganan === 'Menunggu'))

    <div class="max-w-3xl mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('pemeliharaan.index', ['ruangan_id' => $pemeliharaan->perangkat->ruangan_id]) }}" class="text-xs font-semibold text-[#5B694B] hover:text-[#2F3A26]">
            &larr; Kembali ke Log {{ $pemeliharaan->perangkat->ruangan->kode_ruang }}
        </a>
        @if ($canManage)
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('pemeliharaan.edit', $pemeliharaan) }}"
                   class="px-4 py-2 rounded-full bg-[#FEF0D6] hover:bg-[#FCE2B4] text-[#9A5B13] text-xs font-semibold transition">
                    {{ auth()->user()->isAdmin() ? 'Update Tindakan & Status' : 'Edit Laporan' }}
                </a>
                <form action="{{ route('pemeliharaan.destroy', $pemeliharaan) }}" method="POST"
                      onsubmit="return confirm('Hapus log {{ $pemeliharaan->kode_log }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 rounded-full bg-[#FCE2EA] hover:bg-[#F8C7D7] text-[#AD244F] text-xs font-semibold transition">
                        Hapus Log
                    </button>
                </form>
            </div>
        @endif
    </div>

    <div class="max-w-3xl bg-[#FFFDFB] rounded-3xl border border-[#ECD6DF] p-6 shadow-xs space-y-5">
        <div class="flex flex-wrap items-start justify-between gap-4 pb-4 border-b border-[#F3DCE4]">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-mono text-xs font-semibold text-[#B63563] bg-[#FCEAF0] border border-[#F2C8D7] px-3 py-1 rounded-full">
                        {{ $pemeliharaan->kode_log }}
                    </span>
                    <span class="font-mono text-xs font-semibold text-[#4A6132] bg-[#EDF3E3] border border-[#CFE0B7] px-3 py-1 rounded-full">
                        {{ $pemeliharaan->perangkat->ruangan->kode_ruang }} &bull; {{ $pemeliharaan->perangkat->lokasi_detail ?: $pemeliharaan->perangkat->kode_aset }}
                    </span>
                </div>
                <h2 class="font-serif italic text-xl font-bold text-[#2F3A26] mt-2.5">
                    {{ $pemeliharaan->perangkat->nama_perangkat }}
                </h2>
                <p class="text-xs text-[#6E7D5E] mt-0.5">
                    Dicek pada {{ $pemeliharaan->tanggal_cek->format('d F Y') }} oleh <strong>{{ $pemeliharaan->petugas->name }}</strong>
                </p>
            </div>
            <div class="flex flex-col items-end gap-1.5">
                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ \App\Models\Pemeliharaan::statusBadgeClass($pemeliharaan->status_penanganan) }}">
                    Status: {{ $pemeliharaan->status_penanganan }}
                </span>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ \App\Models\Pemeliharaan::temuanBadgeClass($pemeliharaan->kondisi_temuan) }}">
                    Temuan: {{ $pemeliharaan->kondisi_temuan }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-3.5 rounded-2xl bg-[#FBF6F8] border border-[#EFE0E5] text-xs">
            <div>
                <p class="text-[#7D8A6D]">Tindakan</p>
                <p class="font-semibold text-[#2F3A26] mt-0.5">{{ $pemeliharaan->tindakan }}</p>
            </div>
            <div>
                <p class="text-[#7D8A6D]">Tanggal Cek</p>
                <p class="font-semibold text-[#2F3A26] mt-0.5">{{ $pemeliharaan->tanggal_cek->format('d M Y') }}</p>
            </div>
            <div>
                <p class="text-[#7D8A6D]">Tanggal Selesai</p>
                <p class="font-semibold text-[#2F3A26] mt-0.5">{{ $pemeliharaan->tanggal_selesai ? $pemeliharaan->tanggal_selesai->format('d M Y') : 'Belum selesai' }}</p>
            </div>
        </div>

        <div>
            <h3 class="text-xs font-bold uppercase tracking-wider text-[#7D8A6D] mb-2">Deskripsi Temuan / Keluhan</h3>
            <div class="p-4 rounded-2xl bg-[#FAF4F6] border border-[#EFE0E5] text-sm text-[#435037] leading-relaxed whitespace-pre-line">{{ trim($pemeliharaan->keluhan ?: 'Tidak ada keluhan.') }}</div>
        </div>

        <div>
            <h3 class="text-xs font-bold uppercase tracking-wider text-[#7D8A6D] mb-2">Catatan Teknisi &amp; Tindak Lanjut</h3>
            <div class="p-4 rounded-2xl {{ $pemeliharaan->catatan_teknisi ? 'bg-[#EEF5E4] border border-[#C7DAA8] text-[#2F3A26]' : 'bg-[#FAF4F6] border border-dashed border-[#E7CED7] text-[#7D8A6D]' }} text-sm leading-relaxed whitespace-pre-line">{{ trim($pemeliharaan->catatan_teknisi ?: 'Belum ada catatan tindak lanjut dari Admin / Teknisi Lab.') }}</div>
        </div>
    </div>
@endsection
