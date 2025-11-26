@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <div class="mb-4">
            <label for="nomor_sppd" class="block text-sm font-medium text-gray-700 mb-2">Nomor SPPD</label>
            <input type="text" name="nomor_sppd" id="nomor_sppd" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500" value="{{ old('nomor_sppd', $surat->nomor_sppd ?? '') }}" required>
            @error('nomor_sppd')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
    <div>
        <div class="mb-4">
            <label for="tanggal_surat" class="block text-sm font-medium text-gray-700 mb-2">Hari / Tanggal Surat</label>
            <input type="date" name="tanggal_surat" id="tanggal_surat" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500" value="{{ old('tanggal_surat', $surat->tanggal_surat ?? now()->toDateString()) }}" required>
            @error('tanggal_surat')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <div class="mb-4">
            <label for="tujuan" class="block text-sm font-medium text-gray-700 mb-2">Tujuan (Tempat)</label>
            <input type="text" name="tujuan" id="tujuan" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500" value="{{ old('tujuan', $surat->tujuan ?? '') }}" required placeholder="Contoh: Jakarta">
            @error('tujuan')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
    <div>
        <div class="mb-4">
            <label for="lama_perjalanan" class="block text-sm font-medium text-gray-700 mb-2">Lama Perjalanan</label>
            <input type="text" name="lama_perjalanan" id="lama_perjalanan" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500" value="{{ old('lama_perjalanan', $surat->lama_perjalanan ?? '') }}" required placeholder="Contoh: 3 (tiga) hari">
            @error('lama_perjalanan')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

<div class="mt-4">
    <label for="maksud_perjalanan" class="block text-sm font-medium text-gray-700 mb-2">Maksud Perjalanan / Jenis Kegiatan</label>
    <textarea name="maksud_perjalanan" id="maksud_perjalanan" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500" required>{{ old('maksud_perjalanan', $surat->maksud_perjalanan ?? '') }}</textarea>
    @error('maksud_perjalanan')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="mt-4">
    <label for="pegawai_diperintahkan" class="block text-sm font-medium text-gray-700 mb-2">Pegawai yang Diperintahkan</label>
    <textarea name="pegawai_diperintahkan" id="pegawai_diperintahkan" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500" required placeholder="Satu nama per baris...">{{ old('pegawai_diperintahkan', $surat->pegawai_diperintahkan ?? '') }}</textarea>
    @error('pegawai_diperintahkan')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="mt-4">
    <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-2">Keterangan (Opsional)</label>
    <textarea name="keterangan" id="keterangan" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500">{{ old('keterangan', $surat->keterangan ?? '') }}</textarea>
    @error('keterangan')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    {{-- <div>
        <div class="mt-4">
            <label for="file_surat" class="block text-sm font-medium text-gray-700 mb-2">Upload File (PDF, DOC, DOCX)</label>
            <input type="file" name="file_surat" id="file_surat" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500">
            @error('file_surat')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
            
            @if(isset($surat) && $surat->file_surat)
                <p class="text-xs text-gray-500 mt-1">File saat ini: 
                    <a href="{{ Storage::url($surat->file_surat) }}" target="_blank" class="text-indigo-600 hover:underline">{{ basename($surat->file_surat) }}</a>
                </p>
            @endif
        </div>
    </div> --}}
    
    <div>
        <div class="mt-4">
            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
            <select name="status" id="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500" required>
                @php
                    $selectedStatus = old('status', $surat->status ?? 'Draft');
                @endphp
                <option value="Draft" {{ $selectedStatus == 'Draft' ? 'selected' : '' }}>
                    Draft
                </option>
                <option value="Selesai" {{ $selectedStatus == 'Selesai' ? 'selected' : '' }}>
                    Selesai
                </option>
            </select>
            @error('status')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

<div class="mt-8 flex justify-end">
    <button type="submit" class="bg-orange-600 text-white px-6 py-2 rounded-lg hover:bg-orange-700 transition-colors">
        {{ isset($surat) ? 'Update SPPD' : 'Simpan SPPD' }}
    </button>
</div>