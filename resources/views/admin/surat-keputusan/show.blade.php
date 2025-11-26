@extends('admin.layouts.admin')

@section('title', 'Detail Surat Keputusan')
@section('page-title', 'Detail Surat Keputusan')

@section('content')
    <div class="bg-white rounded-lg shadow p-6">
        
        <div class="flex justify-between items-center mb-6">
            <a href="{{ route('surat-keputusan.index') }}" class="text-sm text-gray-600 hover:text-gray-800 flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Kembali
            </a>
            <div class="flex gap-2">
                <a href="{{ route('surat-keputusan.edit', $surat->id) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm">
                    Edit
                </a>
                <form action="{{ route('surat-keputusan.destroy', $surat->id) }}" method="POST" class="inline" onsubmit="return confirm('Anda yakin?');">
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
                <h3 class="text-xl font-semibold text-gray-900 mb-4">{{ $surat->perihal }}</h3>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-6">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Nomor Surat</dt>
                        <dd class="text-lg font-semibold text-gray-900">{{ $surat->nomor_surat }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Tanggal Ditetapkan</dt>
                        <dd class="text-lg font-semibold text-gray-900">{{ \Carbon\Carbon::parse($surat->tanggal_surat)->translatedFormat('d F Y') }}</dd>
                    </div>
                    <div class="md:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Penerima</dt>
                        <dd class="text-lg font-semibold text-gray-900">{{ $surat->penerima }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="text-lg font-semibold text-gray-900">
                             @if($surat->status == 'Ditetapkan')
                                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-blue-100 text-blue-800">Ditetapkan</span>
                            @else
                                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-gray-100 text-gray-800">Draft</span>
                            @endif
                        </dd>
                    </div>
                    <div class="md:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Keterangan</dt>
                        <dd class="text-base text-gray-900">{{ $surat->keterangan ?? '-' }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
@endsection