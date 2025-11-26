@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <div class="mb-4">
            <label for="nomor_surat" class="block text-sm font-medium text-gray-700 mb-2">Nomor Surat (Telaah)</label>
            <input type="text" name="nomor_surat" id="nomor_surat" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-emerald-500" value="{{ old('nomor_surat', $surat->nomor_surat ?? '') }}" required>
            @error('nomor_surat')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
    <div>
        <div class="mb-4">
            <label for="tanggal_surat" class="block text-sm font-medium text-gray-700 mb-2">Hari / Tanggal Surat</label>
            <input type="date" name="tanggal_surat" id="tanggal_surat" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-emerald-500" value="{{ old('tanggal_surat', $surat->tanggal_surat ?? now()->toDateString()) }}" required>
            @error('tanggal_surat')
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

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    {{-- <div>
        <div class="mt-4">
            <label for="file_surat" class="block text-sm font-medium text-gray-700 mb-2">Upload File (PDF, DOC, DOCX)</label>
            <input type="file" name="file_surat" id="file_surat" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-emerald-500">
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
            <select name="status" id="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-emerald-500" required>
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
    <button type="submit" class="bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700 transition-colors">
        {{ isset($surat) ? 'Update Telaah' : 'Simpan Telaah' }}
    </button>
</div>