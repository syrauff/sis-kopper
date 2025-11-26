@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <div class="mb-4">
            <label for="nomor_surat" class="block text-sm font-medium text-gray-700 mb-2">Nomor Surat (SK)</label>
            <input type="text" name="nomor_surat" id="nomor_surat" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-purple-500" value="{{ old('nomor_surat', $surat->nomor_surat ?? '') }}" required>
            @error('nomor_surat')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
    <div>
        <div class="mb-4">
            <label for="tanggal_surat" class="block text-sm font-medium text-gray-700 mb-2">Hari / Tanggal Ditetapkan</label>
            <input type="date" name="tanggal_surat" id="tanggal_surat" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-purple-500" value="{{ old('tanggal_surat', $surat->tanggal_surat ?? now()->toDateString()) }}" required>
            @error('tanggal_surat')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

<div class="mb-4">
    <label for="penerima" class="block text-sm font-medium text-gray-700 mb-2">Penerima SK</label>
    <input type="text" name="penerima" id="penerima" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-purple-500" value="{{ old('penerima', $surat->penerima ?? '') }}" required placeholder="Contoh: Sdr. Budi, Seluruh Manajer...">
    @error('penerima')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="mt-4">
    <label for="perihal" class="block text-sm font-medium text-gray-700 mb-2">Perihal</label>
    <input type="text" name="perihal" id="perihal" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-purple-500" value="{{ old('perihal', $surat->perihal ?? '') }}" required placeholder="Contoh: Pengangkatan Jabatan...">
    @error('perihal')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="mt-4">
    <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-2">Keterangan / Isi (Opsional)</label>
    <textarea name="keterangan" id="keterangan" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-purple-500">{{ old('keterangan', $surat->keterangan ?? '') }}</textarea>
    @error('keterangan')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    
    <div>
        <div class="mt-4">
            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
            <select name="status" id="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-purple-500" required>
                @php
                    $selectedStatus = old('status', $surat->status ?? 'Draft');
                @endphp
                <option value="Draft" {{ $selectedStatus == 'Draft' ? 'selected' : '' }}>
                    Draft
                </option>
                <option value="Ditetapkan" {{ $selectedStatus == 'Ditetapkan' ? 'selected' : '' }}>
                    Ditetapkan
                </option>
            </select>
            @error('status')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

<div class="mt-8 flex justify-end">
    <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 transition-colors">
        {{ isset($surat) ? 'Update SK' : 'Simpan SK' }}
    </button>
</div>