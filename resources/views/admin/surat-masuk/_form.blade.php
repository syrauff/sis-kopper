@csrf
<div class="bg-gray-50 p-6 rounded-lg border border-gray-200 mb-6">
    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4 border-b border-gray-200 pb-2">Informasi Surat</h3>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="nomor_surat" class="block text-sm font-medium text-gray-700 mb-1">Nomor Surat <span class="text-red-500">*</span></label>
            <input type="text" name="nomor_surat" id="nomor_surat" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all bg-white" value="{{ old('nomor_surat', $surat->nomor_surat ?? '') }}" required placeholder="Contoh: 005/UND/X/2024">
            @error('nomor_surat')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="alamat_pengirim" class="block text-sm font-medium text-gray-700 mb-1">Alamat Pengirim</label>
            <input type="text" name="alamat_pengirim" id="alamat_pengirim" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all bg-white" value="{{ old('alamat_pengirim', $surat->alamat_pengirim ?? '') }}" placeholder="Contoh: Dinas Pendidikan Prov. Gorontalo">
            @error('alamat_pengirim')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div class="bg-blue-50 p-4 rounded-lg border border-blue-100">
        <label for="tanggal_surat" class="block text-sm font-medium text-blue-800 mb-1">Tanggal Surat <span class="text-red-500">*</span></label>
        <input type="date" name="tanggal_surat" id="tanggal_surat" class="w-full px-3 py-2 border border-blue-200 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all bg-white" value="{{ old('tanggal_surat', $surat->tanggal_surat ?? '') }}" required>
        <p class="text-xs text-blue-600 mt-1">Tanggal yang tertera pada surat fisik.</p>
        @error('tanggal_surat')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="bg-green-50 p-4 rounded-lg border border-green-100">
        <label for="tanggal_diterima" class="block text-sm font-medium text-green-800 mb-1">Tanggal Diterima <span class="text-red-500">*</span></label>
        <input type="date" name="tanggal_diterima" id="tanggal_diterima" class="w-full px-3 py-2 border border-green-200 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all bg-white" value="{{ old('tanggal_diterima', $surat->tanggal_diterima ?? date('Y-m-d')) }}" required>
        <p class="text-xs text-green-600 mt-1">Tanggal surat ini diterima/dicatat di sistem.</p>
        @error('tanggal_diterima')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="space-y-6 mb-8">
    <div>
        <label for="perihal" class="block text-sm font-medium text-gray-700 mb-1">Perihal <span class="text-red-500">*</span></label>
        <input type="text" name="perihal" id="perihal" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all font-medium" value="{{ old('perihal', $surat->perihal ?? '') }}" required placeholder="Contoh: Undangan Rapat Koordinasi Anggaran">
        @error('perihal')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1">Keterangan / Ringkasan Isi</label>
        <textarea name="keterangan" id="keterangan" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all" placeholder="Tambahkan catatan tambahan jika diperlukan...">{{ old('keterangan', $surat->keterangan ?? '') }}</textarea>
        @error('keterangan')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="flex items-center justify-end mt-8 pt-6 border-t border-gray-200 gap-3">
    <a href="{{ route('surat-masuk.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
        Batal
    </a>
    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        {{ isset($surat) ? 'Simpan Perubahan' : 'Simpan Surat' }}
    </button>
</div>