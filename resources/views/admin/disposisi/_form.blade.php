@csrf
<div class="border border-gray-300 rounded-lg p-4 mb-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Detail Surat Masuk</h3>
    <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
        <div>
            <dt class="text-sm font-medium text-gray-500">Surat Dari</dt>
            <dd class="text-base font-semibold text-gray-900">{{ $surat->alamat_pengirim }}</dd>
        </div>
        <div>
            <dt class="text-sm font-medium text-gray-500">Nomor Surat</dt>
            <dd class="text-base font-semibold text-gray-900">{{ $surat->nomor_surat }}</dd>
        </div>
        <div>
            <dt class="text-sm font-medium text-gray-500">Tanggal Diterima</dt>
            <dd class="text-base font-semibold text-gray-900">{{ $surat->tanggal_diterima }}</dd>
        </div>
        <div>
            <dt class="text-sm font-medium text-gray-500">Tanggal Surat</dt>
            <dd class="text-base font-semibold text-gray-900">{{ $surat->tanggal_surat }}</dd>
        </div>
        <div class="md:col-span-2">
            <dt class="text-sm font-medium text-gray-500">Perihal</dt>
            <dd class="text-base font-semibold text-gray-900">{{ $surat->perihal }}</dd>
        </div>
    </dl>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Diteruskan Kepada Yth.</label>
        @error('diteruskan_kepada') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        <div class="space-y-2">
            @php $penerima = ['SEKRETARIS', 'KEPALA BIDANG KOPERASI', 'KEPALA BIDANG UMKM', 'KEPALA BIDANG INDUSTRI', 'KEPALA BIDANG PERDAGANGAN', 'KEPALA UPTD-BPSMB']; @endphp
            @foreach ($penerima as $item)
            <label class="flex items-center">
                <input type="checkbox" name="diteruskan_kepada[]" value="{{ $item }}" class="h-4 w-4 text-indigo-600 border-gray-300 rounded">
                <span class="ml-2 text-sm text-gray-700">{{ $item }}</span>
            </label>
            @endforeach
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Instruksi</label>
        @error('instruksi') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        <div class="space-y-2">
            @php $instruksi = ['TELAAH/BERI PENJELASAN/SARAN', 'PROSES LEBIH LANJUT SESUAI PERATURAN', 'BERIKAN/LAPORAN/LAKSANAKAN', 'KOORDINASIKAN/KONFIRMASIKAN', 'ACC/BUAT TANGGAPAN JAWABAN', 'KOREKSI/SEMPURNAKAN', 'WAKILI', 'AGENDAKAN', 'SIAPKAN BAHAN MATERI/SAMBUTAN', 'UMP', 'FILE SIMPAN']; @endphp
            @foreach ($instruksi as $item)
            <label class="flex items-center">
                <input type="checkbox" name="instruksi[]" value="{{ $item }}" class="h-4 w-4 text-indigo-600 border-gray-300 rounded">
                <span class="ml-2 text-sm text-gray-700">{{ $item }}</span>
            </label>
            @endforeach
        </div>
    </div>
</div>

<div class="mt-6">
    <label for="catatan" class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
    <textarea name="catatan" id="catatan" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500">{{ old('catatan') }}</textarea>
</div>

<div class="mt-4">
    <label for="tanggal_disposisi" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Disposisi</label>
    <input type="date" name="tanggal_disposisi" id="tanggal_disposisi" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500" value="{{ old('tanggal_disposisi', now()->toDateString()) }}" required>
    @error('tanggal_disposisi')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="mt-8 flex justify-end">
    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition-colors">
        Simpan Disposisi
    </button>
</div>