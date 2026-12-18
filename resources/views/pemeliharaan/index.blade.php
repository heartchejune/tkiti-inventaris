@extends('layouts.app')

@section('title', 'Pengecekan & Pemeliharaan')
@section('header', 'Pengecekan & Pemeliharaan Perangkat')

@section('content')
    <!-- Room Category Cards + Search -->
    <div class="bg-[#FFFDFB] rounded-3xl border border-[#ECD6DF] p-5 mb-5 shadow-xs space-y-4">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3">
                <div>
                    <h2 class="font-serif italic text-base font-bold text-[#2F3A26]">Pengecekan &amp; Perbaikan per Ruangan</h2>
                    <p class="text-xs text-[#6E7D5E]">Klik ruangan untuk melihat riwayat pengecekan &amp; laporan kerusakannya</p>
                </div>
                @if (! auth()->user()->isAdmin())
                    <div class="inline-flex rounded-full bg-[#F7EDF1] border border-[#ECD6DF] p-1 text-xs">
                        <a href="{{ route('pemeliharaan.index', array_merge(request()->except('page'), ['scope' => 'all'])) }}"
                           class="px-3.5 py-1 rounded-full font-semibold transition {{ $scope === 'all' ? 'bg-white text-[#2F3A26] shadow-xs' : 'text-[#6E7D5E] hover:text-[#2F3A26]' }}">
                            Semua Laporan
                        </a>
                        <a href="{{ route('pemeliharaan.index', array_merge(request()->except('page'), ['scope' => 'mine'])) }}"
                           class="px-3.5 py-1 rounded-full font-semibold transition {{ $scope === 'mine' ? 'bg-white text-[#2F3A26] shadow-xs' : 'text-[#6E7D5E] hover:text-[#2F3A26]' }}">
                            Laporan Saya
                        </a>
                    </div>
                @endif
            </div>
            <a href="{{ route('pemeliharaan.create') }}"
               class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-full bg-[#E15888] hover:bg-[#CD4575] text-white text-xs font-semibold shadow-sm transition shrink-0">
                + Catat Cek / Lapor Kerusakan
            </a>
        </div>

        <!-- Clickable Room Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach ($ruanganList as $r)
                @php($isActiveRoom = $selectedRuangan && $selectedRuangan->id === $r->id)
                <a href="{{ route('pemeliharaan.index', ['ruangan_id' => $r->id, 'scope' => $scope]) }}"
                   class="group block p-4 rounded-2xl border transition {{ $isActiveRoom ? 'border-[#E15888] bg-[#FFF2F6] ring-2 ring-[#E15888]/15 shadow-xs' : 'border-[#ECD6DF] bg-[#FFFCFA] hover:border-[#E15888]/70 hover:bg-[#FFF8FA]' }}">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-[11px] font-bold px-2.5 py-0.5 rounded-full {{ $isActiveRoom ? 'bg-[#E15888] text-white' : 'bg-[#EDF3E3] text-[#4A6132] border border-[#CFE0B7]' }}">
                            {{ $r->kode_ruang }}
                        </span>
                        <span class="text-xs font-semibold {{ $isActiveRoom ? 'text-[#C84573]' : 'text-[#8C997B] group-hover:text-[#C84573]' }} transition">
                            {{ $isActiveRoom ? 'Aktif' : 'Lihat →' }}
                        </span>
                    </div>
                    <p class="font-bold text-xs text-[#2F3A26] mt-2.5 line-clamp-1">{{ $r->nama_ruang }}</p>
                    <div class="flex flex-wrap items-center gap-1.5 mt-2">
                        <span class="text-[11px] font-semibold text-[#576548]">{{ $r->pemeliharaan_count }} catatan</span>
                        @if ($r->aktif_count > 0)
                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-[#FCE2EA] text-[#AD244F]">
                                {{ $r->aktif_count }} aktif
                            </span>
                        @elseif ($r->pemeliharaan_count > 0)
                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-[#E6F0DA] text-[#3F5924]">
                                Selesai
                            </span>
                        @endif
                    </div>
                </a>
            @endforeach

            <!-- Show All Card -->
            @php($isAllActive = $showAll && ! $selectedRuangan)
            <a href="{{ route('pemeliharaan.index', ['semua' => 1, 'scope' => $scope]) }}"
               class="group block p-4 rounded-2xl border transition {{ $isAllActive ? 'border-[#E15888] bg-[#FFF2F6] ring-2 ring-[#E15888]/15 shadow-xs' : 'border-[#ECD6DF] bg-[#FBF6F8] hover:border-[#E15888]/70 hover:bg-[#FFF8FA]' }}">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-mono text-[11px] font-bold px-2.5 py-0.5 rounded-full {{ $isAllActive ? 'bg-[#E15888] text-white' : 'bg-[#FCEAF0] text-[#B63563] border border-[#F2C8D7]' }}">
                        SEMUA
                    </span>
                    <span class="text-xs font-semibold {{ $isAllActive ? 'text-[#C84573]' : 'text-[#8C997B] group-hover:text-[#C84573]' }} transition">
                        {{ $isAllActive ? 'Aktif' : 'Lihat →' }}
                    </span>
                </div>
                <p class="font-bold text-xs text-[#2F3A26] mt-2.5">Semua Ruangan</p>
                <p class="text-[11px] font-semibold text-[#576548] mt-2">{{ $totalSemuaLog }} total catatan</p>
            </a>
        </div>

        <!-- Search & Filter Form -->
        <form method="GET" action="{{ route('pemeliharaan.index') }}" class="pt-3 border-t border-[#F3DCE4] space-y-2.5">
            @if (! auth()->user()->isAdmin())
                <input type="hidden" name="scope" value="{{ $scope }}">
            @endif
            @if ($selectedRuangan)
                <input type="hidden" name="ruangan_id" value="{{ $selectedRuangan->id }}">
            @elseif ($showAll)
                <input type="hidden" name="semua" value="1">
            @endif

            <div class="flex flex-col sm:flex-row gap-2.5">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="{{ $selectedRuangan ? 'Cari keluhan atau perangkat di ' . $selectedRuangan->nama_ruang . '...' : 'Cari keluhan, kode aset, atau L1-M05-B1 di semua ruangan...' }}"
                       class="flex-1 min-w-0 px-4 py-2 rounded-full border border-[#E7CED7] bg-[#FFFCFA] text-xs focus:outline-none focus:ring-2 focus:ring-[#E15888]">
                <div class="flex items-center gap-2 shrink-0">
                    <button type="submit" class="px-5 py-2 rounded-full bg-[#5F7546] hover:bg-[#4E6139] text-white text-xs font-semibold transition">
                        Cari / Filter
                    </button>
                    @if ($hasActiveFilter)
                        <a href="{{ route('pemeliharaan.index') }}" class="px-4 py-2 rounded-full border border-[#E7CED7] text-[#5B694B] hover:bg-[#FCECF2] text-xs font-semibold transition">
                            Reset
                        </a>
                    @endif
                </div>
            </div>

            @if ($hasActiveFilter)
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <select name="kondisi_temuan" class="w-full min-w-0 px-3.5 py-2 rounded-full border border-[#E7CED7] text-xs bg-[#FFFCFA] focus:outline-none focus:ring-2 focus:ring-[#E15888]">
                        <option value="">Semua Temuan</option>
                        @foreach (\App\Models\Pemeliharaan::KONDISI_TEMUAN_OPTIONS as $val => $label)
                            <option value="{{ $val }}" @selected(request('kondisi_temuan') === $val)>{{ $val }}</option>
                        @endforeach
                    </select>

                    <select name="status_penanganan" class="w-full min-w-0 px-3.5 py-2 rounded-full border border-[#E7CED7] text-xs bg-[#FFFCFA] focus:outline-none focus:ring-2 focus:ring-[#E15888]">
                        <option value="">Semua Status</option>
                        @foreach (\App\Models\Pemeliharaan::STATUS_PENANGANAN_OPTIONS as $val => $label)
                            <option value="{{ $val }}" @selected(request('status_penanganan') === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
        </form>
    </div>

    @if ($hasActiveFilter && $pemeliharaan)
        <!-- Minimalist Horizontal Card Grid -->
        <div class="bg-[#FFFDFB] rounded-3xl border border-[#ECD6DF] shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-[#F3DCE4] bg-gradient-to-r from-[#FFF7FA] to-[#F9FBF5] flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h3 class="font-serif italic text-base font-bold text-[#2F3A26]">
                        @if ($selectedRuangan)
                            Log Pengecekan — {{ $selectedRuangan->nama_ruang }}
                        @elseif (! auth()->user()->isAdmin() && $scope === 'mine')
                            Laporan Pengecekan Saya
                        @elseif ($showAll)
                            Seluruh Log Pengecekan &amp; Perbaikan
                        @else
                            Hasil Pencarian Log Pengecekan
                        @endif
                    </h3>
                    <p class="text-xs text-[#6E7D5E]">Menampilkan {{ $pemeliharaan->total() }} catatan</p>
                </div>
            </div>

            <div class="p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @forelse ($pemeliharaan as $log)
                    @php($canManage = auth()->user()->isAdmin() || ($log->user_id === auth()->id() && $log->status_penanganan === 'Menunggu'))
                    <div class="flex items-center justify-between gap-2.5 p-3.5 rounded-2xl border border-[#ECD6DF] bg-[#FFFCFA] hover:border-[#E15888]/60 hover:bg-[#FFF8FA] transition">
                        <div class="min-w-0">
                            <p class="font-semibold text-[#2F3A26] text-xs sm:text-sm truncate" title="{{ $log->perangkat->nama_perangkat }}">
                                {{ $log->perangkat->nama_perangkat }}
                            </p>
                            <div class="flex flex-wrap items-center gap-1.5 mt-1.5">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ \App\Models\Pemeliharaan::statusBadgeClass($log->status_penanganan) }}">
                                    {{ $log->status_penanganan }}
                                </span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ \App\Models\Pemeliharaan::temuanBadgeClass($log->kondisi_temuan) }}">
                                    {{ $log->status_penanganan === 'Selesai' && $log->kondisi_temuan !== 'Baik' ? 'Temuan: ' . $log->kondisi_temuan : $log->kondisi_temuan }}
                                </span>
                                @if (! $selectedRuangan)
                                    <span class="font-mono text-[10px] font-semibold text-[#4A6132] bg-[#EDF3E3] px-2 py-0.5 rounded-full">
                                        {{ $log->perangkat->ruangan->kode_ruang }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center gap-1.5 shrink-0">
                            <a href="{{ route('pemeliharaan.show', $log) }}"
                               class="px-3 py-1.5 rounded-full border border-[#E7CED7] bg-white hover:bg-[#FCECF2] text-[#435037] text-xs font-semibold transition">
                                Detail
                            </a>
                            @if ($canManage)
                                <form action="{{ route('pemeliharaan.destroy', $log) }}" method="POST"
                                      onsubmit="return confirm('Hapus log pengecekan {{ $log->kode_log }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1.5 rounded-full bg-[#FCE2EA] hover:bg-[#F8C7D7] text-[#AD244F] text-xs font-semibold transition">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="sm:col-span-2 lg:col-span-3 py-10 text-center text-xs text-[#7D8A6D]">
                        Belum ada catatan pengecekan atau pemeliharaan perangkat yang sesuai.
                    </div>
                @endforelse
            </div>

            @if ($pemeliharaan->hasPages())
                <div class="px-5 py-4 border-t border-[#F3DCE4]">
                    {{ $pemeliharaan->links() }}
                </div>
            @endif
        </div>
    @else
        <div class="bg-[#FFFDFB] rounded-3xl border border-dashed border-[#E6C8D3] p-10 text-center">
            <p class="font-serif italic text-base font-bold text-[#2F3A26]">Pilih Ruangan untuk Melihat Riwayat Pengecekan</p>
            <p class="text-xs text-[#6E7D5E] mt-1">Klik kartu <strong>Lab 1</strong>, <strong>Lab 2</strong>, <strong>Server Room</strong>, atau <strong>Semua Ruangan</strong> di atas.</p>
        </div>
    @endif
@endsection
