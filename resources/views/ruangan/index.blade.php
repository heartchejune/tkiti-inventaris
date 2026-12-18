@extends('layouts.app')

@section('title', 'Manajemen Ruangan CBT')
@section('header', 'Manajemen Ruangan Ruang CBT')

@section('content')
    <div class="bg-[#FFFDFB] rounded-3xl border border-[#ECD6DF] p-5 mb-5 shadow-xs">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
            <div>
                <h2 class="font-serif italic text-base font-bold text-[#2F3A26]">Daftar Ruangan Infrastruktur CBT</h2>
                <p class="text-xs text-[#6E7D5E]">Total {{ $ruangan->total() }} ruangan terdaftar</p>
            </div>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('ruangan.create') }}"
                   class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-full bg-[#E15888] hover:bg-[#CD4575] text-white text-xs font-semibold shadow-sm transition">
                    + Tambah Ruangan
                </a>
            @endif
        </div>

        <form method="GET" action="{{ route('ruangan.index') }}" class="flex flex-col sm:flex-row gap-2.5">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari kode ruang, nama ruangan, atau keterangan..."
                   class="flex-1 px-4 py-2 rounded-full border border-[#E7CED7] bg-[#FFFCFA] text-xs focus:outline-none focus:ring-2 focus:ring-[#E15888]">
            <div class="flex gap-2">
                <button type="submit" class="px-5 py-2 rounded-full bg-[#5F7546] hover:bg-[#4E6139] text-white text-xs font-semibold transition">
                    Cari
                </button>
                @if (request('search'))
                    <a href="{{ route('ruangan.index') }}" class="px-4 py-2 rounded-full border border-[#E7CED7] text-[#5B694B] hover:bg-[#FCECF2] text-xs font-semibold">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-[#FFFDFB] rounded-3xl border border-[#ECD6DF] shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FBF3F6] border-b border-[#F1D5DF] text-[11px] uppercase tracking-wider text-[#6E7D5E]">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Kode &amp; Nama Ruang</th>
                        <th class="px-5 py-3.5 font-semibold text-center">Jumlah Meja</th>
                        <th class="px-5 py-3.5 font-semibold text-center">Kapasitas Bilik/PC</th>
                        <th class="px-5 py-3.5 font-semibold text-center">Total Perangkat</th>
                        <th class="px-5 py-3.5 font-semibold text-center">Kesiapan</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F5E4EB]">
                    @forelse ($ruangan as $item)
                        <tr class="hover:bg-[#FFF6F9]/70 transition">
                            <td class="px-5 py-3.5">
                                <span class="font-mono text-[11px] font-bold text-[#4A6132] bg-[#EDF3E3] border border-[#CFE0B7] px-2.5 py-0.5 rounded-full">
                                    {{ $item->kode_ruang }}
                                </span>
                                <p class="font-semibold text-[#2F3A26] text-xs mt-1.5">{{ $item->nama_ruang }}</p>
                                @if ($item->keterangan)
                                    <p class="text-[11px] text-[#7D8A6D] line-clamp-1 mt-0.5">{{ $item->keterangan }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-center text-xs font-semibold text-[#435037]">
                                {{ $item->jumlah_meja > 0 ? $item->jumlah_meja . ' meja' : 'Non-Meja' }}
                            </td>
                            <td class="px-5 py-3.5 text-center text-xs font-semibold text-[#435037]">
                                {{ $item->kapasitas > 0 ? $item->kapasitas . ' PC' : 'Infrastruktur Inti' }}
                            </td>
                            <td class="px-5 py-3.5 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-[#F6EDF1] text-[#5B4D53]">
                                    {{ $item->perangkat_count }} aset
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-center">
                                @if ($item->kapasitas > 0)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $item->pc_baik_count >= $item->kapasitas ? 'bg-[#E6F0DA] text-[#3F5924]' : 'bg-[#FEF0D6] text-[#9A5B13]' }}">
                                        {{ $item->pc_baik_count }}/{{ $item->kapasitas }} Siap
                                    </span>
                                @elseif ($item->bermasalah_count > 0)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-[#FCE2EA] text-[#AD244F]">
                                        {{ $item->bermasalah_count }} Kendala
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-[#E6F0DA] text-[#3F5924]">
                                        Normal
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('ruangan.show', $item) }}"
                                       class="px-3 py-1.5 rounded-full border border-[#E7CED7] hover:bg-[#FCECF2] text-[#435037] text-xs font-semibold transition">
                                        {{ $item->hasMejaLayout() ? 'Detail & Denah' : 'Detail' }}
                                    </a>
                                    @if (auth()->user()->isAdmin())
                                        <a href="{{ route('ruangan.edit', $item) }}"
                                           class="px-3 py-1.5 rounded-full bg-[#FEF0D6] hover:bg-[#FCE2B4] text-[#9A5B13] text-xs font-semibold transition">
                                            Edit
                                        </a>
                                        <form action="{{ route('ruangan.destroy', $item) }}" method="POST"
                                              onsubmit="return confirm('Hapus ruangan {{ addslashes($item->nama_ruang) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-full bg-[#FCE2EA] hover:bg-[#F8C7D7] text-[#AD244F] text-xs font-semibold transition">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-xs text-[#7D8A6D]">
                                Tidak ada data ruangan ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($ruangan->hasPages())
            <div class="px-5 py-4 border-t border-[#F3DCE4]">
                {{ $ruangan->links() }}
            </div>
        @endif
    </div>
@endsection
