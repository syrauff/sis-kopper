@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    
    {{-- FORM FILTER (Disembunyikan saat Print) --}}
    <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-md overflow-hidden mb-8 no-print mt-8 pt-8">
        <div class="bg-teal-600 px-6 py-4 flex justify-between items-center">
            <h2 class="text-xl font-bold text-white">Filter Data Rekapan</h2>
            
            {{-- TOMBOL KEMBALI KE DASHBOARD --}}
            <a href="{{ route('dashboard') }}" class="text-white hover:text-gray-200 flex items-center gap-2 bg-teal-700 hover:bg-teal-800 px-3 py-1 rounded transition-colors text-sm font-semibold">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Kembali
            </a>
        </div>
        
        <form action="{{ route('rekapan.index') }}" method="GET" class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                {{-- Pilih Jenis (Opsi 'Semua' Dihapus) --}}
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Jenis Surat</label>
                    <select name="jenis_surat" class="w-full border-gray-300 rounded-md shadow-sm focus:border-teal-500 focus:ring-teal-200">
                        <option value="surat_masuk" {{ $jenis == 'surat_masuk' ? 'selected' : '' }}>Surat Masuk</option>
                        <option value="surat_keluar" {{ $jenis == 'surat_keluar' ? 'selected' : '' }}>Surat Keluar</option>
                        <option value="spt" {{ $jenis == 'spt' ? 'selected' : '' }}>SPT</option>
                        <option value="sppd" {{ $jenis == 'sppd' ? 'selected' : '' }}>SPPD</option>
                        <option value="telaah" {{ $jenis == 'telaah' ? 'selected' : '' }}>Telaah</option>
                        <option value="sk" {{ $jenis == 'sk' ? 'selected' : '' }}>Surat Keputusan</option>
                    </select>
                </div>

                {{-- Pilih Bulan --}}
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Bulan</label>
                    <select name="bulan" class="w-full border-gray-300 rounded-md shadow-sm">
                        @for ($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" {{ ($bulan ?? date('n')) == $i ? 'selected' : '' }}>
                                {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                            </option>
                        @endfor
                    </select>
                </div>

                {{-- Pilih Tahun --}}
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Tahun</label>
                    <select name="tahun" class="w-full border-gray-300 rounded-md shadow-sm">
                        @for ($y = date('Y'); $y >= date('Y') - 5; $y--)
                            <option value="{{ $y }}" {{ ($tahun ?? date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
            </div>

            <button type="submit" class="w-full bg-teal-600 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded transition-colors">
                Tampilkan Data
            </button>
        </form>
    </div>

    {{-- HASIL TABEL --}}
    @if(isset($data) && count($data) > 0)
        <div class="bg-white rounded-lg shadow-md p-6 print-area">
            
            {{-- Header Laporan --}}
            <div class="text-center mb-6">
                <h3 class="text-2xl font-bold uppercase">Rekapan {{ str_replace('_', ' ', $jenis) }}</h3>
                <p class="text-gray-600">Periode: Bulan {{ $bulan }} Tahun {{ $tahun }}</p>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex justify-end gap-3 mb-4 no-print">
                <form action="{{ route('rekapan.export') }}" method="POST" target="_blank">
                    @csrf
                    <input type="hidden" name="jenis_surat" value="{{ $jenis }}">
                    <input type="hidden" name="bulan" value="{{ $bulan }}">
                    <input type="hidden" name="tahun" value="{{ $tahun }}">
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded flex items-center gap-2">
                        Export Excel
                    </button>
                </form>

                {{-- <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded flex items-center gap-2">
                    Cetak / Print
                </button> --}}
            </div>

            {{-- Tabel Data --}}
            <div class="overflow-x-auto">
                <table class="min-w-full border-collapse border border-gray-300 text-sm">
                    <thead class="bg-gray-100 font-bold">
                        <tr>
                            <th class="border border-gray-300 px-4 py-2 text-center" width="5%">No</th>
                            
                            {{-- LOGIKA HEADER BERDASARKAN JENIS SURAT --}}
                            @if($jenis == 'surat_masuk')
                                <th class="border border-gray-300 px-4 py-2">Nomor Surat</th>
                                <th class="border border-gray-300 px-4 py-2">Tgl. Surat</th>
                                <th class="border border-gray-300 px-4 py-2">Tgl. Diterima</th>
                                <th class="border border-gray-300 px-4 py-2">Pengirim</th>
                                <th class="border border-gray-300 px-4 py-2">Perihal</th>
                            
                            @elseif($jenis == 'surat_keluar')
                                <th class="border border-gray-300 px-4 py-2">Nomor Surat</th>
                                <th class="border border-gray-300 px-4 py-2">Tgl. Surat</th>
                                <th class="border border-gray-300 px-4 py-2">Tujuan</th>
                                <th class="border border-gray-300 px-4 py-2">Perihal</th>

                            @elseif($jenis == 'sk')
                                <th class="border border-gray-300 px-4 py-2">Nomor Surat</th>
                                <th class="border border-gray-300 px-4 py-2">Tgl. Surat</th>
                                <th class="border border-gray-300 px-4 py-2">Penerima</th>
                                <th class="border border-gray-300 px-4 py-2">Perihal</th>

                            @elseif($jenis == 'sppd')
                                <th class="border border-gray-300 px-4 py-2">Nomor SPPD</th>
                                <th class="border border-gray-300 px-4 py-2">Tgl. Surat</th>
                                <th class="border border-gray-300 px-4 py-2">Tujuan</th>
                                <th class="border border-gray-300 px-4 py-2">Maksud Perjalanan</th>
                                <th class="border border-gray-300 px-4 py-2">Pegawai</th>
                                <th class="border border-gray-300 px-4 py-2">Lama</th>

                            @elseif($jenis == 'spt')
                                <th class="border border-gray-300 px-4 py-2">Nomor SPT</th>
                                <th class="border border-gray-300 px-4 py-2">Tgl. Surat</th>
                                <th class="border border-gray-300 px-4 py-2">Tujuan</th>
                                <th class="border border-gray-300 px-4 py-2">Maksud Perjalanan</th>
                                <th class="border border-gray-300 px-4 py-2">Pegawai</th>
                                <th class="border border-gray-300 px-4 py-2">Lama</th>

                            @elseif($jenis == 'telaah')
                                <th class="border border-gray-300 px-4 py-2">Nomor Surat</th>
                                <th class="border border-gray-300 px-4 py-2">Tgl. Surat</th>
                                <th class="border border-gray-300 px-4 py-2">Jenis Kegiatan</th>
                            @endif

                            <th class="border border-gray-300 px-4 py-2">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $index => $item)
                        <tr class="hover:bg-gray-50 align-top">
                            <td class="border border-gray-300 px-4 py-2 text-center">{{ $index + 1 }}</td>
                            
                            {{-- LOGIKA ISI BERDASARKAN JENIS SURAT --}}
                            
                            {{-- 1. SURAT MASUK --}}
                            @if($jenis == 'surat_masuk')
                                <td class="border border-gray-300 px-4 py-2">{{ $item->nomor_surat }}</td>
                                <td class="border border-gray-300 px-4 py-2 whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal_surat)->format('d-m-Y') }}</td>
                                <td class="border border-gray-300 px-4 py-2 whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal_diterima)->format('d-m-Y') }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $item->alamat_pengirim }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $item->perihal }}</td>
                            
                            {{-- 2. SURAT KELUAR --}}
                            @elseif($jenis == 'surat_keluar')
                                <td class="border border-gray-300 px-4 py-2">{{ $item->nomor_surat }}</td>
                                <td class="border border-gray-300 px-4 py-2 whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal_surat)->format('d-m-Y') }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $item->tujuan }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $item->perihal }}</td>

                            {{-- 3. SURAT KEPUTUSAN (SK) --}}
                            @elseif($jenis == 'sk')
                                <td class="border border-gray-300 px-4 py-2">{{ $item->nomor_surat }}</td>
                                <td class="border border-gray-300 px-4 py-2 whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal_surat)->format('d-m-Y') }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $item->penerima }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $item->perihal }}</td>

                            {{-- 4. SPPD --}}
                            @elseif($jenis == 'sppd')
                                <td class="border border-gray-300 px-4 py-2">{{ $item->nomor_sppd }}</td>
                                <td class="border border-gray-300 px-4 py-2 whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal_surat)->format('d-m-Y') }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $item->tujuan }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $item->maksud_perjalanan }}</td>
                                <td class="border border-gray-300 px-4 py-2">
                                    {{-- Asumsi relasi pegawai sudah di-load. Jika array manual, sesuaikan --}}
                                    @if(isset($item->pegawai) && $item->pegawai->count() > 0)
                                        <ul class="list-disc list-inside">
                                            @foreach($item->pegawai as $p)
                                                <li>{{ $p->nama }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="border border-gray-300 px-4 py-2">{{ $item->lama_perjalanan }}</td>

                            {{-- 5. SPT --}}
                            @elseif($jenis == 'spt')
                                <td class="border border-gray-300 px-4 py-2">{{ $item->nomor_spt }}</td>
                                <td class="border border-gray-300 px-4 py-2 whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal_surat)->format('d-m-Y') }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $item->tujuan }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $item->maksud_perjalanan }}</td>
                                <td class="border border-gray-300 px-4 py-2">
                                     @if(isset($item->pegawai) && $item->pegawai->count() > 0)
                                        <ul class="list-disc list-inside">
                                            @foreach($item->pegawai as $p)
                                                <li>{{ $p->nama }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="border border-gray-300 px-4 py-2">{{ $item->lama_perjalanan }}</td>

                            {{-- 6. TELAAH --}}
                            @elseif($jenis == 'telaah')
                                <td class="border border-gray-300 px-4 py-2">{{ $item->nomor_surat }}</td>
                                <td class="border border-gray-300 px-4 py-2 whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal_surat)->format('d-m-Y') }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $item->jenis_kegiatan }}</td>

                            @endif

                            {{-- KETERANGAN (Semua jenis punya kolom ini) --}}
                            <td class="border border-gray-300 px-4 py-2">{{ $item->keterangan ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Tanda Tangan --}}
            <div class="hidden print-signature mt-16 flex justify-end">
                <div class="text-center">
                    <p class="mb-16">Mengetahui,<br>Kepala Dinas</p>
                    <p class="font-bold underline">(Nama Kepala Dinas)</p>
                    <p>NIP. 19xxxxxxxxxx</p>
                </div>
            </div>

        </div>
    @elseif(request()->has('jenis_surat'))
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mt-4">
            <p class="text-yellow-700">Data tidak ditemukan untuk periode tersebut.</p>
        </div>
    @endif
</div>

{{-- CSS KHUSUS PRINT --}}
<style>
    @media print {
        .no-print, nav, header, footer, aside, .sidebar { 
            display: none !important; 
        }
        body { 
            -webkit-print-color-adjust: exact; 
        }
        @page { 
            margin: 2cm; 
            size: landscape; 
        }
        .print-signature {
            display: block !important;
            page-break-inside: avoid;
        }
        .container, .print-area {
            width: 100% !important;
            max-width: none !important;
            margin: 0 !important;
            padding: 0 !important;
            box-shadow: none !important;
        }
        /* Memastikan tabel border tercetak dengan jelas */
        table, th, td {
            border: 1px solid #000 !important;
        }
    }
</style>
@endsection