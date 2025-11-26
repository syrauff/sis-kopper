@extends('admin.layouts.admin')

@section('title', 'Detail Surat Masuk')
@section('page-title', 'Detail Surat Masuk')

@section('content')
    <div class="bg-white rounded-lg shadow p-6">
        
        <div class="flex justify-between items-center mb-6">
            <a href="{{ route('surat-masuk.index') }}" class="text-sm text-gray-600 hover:text-gray-800 flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Kembali
            </a>
            <div class="flex gap-2">
                <a href="{{ route('surat-masuk.edit', $surat->id) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors text-sm">
                    Edit
                </a>
                <form action="{{ route('surat-masuk.destroy', $surat->id) }}" method="POST" class="inline" onsubmit="return confirm('Anda yakin ingin menghapus surat ini?');">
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
                        <dt class="text-sm font-medium text-gray-500">Pengirim</dt>
                        <dd class="text-lg font-semibold text-gray-900">{{ $surat->pengirim }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Tanggal Surat</dt>
                        <dd class="text-lg font-semibold text-gray-900">{{ \Carbon\Carbon::parse($surat->tanggal_surat)->translatedFormat('d F Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Tanggal Diterima</dt>
                        <dd class="text-lg font-semibold text-gray-900">{{ \Carbon\Carbon::parse($surat->tanggal_diterima)->translatedFormat('d F Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="text-lg font-semibold text-gray-900">
                            <span class="px-3 py-1 text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">{{ $surat->status }}</span>
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="md:col-span-1">
                <h4 class="text-lg font-medium text-gray-900 mb-2">File Scan</h4>
                @if($surat->file_scan)
                    <div class="border border-gray-200 rounded-lg p-4">
                        @php
                            $extension = pathinfo($surat->file_scan, PATHINFO_EXTENSION);
                        @endphp

                        @if(in_array($extension, ['jpg', 'jpeg', 'png', 'gif']))
                            <img src="{{ Storage::url($surat->file_scan) }}" alt="Scan Surat" class="w-full rounded-md mb-4">
                        @elseif($extension == 'pdf')
                            <iframe src="{{ Storage::url($surat->file_scan) }}" width="100%" height="400px" class="rounded-md mb-4"></iframe>
                        @else
                            <p class="text-gray-500 mb-4">Preview tidak tersedia untuk file ini.</p>
                        @endif
                        
                        <a href="{{ Storage::url($surat->file_scan) }}" target="_blank" class="w-full text-center block bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors">
                            Download File
                        </a>
                    </div>
                @else
                    <p class="text-gray-500">Tidak ada file yang di-upload.</p>
                @endif
            </div>

            <div class="md:col-span-3 mt-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-semibold text-gray-900">Riwayat Disposisi</h3>
                    <a href="{{ route('surat-masuk.disposisi.create', $surat->id) }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 text-sm">
                        + Buat Disposisi Baru
                    </a>
                </div>

                <div class="bg-gray-50 rounded-lg p-4 space-y-4">
                    @forelse ($surat->disposisis as $disposisi)
                        <div class="bg-white border border-gray-200 rounded-lg p-4 flex justify-between items-center">
                            <div>
                                <p class="text-sm font-medium text-gray-900">
                                    Disposisi pada: 
                                    <span class="font-bold">{{ \Carbon\Carbon::parse($disposisi->tanggal_disposisi)->translatedFormat('d F Y') }}</span>
                                </p>
                                <p class="text-xs text-gray-600">
                                    Kepada: {{ implode(', ', $disposisi->diteruskan_kepada) }}
                                </p>
                                <p class="text-xs text-gray-600">
                                    Instruksi: {{ implode(', ', $disposisi->instruksi) }}
                                </p>
                            </div>
                            <div>
                                <a href="{{ route('disposisi.print', $disposisi->id) }}" target="_blank" class="bg-indigo-600 text-white px-3 py-1 rounded-md text-sm hover:bg-indigo-700">
                                    Cetak
                                </a>
                                </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500 text-center">Belum ada disposisi untuk surat ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
        
    </div>
@endsection