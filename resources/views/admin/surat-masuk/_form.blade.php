@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <div class="mb-4">
            <label for="nomor_agenda" class="block text-sm font-medium text-gray-700 mb-2">Nomor Agenda (Internal)</label>
            <input type="text" name="nomor_agenda" id="nomor_agenda" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500" value="{{ old('nomor_agenda', $surat->nomor_agenda ?? '') }}">
            @error('nomor_agenda')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
    <div>
        <div class="mb-4">
            <label for="nomor_surat" class="block text-sm font-medium text-gray-700 mb-2">Nomor Surat (Asli)</label>
            <input type="text" name="nomor_surat" id="nomor_surat" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500" value="{{ old('nomor_surat', $surat->nomor_surat ?? '') }}" required>
            @error('nomor_surat')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <div class="mb-4">
            <label for="pengirim" class="block text-sm font-medium text-gray-700 mb-2">Nama Pengirim</label>
            <input type="text" name="pengirim" id="pengirim" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500" value="{{ old('pengirim', $surat->pengirim ?? '') }}" required>
            @error('pengirim')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
    <div>
        <div class="mb-4">
            <label for="alamat_pengirim" class="block text-sm font-medium text-gray-700 mb-2">Alamat Pengirim</label>
            <textarea name="alamat_pengirim" id="alamat_pengirim" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500">{{ old('alamat_pengirim', $surat->alamat_pengirim ?? '') }}</textarea>
            @error('alamat_pengirim')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <div class="mb-4">
            <label for="tanggal_surat" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Surat</label>
            <input type="date" name="tanggal_surat" id="tanggal_surat" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500" value="{{ old('tanggal_surat', $surat->tanggal_surat ?? '') }}" required>
            @error('tanggal_surat')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
    <div>
        <div class="mb-4">
            <label for="tanggal_diterima" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Diterima</label>
            <input type="date" name="tanggal_diterima" id="tanggal_diterima" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500" value="{{ old('tanggal_diterima', $surat->tanggal_diterima ?? '') }}" required>
            @error('tanggal_diterima')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

<div class="mt-4">
    <label for="perihal" class="block text-sm font-medium text-gray-700 mb-2">Perihal</label>
    <textarea name="perihal" id="perihal" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500" required>{{ old('perihal', $surat->perihal ?? '') }}</textarea>
    @error('perihal')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <div class="mt-4">
            <label for="hari_tanggal_acara" class="block text-sm font-medium text-gray-700 mb-2">Hari / Tanggal Acara (Opsional)</label>
            <input type="text" name="hari_tanggal_acara" id="hari_tanggal_acara" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500" value="{{ old('hari_tanggal_acara', $surat->hari_tanggal_acara ?? '') }}" placeholder="Contoh: Senin, 10 November 2025">
            @error('hari_tanggal_acara')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
    <div>
        <div class="mt-4">
            <label for="alamat_penerima" class="block text-sm font-medium text-gray-700 mb-2">Alamat Penerima (Ditujukan kepada)</label>
            <input type="text" name="alamat_penerima" id="alamat_penerima" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500" value="{{ old('alamat_penerima', $surat->alamat_penerima ?? '') }}" placeholder="Contoh: Yth. Kepala Bagian...">
            @error('alamat_penerima')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

<div class="mt-4">
    <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-2">Keterangan (Opsional)</label>
    <textarea name="keterangan" id="keterangan" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500">{{ old('keterangan', $surat->keterangan ?? '') }}</textarea>
    @error('keterangan')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <div class="mt-4">
            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
            <select name="status" id="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500" required>
                @php
                    $selectedStatus = old('status', $surat->status ?? 'Diterima');
                @endphp
                <option value="Diterima" {{ $selectedStatus == 'Diterima' ? 'selected' : '' }}>
                    Diterima
                </option>
                <option value="Pending" {{ $selectedStatus == 'Pending' ? 'selected' : '' }}>
                    Pending
                </option>
            </select>
            @error('status')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

<div class="mt-8 flex justify-end">
    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition-colors">
        {{ isset($surat) ? 'Update Surat' : 'Simpan Surat' }}
    </button>
</div>