@csrf

{{-- BAGIAN 1: IDENTITAS SURAT (Wrapper Green) --}}
<div class="bg-green-50 p-6 rounded-lg border border-green-200 mb-6">
    <h3 class="text-sm font-semibold text-green-800 uppercase tracking-wider mb-4 border-b border-green-200 pb-2">Identitas Surat</h3>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Input Tanggal Surat --}}
        <div>
            <label for="tanggal_surat" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Surat <span class="text-red-500">*</span></label>
            <input type="date" name="tanggal_surat" id="tanggal_surat" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all bg-white" 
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
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all bg-white" 
                       value="{{ old('nomor_surat', $surat->nomor_surat ?? '') }}" 
                       required 
                       placeholder="Contoh: 005/123/Umum/2025">
            </div>
            @error('nomor_surat')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

{{-- BAGIAN 2: DETAIL SURAT --}}
<div class="mb-4">
    <label for="tujuan" class="block text-sm font-medium text-gray-700 mb-2">Tujuan (Nama Penerima/Instansi) <span class="text-red-500">*</span></label>
    <input type="text" name="tujuan" id="tujuan" 
           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all" 
           value="{{ old('tujuan', $surat->tujuan ?? '') }}" 
           required placeholder="Contoh: Gubernur Jawa Barat">
    @error('tujuan')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label for="perihal" class="block text-sm font-medium text-gray-700 mb-2">Perihal <span class="text-red-500">*</span></label>
    <textarea name="perihal" id="perihal" rows="3" 
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all shadow-sm" 
              required placeholder="Tuliskan pokok isi surat...">{{ old('perihal', $surat->perihal ?? '') }}</textarea>
    @error('perihal')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="mb-8">
    <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-2">Keterangan (Opsional)</label>
    <textarea name="keterangan" id="keterangan" rows="2" 
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all shadow-sm">{{ old('keterangan', $surat->keterangan ?? '') }}</textarea>
    @error('keterangan')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>

{{-- TOMBOL AKSI --}}
<div class="flex items-center justify-end border-t border-gray-200 pt-6 gap-3">
    <a href="#" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors">
        Batal
    </a>
    <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors">
        {{ isset($surat) ? 'Update Surat' : 'Simpan Surat' }}
    </button>
</div>