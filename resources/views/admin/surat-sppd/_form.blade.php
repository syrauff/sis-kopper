@csrf
<div class="bg-orange-50 p-6 rounded-lg border border-orange-200 mb-6">
    <h3 class="text-sm font-semibold text-orange-800 uppercase tracking-wider mb-4 border-b border-orange-200 pb-2">Identitas Surat</h3>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="tanggal_surat" class="block text-sm font-medium text-gray-700 mb-1">Hari / Tanggal Surat <span class="text-red-500">*</span></label>
            <input type="date" name="tanggal_surat" id="tanggal_surat" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all bg-white" value="{{ old('tanggal_surat', $surat->tanggal_surat ?? now()->toDateString()) }}" required>
            @error('tanggal_surat')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div></div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div>
        <label for="tujuan" class="block text-sm font-medium text-gray-700 mb-1">Tujuan (Tempat) <span class="text-red-500">*</span></label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </div>
            <input type="text" name="tujuan" id="tujuan" class="pl-10 w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all" value="{{ old('tujuan', $surat->tujuan ?? '') }}" required placeholder="Contoh: Jakarta">
        </div>
        @error('tujuan')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="lama_perjalanan" class="block text-sm font-medium text-gray-700 mb-1">Lama Perjalanan <span class="text-red-500">*</span></label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <input type="text" name="lama_perjalanan" id="lama_perjalanan" class="pl-10 w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all" value="{{ old('lama_perjalanan', $surat->lama_perjalanan ?? '') }}" required placeholder="Contoh: 3 (tiga) hari">
        </div>
        @error('lama_perjalanan')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="space-y-6 mb-8 border-t border-gray-200 pt-6">
    <div>
        <label for="maksud_perjalanan" class="block text-sm font-medium text-gray-700 mb-1">Maksud Perjalanan / Jenis Kegiatan <span class="text-red-500">*</span></label>
        <textarea name="maksud_perjalanan" id="maksud_perjalanan" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm" required placeholder="Jelaskan tujuan tugas...">{{ old('maksud_perjalanan', $surat->maksud_perjalanan ?? '') }}</textarea>
        @error('maksud_perjalanan')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="pegawai_diperintahkan" class="block text-sm font-medium text-gray-700 mb-1">Pegawai yang Diperintahkan <span class="text-red-500">*</span></label>
        <div class="bg-gray-50 rounded-md p-3 border border-gray-200">
            <textarea name="pegawai_diperintahkan" id="pegawai_diperintahkan" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all" required placeholder="Tuliskan satu nama per baris...">{{ old('pegawai_diperintahkan', $surat->pegawai_diperintahkan ?? '') }}</textarea>
            <div class="mt-2 flex items-start text-xs text-gray-500">
                <svg class="h-4 w-4 mr-1 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>Tips: Gunakan baris baru (Enter) untuk memisahkan nama pegawai.</span>
            </div>
        </div>
        @error('pegawai_diperintahkan')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1">Keterangan (Opsional)</label>
        <textarea name="keterangan" id="keterangan" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm">{{ old('keterangan', $surat->keterangan ?? '') }}</textarea>
        @error('keterangan')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="flex items-center justify-end mt-8 pt-6 border-t border-gray-200 gap-3">
    <a href="{{ route('surat-sppd.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-colors">
        Batal
    </a>
    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-orange-600 hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-colors">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        {{ isset($surat) ? 'Simpan Perubahan' : 'Simpan SPPD' }}
    </button>
</div>