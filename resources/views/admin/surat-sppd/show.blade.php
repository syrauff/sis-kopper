@extends('admin.layouts.admin')

@section('title', 'Detail SPPD')
@section('page-title', 'Detail Surat Perintah Perjalanan Dinas')

@section('content')
    <div class="bg-white rounded-lg shadow p-6">
        
        <div class="flex justify-between items-center mb-6">
            <a href="{{ route('surat-sppd.index') }}" class="text-sm text-gray-600 hover:text-gray-800 flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Kembali
            </a>
            <div class="flex gap-2">
                <a href="{{ route('surat-sppd.edit', $surat->id) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm">
                    Edit
                </a>
                <form action="{{ route('surat-sppd.destroy', $surat->id) }}" method="POST" class="inline" onsubmit="return confirm('Anda yakin?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 text-sm">
                        Hapus
                    </button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="md:col-span-2">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">{{ $surat->maksud_perjalanan }}</h3>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-6">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Nomor SPPD</dt>
                        <dd class="text-lg font-semibold text-gray-900">{{ $surat->nomor_sppd }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Tanggal Surat</dt>
                        <dd class="text-lg font-semibold text-gray-900">{{ \Carbon\Carbon::parse($surat->tanggal_surat)->translatedFormat('d F Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Tujuan</dt>
                        <dd class="text-lg font-semibold text-gray-900">{{ $surat->tujuan }}</dd>
                    </div>
                     <div>
                        <dt class="text-sm font-medium text-gray-500">Lama Perjalanan</dt>
                        <dd class="text-lg font-semibold text-gray-900">{{ $surat->lama_perjalanan }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="text-lg font-semibold text-gray-900">
                             @if($surat->status == 'Selesai')
                                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-blue-100 text-blue-800">Selesai</span>
                            @else
                                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-gray-100 text-gray-800">Draft</span>
                            @endif
                        </dd>
                    </div>
                    <div class="md:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Pegawai yang Diperintahkan</dt>
                        <dd class="text-base text-gray-900 whitespace-pre-line">{{ $surat->pegawai_diperintahkan }}</dd>
                    </div>
                    <div class="md:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Keterangan</dt>
                        <dd class="text-base text-gray-900">{{ $surat->keterangan ?? '-' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="md:col-span-1">
                <h4 class="text-lg font-medium text-gray-900 mb-2">File SPPD</h4>
                @if($surat->file_surat)
                    <div class="border border-gray-200 rounded-lg p-4">
                        <a href="{{ Storage::url($surat->file_surat) }}" target="_blank" class="w-full text-center block bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                            Download File
                        </a>
                    </div>
                @else
                    <p class="text-gray-500">Tidak ada file yang di-upload.</p>
                @endif
            </div>
        </div>
    </div>
@endsection