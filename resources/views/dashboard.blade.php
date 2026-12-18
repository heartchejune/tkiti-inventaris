@extends('layouts.app')

@section('title', 'Dashboard Kesiapan CBT')
@section('header', 'Dashboard Kesiapan Ruang CBT FK Unand')

@section('content')
    <!-- KPI Cards: Total & Status Kondisi -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 mb-6">
        <div class="bg-[#FFFDFB] rounded-3xl border border-[#ECD6DF] p-4 shadow-xs">
            <p class="text-xs font-semibold text-[#6E7D5E]">Total Perangkat</p>
            <p class="font-serif text-3xl font-bold text-[#2F3A26] mt-2">{{ $totalPerangkat }}</p>
            <p class="text-[11px] text-[#7D8A6D] mt-1">{{ $totalUnit }} unit aktif terdata</p>
        </div>

        <div class="bg-[#F6FAF0] rounded-3xl border border-[#CFE0B7] p-4 shadow-xs">
            <p class="text-xs font-semibold text-[#48632C]">Kondisi Baik</p>
            <p class="font-serif text-3xl font-bold text-[#3F5924] mt-2">{{ $countBaik }}</p>
            <p class="text-[11px] text-[#5B7A3B] mt-1">Siap digunakan ujian</p>
        </div>

        <div class="bg-[#FFF9EE] rounded-3xl border border-[#F4D9A6] p-4 shadow-xs">
            <p class="text-xs font-semibold text-[#9A5B13]">Rusak Ringan</p>
            <p class="font-serif text-3xl font-bold text-[#B36812] mt-2">{{ $countRusakRingan }}</p>
            <p class="text-[11px] text-[#9A5B13] mt-1">Bisa dipakai sementara</p>
        </div>

        <div class="bg-[#FFF3F7] rounded-3xl border border-[#F3C2D2] p-4 shadow-xs">
            <p class="text-xs font-semibold text-[#A82A55]">Rusak Berat</p>
            <p class="font-serif text-3xl font-bold text-[#C83768] mt-2">{{ $countRusakBerat }}</p>
            <p class="text-[11px] text-[#A82A55] mt-1">Tidak siap untuk ujian</p>
        </div>

        <div class="bg-[#F5F5FC] rounded-3xl border border-[#D4D4F1] p-4 shadow-xs col-span-2 sm:col-span-1">
            <p class="text-xs font-semibold text-[#4B4894]">Sedang Diperbaiki</p>
            <p class="font-serif text-3xl font-bold text-[#45428A] mt-2">{{ $countDiperbaiki }}</p>
            <p class="text-[11px] text-[#5B58A8] mt-1">{{ $openReportsCount }} laporan belum selesai</p>
        </div>
    </div>

    <!-- 2-Column Overview: Slide Ruangan/Lab + Grafik Kondisi & Kesiapan -->
    @php
        $aktifTotal = max(1, $countBaik + $countRusakRingan + $countRusakBerat + $countDiperbaiki);
        $persenTotalBaik = (int) round(($countBaik / $aktifTotal) * 100);
        $circumference = 2 * pi() * 42;
        $segments = [
            ['label' => 'Baik', 'count' => $countBaik, 'color' => '#7F9B5D', 'bg' => 'bg-[#E6F0DA]', 'text' => 'text-[#3F5924]'],
            ['label' => 'Rusak Ringan', 'count' => $countRusakRingan, 'color' => '#E3A94D', 'bg' => 'bg-[#FEF0D6]', 'text' => 'text-[#9A5B13]'],
            ['label' => 'Rusak Berat', 'count' => $countRusakBerat, 'color' => '#DF5686', 'bg' => 'bg-[#FCE2EA]', 'text' => 'text-[#AD244F]'],
            ['label' => 'Sedang Diperbaiki', 'count' => $countDiperbaiki, 'color' => '#6E74C9', 'bg' => 'bg-[#EEF1FD]', 'text' => 'text-[#3B4BA3]'],
        ];
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-6 items-stretch">
        <!-- Kolom Kiri: Slide Preview Ruangan & Lab -->
        <div class="bg-[#FFFDFB] rounded-3xl border border-[#ECD6DF] p-5 shadow-xs flex flex-col justify-between" id="room-carousel">
            <div>
                <div class="flex items-center justify-between gap-3 mb-4">
                    <div>
                        <h3 class="font-serif italic text-lg font-bold text-[#2F3A26]">Indikator Kesiapan Ruang &amp; Lab</h3>
                    </div>
                    @if ($ruanganReadiness->count() > 1)
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button type="button" id="room-prev" aria-label="Ruangan sebelumnya"
                                    class="w-8 h-8 rounded-full border border-[#ECD6DF] bg-[#FFF7FA] hover:bg-[#FCE6EE] text-[#B63563] flex items-center justify-center transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                                </svg>
                            </button>
                            <span id="room-counter" class="text-[11px] font-mono font-semibold text-[#6E7D5E] px-1.5">
                                1/{{ $ruanganReadiness->count() }}
                            </span>
                            <button type="button" id="room-next" aria-label="Ruangan berikutnya"
                                    class="w-8 h-8 rounded-full border border-[#ECD6DF] bg-[#FFF7FA] hover:bg-[#FCE6EE] text-[#B63563] flex items-center justify-center transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                                </svg>
                            </button>
                        </div>
                    @endif
                </div>

                @if ($ruanganReadiness->isNotEmpty())
                    <div class="overflow-hidden rounded-2xl border border-[#F3DCE4] bg-gradient-to-br from-[#FFF9FB] to-[#F9FBF5]">
                        <div id="room-track" class="flex transition-transform duration-300 ease-out">
                            @foreach ($ruanganReadiness as $item)
                                @php($r = $item['ruangan'])
                                <div class="w-full shrink-0 p-5 flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="font-mono text-xs font-bold text-[#4A6132] bg-[#EDF3E3] border border-[#CFE0B7] px-3 py-1 rounded-full">
                                                {{ $r->kode_ruang }}
                                            </span>
                                            <span class="px-3 py-0.5 rounded-full text-[11px] font-semibold {{ $item['persen_siap'] >= 95 ? 'bg-[#E6F0DA] text-[#3F5924]' : ($item['persen_siap'] >= 80 ? 'bg-[#FEF0D6] text-[#9A5B13]' : 'bg-[#FCE2EA] text-[#AD244F]') }}">
                                                {{ $item['persen_siap'] }}% Siap
                                            </span>
                                        </div>

                                        <h4 class="text-lg font-bold text-[#2F3A26] mt-3">{{ $r->nama_ruang }}</h4>

                                        @if ($item['is_lab_cbt'])
                                            <p class="text-base font-extrabold text-[#4E6C2E] mt-1.5">
                                                {{ $item['pc_siap'] }}/{{ $r->kapasitas }} Komputer Siap Pakai
                                            </p>
                                            <p class="text-xs text-[#6E7D5E] mt-0.5">
                                                {{ $r->jumlah_meja }} Meja &times; 2 Bilik &bull; {{ $item['pc_bermasalah'] }} PC bermasalah
                                            </p>
                                        @else
                                            <p class="text-base font-extrabold text-[#4E6C2E] mt-1.5">
                                                {{ $item['perangkat_baik'] }}/{{ $item['total_perangkat'] }} Perangkat Kondisi Baik
                                            </p>
                                            <p class="text-xs text-[#6E7D5E] mt-0.5">
                                                Infrastruktur inti (Server, Switch, Router, UPS)
                                            </p>
                                        @endif

                                        <div class="w-full h-2.5 bg-[#F4E8ED] rounded-full overflow-hidden mt-3">
                                            <div class="h-full rounded-full {{ $item['persen_siap'] >= 95 ? 'bg-[#7F9B5D]' : ($item['persen_siap'] >= 80 ? 'bg-[#E3A94D]' : 'bg-[#DF5686]') }}"
                                                 style="width: {{ $item['persen_siap'] }}%"></div>
                                        </div>

                                        <div class="grid grid-cols-4 gap-2 mt-4">
                                            <div class="rounded-xl bg-[#F6FAF0] border border-[#DCE7CA] px-2.5 py-2 text-center">
                                                <p class="text-[10px] font-semibold text-[#5B7A3B]">Baik</p>
                                                <p class="font-serif text-base font-bold text-[#3F5924]">{{ $item['baik'] }}</p>
                                            </div>
                                            <div class="rounded-xl bg-[#FFF9EE] border border-[#F4DFAB] px-2.5 py-2 text-center">
                                                <p class="text-[10px] font-semibold text-[#9A5B13]">Ringan</p>
                                                <p class="font-serif text-base font-bold text-[#B36812]">{{ $item['rusak_ringan'] }}</p>
                                            </div>
                                            <div class="rounded-xl bg-[#FFF3F7] border border-[#F2B8CD] px-2.5 py-2 text-center">
                                                <p class="text-[10px] font-semibold text-[#A82A55]">Berat</p>
                                                <p class="font-serif text-base font-bold text-[#C83768]">{{ $item['rusak_berat'] }}</p>
                                            </div>
                                            <div class="rounded-xl bg-[#EEF1FD] border border-[#CED5F8] px-2.5 py-2 text-center">
                                                <p class="text-[10px] font-semibold text-[#4B4894]">Perbaikan</p>
                                                <p class="font-serif text-base font-bold text-[#3B4BA3]">{{ $item['diperbaiki'] }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-4 pt-3 border-t border-[#F1DCE4] flex items-center justify-between text-xs">
                                        <span>
                                            @if ($item['perangkat_bermasalah'] > 0)
                                                <span class="text-[#C83768] font-semibold">{{ $item['perangkat_bermasalah'] }} kendala aktif</span>
                                            @else
                                                <span class="text-[#4E6C2E] font-semibold">Semua perangkat normal</span>
                                            @endif
                                        </span>
                                        <a href="{{ route('ruangan.show', $r) }}" class="font-semibold text-[#C84573] hover:underline">
                                            {{ $item['is_lab_cbt'] ? 'Lihat Denah Meja' : 'Detail Ruang' }} &rarr;
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="rounded-2xl border border-[#ECD6DF] p-6 text-center text-xs text-[#7D8A6D]">
                        Belum ada data ruangan CBT terdaftar.
                    </div>
                @endif
            </div>

            <div class="mt-4 pt-2 flex items-center justify-between">
                <div class="flex items-center gap-1.5" id="room-dots">
                    @foreach ($ruanganReadiness as $idx => $item)
                        <button type="button" data-slide="{{ $idx }}" aria-label="Pilih {{ $item['ruangan']->kode_ruang }}"
                                class="room-dot h-2 rounded-full transition-all {{ $idx === 0 ? 'w-6 bg-[#E15888]' : 'w-2 bg-[#E9C9D5] hover:bg-[#D99BB2]' }}"></button>
                    @endforeach
                </div>
                <a href="{{ route('ruangan.index') }}" class="text-xs font-semibold text-[#C84573] hover:text-[#A42E57]">
                    Kelola Ruangan &rarr;
                </a>
            </div>
        </div>

        <!-- Kolom Kanan: Grafik Kondisi & Kesiapan Perangkat -->
        <div class="bg-[#FFFDFB] rounded-3xl border border-[#ECD6DF] p-5 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 mb-4">
                    <div>
                        <h3 class="font-serif italic text-lg font-bold text-[#2F3A26]">Grafik Kondisi &amp; Kesiapan</h3>
                    </div>
                    <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-[#F6FAF0] border border-[#CFE0B7] text-[#3F5924]">
                        {{ $persenTotalBaik }}% Optimal
                    </span>
                </div>

                <!-- Donut Chart + Legend -->
                <div class="flex flex-col sm:flex-row items-center gap-5 p-4 rounded-2xl bg-[#FAF6F8] border border-[#F2E0E7]">
                    <div class="relative w-32 h-32 shrink-0 flex items-center justify-center">
                        <svg viewBox="0 0 110 110" class="w-full h-full -rotate-90">
                            <circle cx="55" cy="55" r="42" fill="none" stroke="#F1E1E8" stroke-width="14"/>
                            @php($offset = 0)
                            @foreach ($segments as $seg)
                                @if ($seg['count'] > 0)
                                    @php($dash = ($seg['count'] / $aktifTotal) * $circumference)
                                    <circle cx="55" cy="55" r="42" fill="none"
                                            stroke="{{ $seg['color'] }}" stroke-width="14"
                                            stroke-dasharray="{{ number_format($dash, 2, '.', '') }} {{ number_format($circumference, 2, '.', '') }}"
                                            stroke-dashoffset="{{ number_format(-$offset, 2, '.', '') }}"
                                            stroke-linecap="butt"/>
                                    @php($offset += $dash)
                                @endif
                            @endforeach
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                            <span class="font-serif text-xl font-bold text-[#2F3A26] leading-none">{{ $persenTotalBaik }}%</span>
                            <span class="text-[10px] font-semibold text-[#6E7D5E] mt-0.5">Siap Pakai</span>
                        </div>
                    </div>

                    <div class="w-full grid grid-cols-2 gap-2.5">
                        @foreach ($segments as $seg)
                            @php($pct = (int) round(($seg['count'] / $aktifTotal) * 100))
                            <div class="rounded-xl bg-white border border-[#F1DCE4] px-3 py-2 flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $seg['color'] }}"></span>
                                    <span class="text-[11px] font-semibold text-[#435037] truncate">{{ $seg['label'] }}</span>
                                </div>
                                <span class="text-xs font-bold text-[#2F3A26] shrink-0">
                                    {{ $seg['count'] }} <span class="text-[10px] font-normal text-[#7D8A6D]">({{ $pct }}%)</span>
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Bar Chart Perbandingan Kesiapan per Ruangan -->
            <div class="mt-4 pt-3 border-t border-[#F4E3E9]">
                <div class="space-y-2.5">
                    @foreach ($ruanganReadiness as $item)
                        @php($r = $item['ruangan'])
                        <div>
                            <div class="flex items-center justify-between text-xs mb-1">
                                <span class="font-semibold text-[#2F3A26]">
                                    <span class="font-mono text-[11px] text-[#4A6132]">{{ $r->kode_ruang }}</span> &bull; {{ $r->nama_ruang }}
                                </span>
                                <span class="font-mono text-[11px] font-bold {{ $item['persen_siap'] >= 95 ? 'text-[#3F5924]' : 'text-[#C83768]' }}">
                                    {{ $item['persen_siap'] }}%
                                </span>
                            </div>
                            <div class="w-full h-2.5 bg-[#FCE2EA] rounded-full overflow-hidden">
                                <div class="h-full rounded-full transition-all duration-500 {{ $item['persen_siap'] >= 95 ? 'bg-[#7F9B5D]' : ($item['persen_siap'] >= 80 ? 'bg-[#E3A94D]' : 'bg-[#DF5686]') }}"
                                     style="width: {{ $item['persen_siap'] }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const track = document.getElementById('room-track');
            if (!track) return;
            const total = track.children.length;
            if (total <= 1) return;

            let index = 0;
            const prevBtn = document.getElementById('room-prev');
            const nextBtn = document.getElementById('room-next');
            const counter = document.getElementById('room-counter');
            const dots = document.querySelectorAll('.room-dot');

            function goTo(newIndex) {
                index = (newIndex + total) % total;
                track.style.transform = 'translateX(-' + (index * 100) + '%)';
                if (counter) counter.textContent = (index + 1) + '/' + total;
                dots.forEach((dot, i) => {
                    dot.classList.toggle('w-6', i === index);
                    dot.classList.toggle('bg-[#E15888]', i === index);
                    dot.classList.toggle('w-2', i !== index);
                    dot.classList.toggle('bg-[#E9C9D5]', i !== index);
                });
            }

            if (prevBtn) prevBtn.addEventListener('click', () => goTo(index - 1));
            if (nextBtn) nextBtn.addEventListener('click', () => goTo(index + 1));
            dots.forEach((dot) => {
                dot.addEventListener('click', () => goTo(parseInt(dot.dataset.slide, 10)));
            });
        })();
    </script>

    <!-- Active / Unresolved Damage Reports -->
    <div class="bg-[#FFFDFB] rounded-3xl border border-[#ECD6DF] shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-[#F3DCE4] bg-gradient-to-r from-[#FFF7FA] to-[#F9FBF5] flex items-center justify-between gap-3">
            <div>
                <h3 class="font-serif italic text-base font-bold text-[#2F3A26]">Daftar Laporan Kerusakan Belum Selesai Ditangani</h3>
                <p class="text-xs text-[#6E7D5E]">Laporan dengan status Menunggu atau Diproses yang perlu perhatian teknisi</p>
            </div>
            <a href="{{ route('pemeliharaan.index') }}" class="text-xs font-semibold text-[#C84573] hover:text-[#A42E57] shrink-0">
                Semua Log Pengecekan &rarr;
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FBF3F6] text-[11px] uppercase tracking-wider text-[#6E7D5E]">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Tanggal &amp; Log</th>
                        <th class="px-5 py-3 font-semibold">Perangkat &amp; Posisi</th>
                        <th class="px-5 py-3 font-semibold">Temuan &amp; Keluhan</th>
                        <th class="px-5 py-3 font-semibold">Petugas</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F5E4EB]">
                    @forelse ($activeIncidents as $item)
                        <tr class="hover:bg-[#FFF6F9]/70 transition">
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <a href="{{ route('pemeliharaan.show', $item) }}" class="font-mono text-xs font-semibold text-[#C84573] hover:underline">
                                    {{ $item->kode_log }}
                                </a>
                                <p class="text-[11px] text-[#7D8A6D]">{{ $item->tanggal_cek->format('d M Y') }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-[#2F3A26] text-xs">{{ $item->perangkat->nama_perangkat }}</p>
                                <p class="text-[11px] text-[#6E7D5E]">
                                    {{ $item->perangkat->ruangan->kode_ruang }} &bull;
                                    <span class="font-mono">{{ $item->perangkat->lokasi_detail ?: 'Non-Meja' }}</span>
                                </p>
                            </td>
                            <td class="px-5 py-3.5 max-w-md">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-semibold {{ \App\Models\Pemeliharaan::temuanBadgeClass($item->kondisi_temuan) }}">
                                    {{ $item->kondisi_temuan }}
                                </span>
                                <p class="text-xs text-[#435037] mt-1 line-clamp-2">{{ $item->keluhan }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-[#435037] whitespace-nowrap">
                                {{ $item->petugas->name }}
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ \App\Models\Pemeliharaan::statusBadgeClass($item->status_penanganan) }}">
                                    {{ $item->status_penanganan }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-right">
                                <a href="{{ route('pemeliharaan.show', $item) }}" class="px-3 py-1 rounded-full bg-[#FCECF2] text-[#B63563] hover:bg-[#F8D8E4] text-xs font-semibold transition">
                                    {{ auth()->user()->isAdmin() ? 'Tangani' : 'Detail' }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-xs text-[#7D8A6D]">
                                Tidak ada kendala aktif. Seluruh perangkat CBT telah tertangani.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
