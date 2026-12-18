@php($isEdit = isset($ruangan))

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label for="kode_ruang" class="block text-xs font-semibold text-[#435037] mb-1.5">Kode Ruang <span class="text-[#D44374]">*</span></label>
        <input type="text" id="kode_ruang" name="kode_ruang" value="{{ old('kode_ruang', $ruangan->kode_ruang ?? '') }}" required
               placeholder="Contoh: L1, L2, SRV"
               class="w-full px-4 py-2.5 rounded-2xl border border-[#E7CED7] bg-[#FFFCFA] text-sm font-mono uppercase focus:outline-none focus:ring-2 focus:ring-[#E15888]">
    </div>

    <div>
        <label for="nama_ruang" class="block text-xs font-semibold text-[#435037] mb-1.5">Nama Ruangan <span class="text-[#D44374]">*</span></label>
        <input type="text" id="nama_ruang" name="nama_ruang" value="{{ old('nama_ruang', $ruangan->nama_ruang ?? '') }}" required
               placeholder="Contoh: Lab 1 (Ruang Ujian CBT 1)"
               class="w-full px-4 py-2.5 rounded-2xl border border-[#E7CED7] bg-[#FFFCFA] text-sm focus:outline-none focus:ring-2 focus:ring-[#E15888]">
    </div>

    <div>
        <label for="jumlah_meja" class="block text-xs font-semibold text-[#435037] mb-1.5">Jumlah Meja <span class="text-[#D44374]">*</span></label>
        <input type="number" id="jumlah_meja" name="jumlah_meja" min="0" max="100"
               value="{{ old('jumlah_meja', $ruangan->jumlah_meja ?? 25) }}" required
               class="w-full px-4 py-2.5 rounded-2xl border border-[#E7CED7] bg-[#FFFCFA] text-sm focus:outline-none focus:ring-2 focus:ring-[#E15888]">
        <p class="text-[11px] text-[#7D8A6D] mt-1">Isi 25 untuk ruang ujian standar (25 meja), atau 0 untuk Server Room.</p>
    </div>

    <div>
        <label for="kapasitas" class="block text-xs font-semibold text-[#435037] mb-1.5">Kapasitas Komputer / Bilik <span class="text-[#D44374]">*</span></label>
        <input type="number" id="kapasitas" name="kapasitas" min="0" max="500"
               value="{{ old('kapasitas', $ruangan->kapasitas ?? 50) }}" required
               class="w-full px-4 py-2.5 rounded-2xl border border-[#E7CED7] bg-[#FFFCFA] text-sm focus:outline-none focus:ring-2 focus:ring-[#E15888]">
        <p class="text-[11px] text-[#7D8A6D] mt-1">Isi 50 (25 meja &times; 2 bilik) atau 0 jika bukan ruang peserta ujian.</p>
    </div>

    <div class="md:col-span-2">
        <label for="keterangan" class="block text-xs font-semibold text-[#435037] mb-1.5">Keterangan Ruangan</label>
        <textarea id="keterangan" name="keterangan" rows="3"
                  placeholder="Deskripsi fungsi ruangan, layout meja/bilik, jalur listrik/jaringan, dll."
                  class="w-full px-4 py-2.5 rounded-2xl border border-[#E7CED7] bg-[#FFFCFA] text-sm focus:outline-none focus:ring-2 focus:ring-[#E15888]">{{ old('keterangan', $ruangan->keterangan ?? '') }}</textarea>
    </div>
</div>

<div class="mt-6 pt-5 border-t border-[#F3DCE4] flex items-center justify-end gap-3">
    <a href="{{ $isEdit ? route('ruangan.show', $ruangan) : route('ruangan.index') }}"
       class="px-5 py-2.5 rounded-full border border-[#E7CED7] text-[#5B694B] hover:bg-[#FCECF2] text-xs font-semibold transition">
        Batal
    </a>
    <button type="submit"
            class="px-5 py-2.5 rounded-full bg-[#E15888] hover:bg-[#CD4575] text-white text-xs font-semibold shadow-sm transition">
        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Ruangan' }}
    </button>
</div>
