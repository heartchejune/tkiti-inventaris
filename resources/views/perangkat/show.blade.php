@extends('layouts.app')

@section('title', $perangkat->nama_perangkat)
@section('header', 'Detail Perangkat TI')
@section('subheader', $perangkat->kode_aset . ' — ' . $perangkat->nama_perangkat)

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('perangkat.index', ['ruangan_id' => $perangkat->ruangan_id]) }}" class="text-xs font-semibold text-[#5B694B] hover:text-[#2F3A26]">
            &larr; Kembali ke Perangkat {{ $perangkat->ruangan->kode_ruang }}
        </a>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('pemeliharaan.create', ['perangkat_id' => $perangkat->id]) }}"
               class="px-4 py-2 rounded-full bg-[#687E4E] hover:bg-[#566A3F] text-white text-xs font-semibold shadow-xs transition">
                + Catat Pengecekan / Lapor Kerusakan
            </a>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('perangkat.edit', $perangkat) }}"
                   class="px-4 py-2 rounded-full bg-[#FEF0D6] hover:bg-[#FCE2B4] text-[#9A5B13] text-xs font-semibold transition">
                    Edit Perangkat
                </a>
                <form action="{{ route('perangkat.destroy', $perangkat) }}" method="POST"
                      onsubmit="return confirm('Hapus perangkat ini secara permanen?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 rounded-full bg-[#FCE2EA] hover:bg-[#F8C7D7] text-[#AD244F] text-xs font-semibold transition">
                        Hapus
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Main Info -->
        <div class="lg:col-span-7 bg-[#FFFDFB] rounded-3xl border border-[#ECD6DF] p-6 shadow-xs">
            <div class="flex items-start justify-between gap-4 pb-4 border-b border-[#F3DCE4]">
                <div>
                    <span class="font-mono text-xs font-semibold text-[#B63563] bg-[#FCEAF0] border border-[#F2C8D7] px-3 py-1 rounded-full">
                        {{ $perangkat->kode_aset }}
                    </span>
                    <h2 class="font-serif italic text-xl font-bold text-[#2F3A26] mt-2.5">{{ $perangkat->nama_perangkat }}</h2>
                    <p class="text-xs text-[#6E7D5E]">{{ $perangkat->kategori }}</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ \App\Models\Perangkat::kondisiBadgeClass($perangkat->kondisi) }}">
                    {{ $perangkat->kondisi_label }}
                </span>
            </div>

            <dl class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <dt class="text-xs text-[#7D8A6D] font-medium">Ruangan Penempatan</dt>
                    <dd class="text-xs font-semibold mt-0.5">
                        <a href="{{ route('ruangan.show', $perangkat->ruangan) }}" class="text-[#C84573] hover:underline">
                            {{ $perangkat->ruangan->kode_ruang }} — {{ $perangkat->ruangan->nama_ruang }}
                        </a>
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-[#7D8A6D] font-medium">Posisi / Lokasi Detail</dt>
                    <dd class="font-mono text-xs font-semibold text-[#2F3A26] mt-0.5">
                        {{ $perangkat->posisi_label }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-[#7D8A6D] font-medium">IP Address</dt>
                    <dd class="font-mono text-xs font-semibold text-[#2F3A26] mt-0.5">{{ $perangkat->ip_address ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-[#7D8A6D] font-medium">Tahun Pengadaan &amp; Jumlah</dt>
                    <dd class="text-xs font-semibold text-[#2F3A26] mt-0.5">
                        {{ $perangkat->tahun_pengadaan ?: '—' }} &bull; {{ $perangkat->jumlah }} unit
                    </dd>
                </div>
                <div class="sm:col-span-2 pt-3 border-t border-[#F3DCE4]">
                    <dt class="text-xs text-[#7D8A6D] font-medium mb-1">Merk &amp; Spesifikasi</dt>
                    <dd class="text-xs text-[#435037] leading-relaxed bg-[#FAF4F6] p-3.5 rounded-2xl border border-[#EFE0E5]">
                        {{ $perangkat->merk_spesifikasi ?: 'Belum ada catatan merk/spesifikasi.' }}
                    </dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs text-[#7D8A6D] font-medium mb-1">Catatan</dt>
                    @php
                        $catatanBoxClass = match($perangkat->kondisi) {
                            'Rusak Berat' => 'bg-[#FCE6EE] border-[#F2B8CD] text-[#A2234F]',
                            'Rusak Ringan' => 'bg-[#FEF7E6] border-[#F4DFAB] text-[#8F6510]',
                            'Sedang Diperbaiki' => 'bg-[#EEF1FD] border-[#CED5F8] text-[#3B4BA3]',
                            default => 'bg-[#F6FAF0] border-[#DCE7CA] text-[#435037]',
                        };
                    @endphp
                    <dd class="text-xs leading-relaxed p-3.5 rounded-2xl border {{ $catatanBoxClass }}">
                        {{ $perangkat->catatan ?: 'Tidak ada catatan tambahan.' }}
                    </dd>
                </div>
            </dl>
        </div>

        <!-- Maintenance History -->
        <div class="lg:col-span-5 bg-[#FFFDFB] rounded-3xl border border-[#ECD6DF] p-6 shadow-xs">
            <h3 class="font-serif italic text-base font-bold text-[#2F3A26] mb-1">Riwayat Pengecekan &amp; Pemeliharaan</h3>
            <p class="text-xs text-[#6E7D5E] mb-4">Log pengecekan dan perbaikan perangkat ({{ $perangkat->pemeliharaan->count() }} entri)</p>

            <div class="space-y-3">
                @forelse ($perangkat->pemeliharaan as $log)
                    <a href="{{ route('pemeliharaan.show', $log) }}"
                       class="block p-3.5 rounded-2xl border border-[#ECD6DF] hover:border-[#E15888] hover:bg-[#FFF6F9] transition">
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <span class="font-mono text-[11px] font-semibold text-[#C84573]">{{ $log->kode_log }}</span>
                            <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full {{ \App\Models\Pemeliharaan::statusBadgeClass($log->status_penanganan) }}">
                                {{ $log->status_penanganan }}
                            </span>
                        </div>
                        <p class="text-xs font-semibold text-[#2F3A26]">
                            Temuan: {{ $log->kondisi_temuan }} &bull; Tindakan: {{ $log->tindakan }}
                        </p>
                        <p class="text-xs text-[#576548] line-clamp-2 mt-1">{{ $log->keluhan }}</p>
                        <p class="text-[11px] text-[#7D8A6D] mt-1.5">
                            Dicek {{ $log->tanggal_cek->format('d M Y') }} oleh {{ $log->petugas->name }}
                        </p>
                    </a>
                @empty
                    <div class="text-center py-8 bg-[#FAF4F6] rounded-2xl border border-dashed border-[#E7CED7]">
                        <p class="text-xs text-[#7D8A6D]">Belum ada riwayat pengecekan untuk perangkat ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
