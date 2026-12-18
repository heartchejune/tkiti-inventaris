@php($isEdit = isset($perangkat))

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label for="kode_aset" class="block text-xs font-semibold text-[#435037] mb-1.5">Kode Aset <span class="text-[#D44374]">*</span></label>
        <input type="text" id="kode_aset" name="kode_aset" value="{{ old('kode_aset', $perangkat->kode_aset ?? '') }}" required
               placeholder="Contoh: CBT-L1-M01B1 atau CBT-SRV-03"
               class="w-full px-4 py-2.5 rounded-2xl border border-[#E7CED7] bg-[#FFFCFA] text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[#E15888]">
    </div>

    <div>
        <label for="nama_perangkat" class="block text-xs font-semibold text-[#435037] mb-1.5">Nama Perangkat <span class="text-[#D44374]">*</span></label>
        <input type="text" id="nama_perangkat" name="nama_perangkat" value="{{ old('nama_perangkat', $perangkat->nama_perangkat ?? '') }}" required
               placeholder="Contoh: PC Klien L1-M01-B1 atau Access Point Lab 1"
               class="w-full px-4 py-2.5 rounded-2xl border border-[#E7CED7] bg-[#FFFCFA] text-sm focus:outline-none focus:ring-2 focus:ring-[#E15888]">
    </div>

    <div>
        <label for="kategori" class="block text-xs font-semibold text-[#435037] mb-1.5">Kategori Perangkat <span class="text-[#D44374]">*</span></label>
        <select id="kategori" name="kategori" required
                class="w-full px-4 py-2.5 rounded-2xl border border-[#E7CED7] text-sm bg-[#FFFCFA] focus:outline-none focus:ring-2 focus:ring-[#E15888]">
            <option value="">-- Pilih Kategori --</option>
            @foreach (\App\Models\Perangkat::KATEGORI_OPTIONS as $val => $label)
                <option value="{{ $val }}" @selected(old('kategori', $perangkat->kategori ?? '') === $val)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="ruangan_id" class="block text-xs font-semibold text-[#435037] mb-1.5">Ruangan <span class="text-[#D44374]">*</span></label>
        <select id="ruangan_id" name="ruangan_id" required onchange="updateLokasiSuggestion()"
                class="w-full px-4 py-2.5 rounded-2xl border border-[#E7CED7] text-sm bg-[#FFFCFA] focus:outline-none focus:ring-2 focus:ring-[#E15888]">
            <option value="">-- Pilih Ruangan --</option>
            @foreach ($ruanganList as $r)
                <option value="{{ $r->id }}"
                        data-kode="{{ $r->kode_ruang }}"
                        data-meja="{{ $r->jumlah_meja }}"
                        @selected((string) old('ruangan_id', $perangkat->ruangan_id ?? ($prefillRuanganId ?? '')) === (string) $r->id)>
                    {{ $r->kode_ruang }} — {{ $r->nama_ruang }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Pola B Position Fields -->
    <div class="md:col-span-2 p-4 rounded-2xl bg-[#F8FBF3] border border-[#CFE0B7]">
        <div class="flex items-center justify-between mb-3">
            <div>
                <p class="text-xs font-bold text-[#3F5924]">Posisi Penempatan (Per Meja &amp; Bilik)</p>
                <p class="text-[11px] text-[#5F7546]">Untuk perangkat non-meja (CCTV, AP, Server, Switch, UPS, Kabel), kosongkan Nomor Meja &amp; Bilik lalu isi Lokasi Detail.</p>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="no_meja" class="block text-xs font-semibold text-[#435037] mb-1.5">Nomor Meja (1–25)</label>
                <select id="no_meja" name="no_meja" onchange="updateLokasiSuggestion()"
                        class="w-full px-4 py-2.5 rounded-2xl border border-[#D4DFC4] text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#687E4E]">
                    <option value="">— Non-Meja (Kosong) —</option>
                    @for ($m = 1; $m <= 25; $m++)
                        <option value="{{ $m }}" @selected((string) old('no_meja', $perangkat->no_meja ?? ($prefillNoMeja ?? '')) === (string) $m)>
                            Meja {{ str_pad($m, 2, '0', STR_PAD_LEFT) }}
                        </option>
                    @endfor
                </select>
            </div>

            <div>
                <label for="no_bilik" class="block text-xs font-semibold text-[#435037] mb-1.5">Nomor Bilik (1 / 2)</label>
                <select id="no_bilik" name="no_bilik" onchange="updateLokasiSuggestion()"
                        class="w-full px-4 py-2.5 rounded-2xl border border-[#D4DFC4] text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#687E4E]">
                    <option value="">— Non-Meja (Kosong) —</option>
                    <option value="1" @selected((string) old('no_bilik', $perangkat->no_bilik ?? ($prefillNoBilik ?? '')) === '1')>Bilik 1</option>
                    <option value="2" @selected((string) old('no_bilik', $perangkat->no_bilik ?? ($prefillNoBilik ?? '')) === '2')>Bilik 2</option>
                </select>
            </div>

            <div>
                <label for="lokasi_detail" class="block text-xs font-semibold text-[#435037] mb-1.5">Lokasi Detail / Label</label>
                <input type="text" id="lokasi_detail" name="lokasi_detail"
                       value="{{ old('lokasi_detail', $perangkat->lokasi_detail ?? '') }}"
                       placeholder="Misal: L1-M01-B1 atau Rack Server"
                       class="w-full px-4 py-2.5 rounded-2xl border border-[#D4DFC4] bg-white text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[#687E4E]">
            </div>
        </div>
    </div>

    <div>
        <label for="ip_address" class="block text-xs font-semibold text-[#435037] mb-1.5">IP Address (Opsional)</label>
        <input type="text" id="ip_address" name="ip_address" value="{{ old('ip_address', $perangkat->ip_address ?? '') }}"
               placeholder="Contoh: 192.168.10.11"
               class="w-full px-4 py-2.5 rounded-2xl border border-[#E7CED7] bg-[#FFFCFA] text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[#E15888]">
    </div>

    <div class="grid grid-cols-2 gap-3">
        <div>
            <label for="tahun_pengadaan" class="block text-xs font-semibold text-[#435037] mb-1.5">Tahun Pengadaan</label>
            <input type="number" id="tahun_pengadaan" name="tahun_pengadaan" min="1990" max="{{ date('Y') + 1 }}"
                   value="{{ old('tahun_pengadaan', $perangkat->tahun_pengadaan ?? date('Y')) }}"
                   class="w-full px-4 py-2.5 rounded-2xl border border-[#E7CED7] bg-[#FFFCFA] text-sm focus:outline-none focus:ring-2 focus:ring-[#E15888]">
        </div>
        <div>
            <label for="jumlah" class="block text-xs font-semibold text-[#435037] mb-1.5">Jumlah Unit <span class="text-[#D44374]">*</span></label>
            <input type="number" id="jumlah" name="jumlah" min="1" max="1000"
                   value="{{ old('jumlah', $perangkat->jumlah ?? 1) }}" required
                   class="w-full px-4 py-2.5 rounded-2xl border border-[#E7CED7] bg-[#FFFCFA] text-sm focus:outline-none focus:ring-2 focus:ring-[#E15888]">
        </div>
    </div>

    <div>
        <label for="kondisi" class="block text-xs font-semibold text-[#435037] mb-1.5">Kondisi Perangkat <span class="text-[#D44374]">*</span></label>
        <select id="kondisi" name="kondisi" required
                class="w-full px-4 py-2.5 rounded-2xl border border-[#E7CED7] text-sm bg-[#FFFCFA] focus:outline-none focus:ring-2 focus:ring-[#E15888]">
            @foreach (\App\Models\Perangkat::KONDISI_OPTIONS as $val => $label)
                <option value="{{ $val }}" @selected(old('kondisi', $perangkat->kondisi ?? 'Baik') === $val)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="merk_spesifikasi" class="block text-xs font-semibold text-[#435037] mb-1.5">Merk &amp; Spesifikasi</label>
        <input type="text" id="merk_spesifikasi" name="merk_spesifikasi"
               value="{{ old('merk_spesifikasi', $perangkat->merk_spesifikasi ?? '') }}"
               placeholder="Contoh: HP ProDesk 400 G9, Core i5, RAM 16GB, SSD 512GB"
               class="w-full px-4 py-2.5 rounded-2xl border border-[#E7CED7] bg-[#FFFCFA] text-sm focus:outline-none focus:ring-2 focus:ring-[#E15888]">
    </div>

    <div class="md:col-span-2">
        <label for="catatan" class="block text-xs font-semibold text-[#435037] mb-1.5">Catatan Tambahan</label>
        <textarea id="catatan" name="catatan" rows="2"
                  placeholder="Keterangan tambahan mengenai perangkat, posisi kabel, atau riwayat aset..."
                  class="w-full px-4 py-2.5 rounded-2xl border border-[#E7CED7] bg-[#FFFCFA] text-sm focus:outline-none focus:ring-2 focus:ring-[#E15888]">{{ old('catatan', $perangkat->catatan ?? '') }}</textarea>
    </div>
</div>

<div class="mt-6 pt-5 border-t border-[#F3DCE4] flex items-center justify-end gap-3">
    <a href="{{ $isEdit ? route('perangkat.show', $perangkat) : route('perangkat.index', !empty($prefillRuanganId) ? ['ruangan_id' => $prefillRuanganId] : []) }}"
       class="px-5 py-2.5 rounded-full border border-[#E7CED7] text-[#5B694B] hover:bg-[#FCECF2] text-xs font-semibold transition">
        Batal
    </a>
    <button type="submit"
            class="px-5 py-2.5 rounded-full bg-[#E15888] hover:bg-[#CD4575] text-white text-xs font-semibold shadow-sm transition">
        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Perangkat' }}
    </button>
</div>

@push('scripts')
<script>
    function updateLokasiSuggestion() {
        const ruanganSelect = document.getElementById('ruangan_id');
        const mejaSelect = document.getElementById('no_meja');
        const bilikSelect = document.getElementById('no_bilik');
        const lokasiInput = document.getElementById('lokasi_detail');

        const selectedOpt = ruanganSelect.options[ruanganSelect.selectedIndex];
        const kodeRuang = selectedOpt ? (selectedOpt.dataset.kode || '') : '';
        const meja = mejaSelect.value;
        const bilik = bilikSelect.value;

        if (kodeRuang && meja && bilik) {
            const padMeja = String(meja).padStart(2, '0');
            const generated = `${kodeRuang}-M${padMeja}-B${bilik}`;
            if (!lokasiInput.value || /^[A-Z0-9]+-M\d{2}-B[12]$/.test(lokasiInput.value)) {
                lokasiInput.value = generated;
            }
        }
    }
    document.addEventListener('DOMContentLoaded', updateLokasiSuggestion);
</script>
@endpush
