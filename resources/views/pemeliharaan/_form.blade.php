@php($isEdit = isset($pemeliharaan))

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="md:col-span-2">
        <label for="perangkat_id" class="block text-xs font-semibold text-[#435037] mb-1.5">Perangkat TI yang Dicek <span class="text-[#D44374]">*</span></label>
        <select id="perangkat_id" name="perangkat_id" required
                class="w-full px-4 py-2.5 rounded-2xl border border-[#E7CED7] text-sm bg-[#FFFCFA] focus:outline-none focus:ring-2 focus:ring-[#E15888]">
            <option value="">-- Pilih Perangkat TI --</option>
            @foreach ($perangkatList as $p)
                <option value="{{ $p->id }}"
                        @selected((string) old('perangkat_id', $pemeliharaan->perangkat_id ?? ($selectedPerangkatId ?? '')) === (string) $p->id)>
                    [{{ $p->ruangan->kode_ruang }}] {{ $p->lokasi_detail ? $p->lokasi_detail . ' — ' : '' }}{{ $p->nama_perangkat }} ({{ $p->kode_aset }} • {{ $p->kondisi }})
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="tanggal_cek" class="block text-xs font-semibold text-[#435037] mb-1.5">Tanggal Pengecekan <span class="text-[#D44374]">*</span></label>
        <input type="date" id="tanggal_cek" name="tanggal_cek" required
               value="{{ old('tanggal_cek', isset($pemeliharaan) ? $pemeliharaan->tanggal_cek->format('Y-m-d') : date('Y-m-d')) }}"
               class="w-full px-4 py-2.5 rounded-2xl border border-[#E7CED7] bg-[#FFFCFA] text-sm focus:outline-none focus:ring-2 focus:ring-[#E15888]">
    </div>

    <div>
        <label for="kondisi_temuan" class="block text-xs font-semibold text-[#435037] mb-1.5">Kondisi Temuan <span class="text-[#D44374]">*</span></label>
        <select id="kondisi_temuan" name="kondisi_temuan" required onchange="toggleFlowHint()"
                class="w-full px-4 py-2.5 rounded-2xl border border-[#E7CED7] text-sm bg-[#FFFCFA] focus:outline-none focus:ring-2 focus:ring-[#E15888]">
            @foreach (\App\Models\Pemeliharaan::KONDISI_TEMUAN_OPTIONS as $val => $label)
                <option value="{{ $val }}" @selected(old('kondisi_temuan', $pemeliharaan->kondisi_temuan ?? 'Rusak Ringan') === $val)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="md:col-span-2">
        <label for="keluhan" class="block text-xs font-semibold text-[#435037] mb-1.5">
            Deskripsi Temuan / Keluhan <span id="keluhan-req" class="text-[#D44374]">*</span>
        </label>
        <textarea id="keluhan" name="keluhan" rows="3"
                  placeholder="Contoh: Mouse tidak merespons / Kabel LAN putus / Pengecekan rutin pra-ujian berjalan normal..."
                  class="w-full px-4 py-2.5 rounded-2xl border border-[#E7CED7] bg-[#FFFCFA] text-sm focus:outline-none focus:ring-2 focus:ring-[#E15888]">{{ old('keluhan', $pemeliharaan->keluhan ?? '') }}</textarea>
    </div>

    @if (auth()->user()->isAdmin())
        <div class="md:col-span-2 pt-4 border-t border-[#F3DCE4]">
            <p class="text-xs font-bold uppercase tracking-wider text-[#5F7546] mb-3">Panel Penanganan Admin / Teknisi Lab</p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="tindakan" class="block text-xs font-semibold text-[#435037] mb-1.5">Tindakan Penanganan</label>
                    <select id="tindakan" name="tindakan" onchange="toggleGantiUnitFields()"
                            class="w-full px-4 py-2.5 rounded-2xl border border-[#D4DFC4] text-sm bg-[#F8FBF3] focus:outline-none focus:ring-2 focus:ring-[#687E4E]">
                        @foreach (\App\Models\Pemeliharaan::TINDAKAN_OPTIONS as $val => $label)
                            <option value="{{ $val }}" @selected(old('tindakan', $pemeliharaan->tindakan ?? 'Tidak Ada') === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="status_penanganan" class="block text-xs font-semibold text-[#435037] mb-1.5">Status Penanganan</label>
                    <select id="status_penanganan" name="status_penanganan"
                            class="w-full px-4 py-2.5 rounded-2xl border border-[#D4DFC4] text-sm bg-[#F8FBF3] focus:outline-none focus:ring-2 focus:ring-[#687E4E]">
                        @foreach (\App\Models\Pemeliharaan::STATUS_PENANGANAN_OPTIONS as $val => $label)
                            <option value="{{ $val }}" @selected(old('status_penanganan', $pemeliharaan->status_penanganan ?? 'Menunggu') === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="tanggal_selesai" class="block text-xs font-semibold text-[#435037] mb-1.5">Tanggal Selesai</label>
                    <input type="date" id="tanggal_selesai" name="tanggal_selesai"
                           value="{{ old('tanggal_selesai', isset($pemeliharaan) && $pemeliharaan->tanggal_selesai ? $pemeliharaan->tanggal_selesai->format('Y-m-d') : '') }}"
                           class="w-full px-4 py-2.5 rounded-2xl border border-[#D4DFC4] bg-[#F8FBF3] text-sm focus:outline-none focus:ring-2 focus:ring-[#687E4E]">
                </div>

                <div id="ganti-unit-wrapper" class="md:col-span-3 hidden p-4 rounded-2xl bg-[#FFF9FB] border border-[#F1D5DF] space-y-3">
                    <div>
                        <p class="text-xs font-bold text-[#B63563]">Pembaruan Unit Baru (Opsional)</p>
                        <p class="text-[11px] text-[#6E7D5E]">Kode aset &amp; posisi meja/bilik tetap sama. Isi di bawah ini hanya jika merk/spesifikasi atau tahun pengadaan perangkat baru berbeda.</p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <div class="md:col-span-2">
                            <label for="merk_spesifikasi_baru" class="block text-xs font-semibold text-[#435037] mb-1">Merk &amp; Spesifikasi Baru (Opsional)</label>
                            <input type="text" id="merk_spesifikasi_baru" name="merk_spesifikasi_baru"
                                   value="{{ old('merk_spesifikasi_baru') }}"
                                   placeholder="Kosongkan jika merk/spesifikasi tetap sama"
                                   class="w-full px-4 py-2 rounded-2xl border border-[#E7CED7] bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[#E15888]">
                        </div>
                        <div>
                            <label for="tahun_pengadaan_baru" class="block text-xs font-semibold text-[#435037] mb-1">Tahun Pengadaan Baru (Opsional)</label>
                            <input type="number" id="tahun_pengadaan_baru" name="tahun_pengadaan_baru"
                                   min="1990" max="{{ date('Y') + 1 }}"
                                   value="{{ old('tahun_pengadaan_baru') }}"
                                   placeholder="Contoh: {{ date('Y') }}"
                                   class="w-full px-4 py-2 rounded-2xl border border-[#E7CED7] bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[#E15888]">
                        </div>
                    </div>
                </div>

                <div class="md:col-span-3">
                    <label for="catatan_teknisi" class="block text-xs font-semibold text-[#435037] mb-1.5">Catatan Teknisi</label>
                    <textarea id="catatan_teknisi" name="catatan_teknisi" rows="3"
                              placeholder="Catat hasil pengecekan teknis, komponen yang diganti, atau verifikasi kesiapan perangkat..."
                              class="w-full px-4 py-2.5 rounded-2xl border border-[#D4DFC4] bg-[#F8FBF3] text-sm focus:outline-none focus:ring-2 focus:ring-[#687E4E]">{{ old('catatan_teknisi', $pemeliharaan->catatan_teknisi ?? '') }}</textarea>
                </div>
            </div>
        </div>
    @endif
</div>

<div class="mt-6 pt-5 border-t border-[#F3DCE4] flex items-center justify-end gap-3">
    <a href="{{ $isEdit ? route('pemeliharaan.show', $pemeliharaan) : route('pemeliharaan.index') }}"
       class="px-5 py-2.5 rounded-full border border-[#E7CED7] text-[#5B694B] hover:bg-[#FCECF2] text-xs font-semibold transition">
        Batal
    </a>
    <button type="submit"
            class="px-5 py-2.5 rounded-full bg-[#E15888] hover:bg-[#CD4575] text-white text-xs font-semibold shadow-sm transition">
        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Log Pengecekan' }}
    </button>
</div>

@push('scripts')
<script>
    function toggleFlowHint() {
        const temuan = document.getElementById('kondisi_temuan').value;
        const req = document.getElementById('keluhan-req');
        if (req) {
            req.classList.toggle('hidden', temuan === 'Baik');
        }
        const statusEl = document.getElementById('status_penanganan');
        @if (!$isEdit)
        if (statusEl && temuan === 'Baik' && statusEl.value === 'Menunggu') {
            statusEl.value = 'Selesai';
        }
        @endif
    }

    function toggleGantiUnitFields() {
        const wrapper = document.getElementById('ganti-unit-wrapper');
        const tindakanEl = document.getElementById('tindakan');
        if (!wrapper || !tindakanEl) return;
        wrapper.classList.toggle('hidden', tindakanEl.value !== 'Ganti Unit');
    }

    document.addEventListener('DOMContentLoaded', () => {
        toggleFlowHint();
        toggleGantiUnitFields();
    });
</script>
@endpush
