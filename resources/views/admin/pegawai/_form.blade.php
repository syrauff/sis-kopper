@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div>
        <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap & Gelar</label>
        <input type="text" name="nama" id="nama" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" value="{{ old('nama', $pegawai->nama ?? '') }}" required placeholder="Contoh: Drs. Risjon K. Sunge, M.Si">
        @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    
    <div>
        <label for="nip" class="block text-sm font-medium text-gray-700 mb-1">NIP</label>
        <input type="text" name="nip" id="nip" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" value="{{ old('nip', $pegawai->nip ?? '') }}"  placeholder="Contoh: 196909241989021001">
        @error('nip') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div>
        <label for="jabatan" class="block text-sm font-medium text-gray-700 mb-1">Jabatan</label>
        <input type="text" name="jabatan" id="jabatan" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" value="{{ old('jabatan', $pegawai->jabatan ?? '') }}" placeholder="Contoh: Kepala Dinas, Pelaksana">
        @error('jabatan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="bidang" class="block text-sm font-medium text-gray-700 mb-1">Bidang / Unit Kerja</label>
        <input type="text" name="bidang" id="bidang" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" value="{{ old('bidang', $pegawai->bidang ?? '') }}" placeholder="Contoh: Sekretariat, Bidang Perdagangan">
        @error('bidang') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
</div>

<div class="flex justify-end mt-6">
    <a href="{{ route('pegawai.index') }}" class="px-4 py-2 mr-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">Batal</a>
    <button type="submit" class="px-4 py-2 text-white bg-blue-600 rounded-md hover:bg-blue-700">{{ isset($pegawai) ? 'Update' : 'Simpan' }}</button>
</div>