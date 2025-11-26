@extends('admin.layouts.admin')

@section('title', 'Detail Surat Keluar')
@section('page-title', 'Detail Surat Keluar')

@section('content')
    <div class="bg-white rounded-lg shadow p-6">
        
        <div class="flex justify-between items-center mb-6">
            <a href="{{ route('surat-keluar.index') }}" class="text-sm text-gray-600 hover:text-gray-800 flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Kembali
            </a>
            <div class="flex gap-2">
                <a href="{{ route('surat-keluar.edit', $surat->id) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors text-sm">
                    Edit
                </a>
                <form action="{{ route('surat-keluar.destroy', $surat->id) }}" method="POST" class="inline" onsubmit="return confirm('Anda yakin ingin menghapus surat ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors text-sm">
                        Hapus
                    </button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="md:col-span-2">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">{{ $surat->perihal }}</h3>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-6">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Nomor Surat</dt>
                        <dd class="text-lg font-semibold text-gray-900">{{ $surat->nomor_surat }}</dd>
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
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="text-lg font-semibold text-gray-900">
                             @if($surat->status == 'Terkirim')
                                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-blue-100 text-blue-800">Terkirim</span>
                            @else
                                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-gray-100 text-gray-800">Draft</span>
                            @endif
                        </dd>
                    </div>
                    <div class="md:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Alamat Penerima</dt>
                        <dd class="text-base text-gray-900">{{ $surat->alamat_penerima }}</dd>
                    </div>
                    <div class="md:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Keterangan</dt>
                        <dd class="text-base text-gray-900">{{ $surat->keterangan ?? '-' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="md:col-span-1">
                <h4 class="text-lg font-medium text-gray-900 mb-2">File Surat</h4>
                @if($surat->file_surat)
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex items-center space-x-3 mb-4">
                            <svg class="w-10 h-10 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 11-2 0V4H6v12a1 1 0 11-2 0V4zm7 0a1 1 0 00-1 1v5.586l-1.293-1.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V5a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                            <div>
                                <p classText="text-sm font-medium text-gray-700">Dokumen Surat</p>
                                <p class="text-xs text-gray-500">{{ basename($surat->file_surat) }}</p>
                            </div>
                        </div>
                        <a href="{{ Storage::url($surat->file_surat) }}" target="_blank" class="w-full text-center block bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors">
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