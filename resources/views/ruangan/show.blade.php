@extends('layouts.app')

@section('title', $ruangan->nama_ruang)
@section('header', 'Detail Ruangan & Denah Meja')
@section('subheader', $ruangan->kode_ruang . ' — ' . $ruangan->nama_ruang)

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('ruangan.index') }}" class="text-xs font-semibold text-[#5B694B] hover:text-[#2F3A26]">
            &larr; Kembali ke Daftar Ruangan
        </a>
        @if (auth()->user()->isAdmin())
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('perangkat.create', ['ruangan_id' => $ruangan->id]) }}"
                   class="px-4 py-2 rounded-full bg-[#E15888] hover:bg-[#CD4575] text-white text-xs font-semibold shadow-xs transition">
                    + Tambah Perangkat di Ruang Ini
                </a>
                <a href="{{ route('ruangan.edit', $ruangan) }}"
                   class="px-4 py-2 rounded-full bg-[#FEF0D6] hover:bg-[#FCE2B4] text-[#9A5B13] text-xs font-semibold transition">
                    Edit Ruangan
                </a>
                <form action="{{ route('ruangan.destroy', $ruangan) }}" method="POST"
                      onsubmit="return confirm('Hapus ruangan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 rounded-full bg-[#FCE2EA] hover:bg-[#F8C7D7] text-[#AD244F] text-xs font-semibold transition">
                        Hapus
                    </button>
                </form>
            </div>
        @endif
    </div>

    <!-- Room Info -->
    <div class="bg-[#FFFDFB] rounded-3xl border border-[#ECD6DF] p-6 shadow-xs mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-[#F3DCE4]">
            <div>
                <span class="font-mono text-xs font-bold text-[#4A6132] bg-[#EDF3E3] border border-[#CFE0B7] px-3 py-1 rounded-full">
                    {{ $ruangan->kode_ruang }}
                </span>
                <h2 class="font-serif italic text-xl font-bold text-[#2F3A26] mt-2.5">{{ $ruangan->nama_ruang }}</h2>
                <p class="text-xs text-[#6E7D5E] mt-0.5">
                    @if ($ruangan->hasMejaLayout())
                        {{ $ruangan->jumlah_meja }} Meja &times; 2 Bilik Bersekat &bull; Kapasitas {{ $ruangan->kapasitas }} PC
                    @else
                        Ruangan Infrastruktur Non-Meja (Server / Jaringan / Daya)
                    @endif
                </p>
            </div>
            <div class="text-left sm:text-right">
                <p class="text-xs text-[#7D8A6D]">Total Perangkat</p>
                <p class="font-serif text-xl font-bold text-[#2F3A26]">{{ $perangkatList->count() }} aset</p>
            </div>
        </div>
        @if ($ruangan->keterangan)
            <p class="mt-4 text-xs text-[#576548] leading-relaxed">{{ $ruangan->keterangan }}</p>
        @endif
    </div>

    @if ($ruangan->hasMejaLayout())
        <!-- Pola B Grid: 25 Meja x 2 Bilik -->
        <div class="bg-[#FFFDFB] rounded-3xl border border-[#ECD6DF] p-6 shadow-xs mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                <div>
                    <h3 class="font-serif italic text-base font-bold text-[#2F3A26]">Denah Meja &amp; Bilik Peserta</h3>
                    <p class="text-xs text-[#6E7D5E]">Setiap meja terdiri dari Bilik 1 dan Bilik 2 bersekat. Klik bilik untuk melihat detail atau melapor.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2 text-[11px]">
                    <span class="px-2.5 py-0.5 rounded-full bg-[#E6F0DA] text-[#3F5924] font-semibold">Baik</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-[#FEF0D6] text-[#9A5B13] font-semibold">Rusak Ringan</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-[#FCE2EA] text-[#AD244F] font-semibold">Rusak Berat</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-[#EAEAFA] text-[#45428A] font-semibold">Sedang Diperbaiki</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-[#F3ECEF] text-[#7D7075] font-semibold">Kosong</span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                @foreach ($mejaGrid as $noMeja => $slot)
                    <div class="rounded-2xl border {{ $slot['has_issue'] ? 'border-[#E6A3B9] bg-[#FFF5F8]' : 'border-[#EBD8DF] bg-[#FFFCFA]' }} p-3">
                        <div class="flex items-center justify-between mb-2">
                            <span class="font-mono text-xs font-bold text-[#435037]">
                                Meja {{ str_pad($noMeja, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            @if ($slot['has_issue'])
                                <span class="text-[10px] font-bold text-[#AD244F] bg-[#FCE2EA] px-2 py-0.5 rounded-full">Perlu Cek</span>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 gap-1.5">
                            @foreach ([1, 2] as $bilik)
                                @php($pc = $slot[$bilik])
                                @if ($pc)
                                    @php($slotColor = match($pc->kondisi) {
                                        'Baik' => 'border-[#C7DAA8] bg-[#EEF5E4] text-[#3F5924] hover:bg-[#E2EDD2]',
                                        'Rusak Ringan' => 'border-[#F4D196] bg-[#FEF3DF] text-[#9A5B13] hover:bg-[#FDE7C0]',
                                        'Rusak Berat' => 'border-[#F3B5C8] bg-[#FCE6EE] text-[#AD244F] hover:bg-[#F9D0DE]',
                                        default => 'border-[#C9C9EE] bg-[#EEEEFA] text-[#45428A] hover:bg-[#DFDFF7]',
                                    })
                                    <a href="{{ route('perangkat.show', $pc) }}"
                                       title="{{ $pc->nama_perangkat }} — {{ $pc->kondisi }}"
                                       class="block p-2 rounded-xl border text-center transition {{ $slotColor }}">
                                        <p class="font-mono text-[10px] font-bold">B{{ $bilik }}</p>
                                        <p class="text-[10px] font-semibold truncate mt-0.5">{{ $pc->kondisi }}</p>
                                    </a>
                                @else
                                    @if (auth()->user()->isAdmin())
                                        <a href="{{ route('perangkat.create', ['ruangan_id' => $ruangan->id, 'no_meja' => $noMeja, 'no_bilik' => $bilik]) }}"
                                           class="block p-2 rounded-xl border border-dashed border-[#DFC6CF] text-center text-[#8B7D82] hover:border-[#E15888] hover:text-[#C84573] transition">
                                            <p class="font-mono text-[10px] font-bold">B{{ $bilik }}</p>
                                            <p class="text-[10px] mt-0.5">+ Isi</p>
                                        </a>
                                    @else
                                        <div class="p-2 rounded-xl border border-dashed border-[#EAD9DF] text-center text-[#9D8F94]">
                                            <p class="font-mono text-[10px] font-bold">B{{ $bilik }}</p>
                                            <p class="text-[10px] mt-0.5">Kosong</p>
                                        </div>
                                    @endif
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Non-Meja / All Devices List in Room -->
    <div class="bg-[#FFFDFB] rounded-3xl border border-[#ECD6DF] shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-[#F3DCE4] bg-gradient-to-r from-[#FFF7FA] to-[#F9FBF5] flex items-center justify-between">
            <div>
                <h3 class="font-serif italic text-base font-bold text-[#2F3A26]">
                    {{ $ruangan->hasMejaLayout() ? 'Perangkat Non-Meja & Pendukung di Ruang Ini (CCTV, AP, Kabel)' : 'Daftar Perangkat di Ruang Ini' }}
                </h3>
                <p class="text-xs text-[#6E7D5E]">
                    Menampilkan {{ $ruangan->hasMejaLayout() ? $nonMejaPerangkat->count() : $perangkatList->count() }} perangkat
                </p>
            </div>
            <a href="{{ route('perangkat.index', ['ruangan_id' => $ruangan->id]) }}" class="text-xs font-semibold text-[#C84573] hover:underline">
                Lihat Semua di Modul Perangkat &rarr;
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FBF3F6] text-[11px] uppercase tracking-wider text-[#6E7D5E]">
                    <tr>
                        <th class="px-6 py-3 font-semibold">Kode &amp; Perangkat</th>
                        <th class="px-6 py-3 font-semibold">Kategori</th>
                        <th class="px-6 py-3 font-semibold">Lokasi Detail</th>
                        <th class="px-6 py-3 font-semibold text-center">Jumlah</th>
                        <th class="px-6 py-3 font-semibold">Kondisi</th>
                        <th class="px-6 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F5E4EB]">
                    @php($displayList = $ruangan->hasMejaLayout() ? $nonMejaPerangkat : $perangkatList)
                    @forelse ($displayList as $p)
                        <tr class="hover:bg-[#FFF6F9]/70 transition">
                            <td class="px-6 py-3.5">
                                <span class="font-mono text-[11px] font-semibold text-[#C84573]">{{ $p->kode_aset }}</span>
                                <p class="text-xs font-semibold text-[#2F3A26]">{{ $p->nama_perangkat }}</p>
                            </td>
                            <td class="px-6 py-3.5 text-xs text-[#576548]">{{ $p->kategori }}</td>
                            <td class="px-6 py-3.5 text-xs text-[#576548]">{{ $p->lokasi_detail ?: '—' }}</td>
                            <td class="px-6 py-3.5 text-center text-xs font-semibold text-[#435037]">{{ $p->jumlah }}</td>
                            <td class="px-6 py-3.5 text-xs">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ \App\Models\Perangkat::kondisiBadgeClass($p->kondisi) }}">
                                    {{ $p->kondisi_label }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                <a href="{{ route('perangkat.show', $p) }}" class="text-xs font-semibold text-[#C84573] hover:underline">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-xs text-[#7D8A6D]">
                                Belum ada perangkat non-meja terdaftar di ruangan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
