@csrf
<div class="bg-emerald-50 p-6 rounded-lg border border-emerald-200 mb-6">
    <h3 class="text-sm font-semibold text-emerald-800 uppercase tracking-wider mb-4 border-b border-emerald-200 pb-2">Identitas Surat Telaah</h3>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Input Tanggal Surat --}}
        <div>
            <label for="tanggal_surat" class="block text-sm font-medium text-gray-700 mb-1">Hari / Tanggal Surat <span class="text-red-500">*</span></label>
            <input type="date" name="tanggal_surat" id="tanggal_surat" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all bg-white" 
                   value="{{ old('tanggal_surat', $surat->tanggal_surat ?? now()->toDateString()) }}" required>
            @error('tanggal_surat')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Input Nomor Surat (BARU - Sesuai Validasi) --}}
        <div>
            <label for="nomor_surat" class="block text-sm font-medium text-gray-700 mb-1">Nomor Surat <span class="text-red-500">*</span></label>
            <div class="relative">
                <input type="text" name="nomor_surat" id="nomor_surat" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all bg-white" 
                       value="{{ old('nomor_surat', $surat->nomor_surat ?? '') }}" 
                       required 
                       placeholder="Contoh: 800/01/Telaah/2025">
            </div>
            @error('nomor_surat')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

<div class="mt-4">
    <label for="jenis_kegiatan" class="block text-sm font-medium text-gray-700 mb-2">Jenis Kegiatan</label>
    <input type="text" name="jenis_kegiatan" id="jenis_kegiatan" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-emerald-500" value="{{ old('jenis_kegiatan', $surat->jenis_kegiatan ?? '') }}" required>
    @error('jenis_kegiatan')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="mt-4">
    <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-2">Keterangan / Isi Telaah (Opsional)</label>
    <textarea name="keterangan" id="keterangan" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-emerald-500">{{ old('keterangan', $surat->keterangan ?? '') }}</textarea>
    @error('keterangan')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="mt-8 flex justify-end">
    <button type="submit" class="bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700 transition-colors">
        {{ isset($surat) ? 'Update Telaah' : 'Simpan Telaah' }}
    </button>
</div>