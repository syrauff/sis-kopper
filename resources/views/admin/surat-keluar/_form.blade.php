@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <div class="mb-4">
            <label for="nomor_surat" class="block text-sm font-medium text-gray-700 mb-2">Nomor Surat</label>
            <input type="text" name="nomor_surat" id="nomor_surat" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-green-500" value="{{ old('nomor_surat', $surat->nomor_surat ?? '') }}" required>
            @error('nomor_surat')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
    <div>
        <div class="mb-4">
            <label for="tanggal_surat" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Surat</label>
            <input type="date" name="tanggal_surat" id="tanggal_surat" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-green-500" value="{{ old('tanggal_surat', $surat->tanggal_surat ?? '') }}" required>
            @error('tanggal_surat')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <div class="mb-4">
            <label for="tujuan" class="block text-sm font-medium text-gray-700 mb-2">Tujuan (Nama Penerima/Instansi)</label>
            <input type="text" name="tujuan" id="tujuan" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-green-500" value="{{ old('tujuan', $surat->tujuan ?? '') }}" required placeholder="Contoh: Gubernur Jawa Barat">
            @error('tujuan')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
    <div>
        <div class="mb-4">
            <label for="alamat_penerima" class="block text-sm font-medium text-gray-700 mb-2">Alamat Penerima</label>
            <textarea name="alamat_penerima" id="alamat_penerima" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-green-500">{{ old('alamat_penerima', $surat->alamat_penerima ?? '') }}</textarea>
            @error('alamat_penerima')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

<div class="mt-4">
    <label for="perihal" class="block text-sm font-medium text-gray-700 mb-2">Perihal</label>
    <textarea name="perihal" id="perihal" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-green-500" required>{{ old('perihal', $surat->perihal ?? '') }}</textarea>
    @error('perihal')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="mt-4">
    <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-2">Keterangan (Opsional)</label>
    <textarea name="keterangan" id="keterangan" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-green-500">{{ old('keterangan', $surat->keterangan ?? '') }}</textarea>
    @error('keterangan')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    
    <div>
        <div class="mt-4">
            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
            <select name="status" id="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-green-500" required>
                @php
                    $selectedStatus = old('status', $surat->status ?? 'Draft');
                @endphp
                <option value="Draft" {{ $selectedStatus == 'Draft' ? 'selected' : '' }}>
                    Draft
                </option>
                <option value="Terkirim" {{ $selectedStatus == 'Terkirim' ? 'selected' : '' }}>
                    Terkirim
                </option>
            </select>
            @error('status')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

<div class="mt-8 flex justify-end">
    <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition-colors">
        {{ isset($surat) ? 'Update Surat' : 'Simpan Surat' }}
    </button>
</div>