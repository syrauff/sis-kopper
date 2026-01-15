@extends('admin.layouts.print')

@section('title', 'Cetak Lembar Disposisi - ' . $disposisi->suratMasuk->nomor_surat)

@section('content')
    @php
        // Definisikan semua opsi
        $penerimaOptions = [
            'SEKRETARIS',
            'KEPALA BIDANG KOPERASI',
            'KEPALA BIDANG UMKM',
            'KEPALA BIDANG INDUSTRI',
            'KEPALA BIDANG PERDAGANGAN',
            'KEPALA UPTD-BPSMB',
        ];
        $instruksiOptions = [
            'TELAAH/BERI PENJELASAN/SARAN',
            'PROSES LEBIH LANJUT SESUAI PERATURAN',
            'BERIKAN/LAPORAN/LAKSANAKAN',
            'KOORDINASIKAN/KONFIRMASIKAN',
            'ACC/BUAT TANGGAPAN JAWABAN',
            'KOREKSI/SEMPURNAKAN',
            'WAKILI',
            'AGENDAKAN',
            'SIAPKAN BAHAN MATERI/SAMBUTAN',
            'UMP',
            'FILE SIMPAN',
        ];
    @endphp

    <div class="flex items-center space-x-4 border-b-2 border-black pb-2">
        <div>
            <img src="{{ asset('images/logo_prov.png') }}" alt="Logo" style="width: 1.82cm;">
        </div>

        <div class="flex-1 text-center">
            <h1 class="text-lg font-bold uppercase">PEMERINTAH PROVINSI GORONTALO</h1>
            <h2 class="text-xl font-bold uppercase">DINAS KOPERASI UKM PERINDUSTRIAN DAN PERDAGANGAN</h2>
            <p class="text-sm">Jalan Tengah Desa Toto Selatan Kecamatan Kabila Kabupaten Bonebolango</p>
        </div>
    </div>

    <h3 class="border-black border text-center text-lg font-bold mt-4">LEMBAR DISPOSISI</h3>

    <table class="w-full text-sm">
        <tbody class="border border-black border-t-0">
            <tr>
                <td class="w-1/2 pl-2 border border-x-black border-y-0">
                    <div class="flex">
                        <span class="w-32">SURAT DARI</span>
                        <span>: {{ $disposisi->suratMasuk->alamat_pengirim }}</span>
                    </div>
                </td>
                <td class="w-1/2 pl-2">
                    <div class="flex">
                        <span class="w-32">DITERIMA TGL</span>
                        <span>:
                            {{ \Carbon\Carbon::parse($disposisi->suratMasuk->tanggal_diterima)->format('d-m-Y') }}</span>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="w-1/2 pl-2 border border-x-black border-y-0">
                    <div class="flex">
                        <span class="w-32">NOMOR SURAT</span>
                        <span>: {{ $disposisi->suratMasuk->nomor_surat }}</span>
                    </div>
                </td>
                <td class="w-1/2 pl-2">
                    <div class="flex">
                        <span class="w-32">NOMOR AGENDA</span>
                        <span>: {{ $disposisi->suratMasuk->nomor_agenda ?? '-' }}</span>
                    </div>
                </td>
            </tr>
            <tr class="border border-b-black border-x-black border-t-0">
                <td class="w-1/2 pl-2 border border-x-black border-y-0">
                    <div class="flex">
                        <span class="w-32">TGL SURAT</span>
                        <span>: {{ \Carbon\Carbon::parse($disposisi->suratMasuk->tanggal_surat)->format('d-m-Y') }}</span>
                    </div>
                </td>
                <td class="w-1/2 pl-2">
                    <div class="flex">
                        <span class="w-32">SIFAT SURAT</span>
                        <span>: -</span>
                    </div>
                </td>
            </tr>
            <tr>
                <td colspan="2" class="pt-2 pb-2">
                    <div class="flex">
                        <span class="w-12 font-bold">Perihal</span>
                        <span class="flex-1">: {{ $disposisi->suratMasuk->perihal }}</span>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <hr class="">
    <h4 class="font border-x-black border border-t-0 border-b-black py-1">DITERUSKAN KEPADA YTH. SDR :</h4>
    <div class="flex border-b border-b-black">

        <div class="w-1/2 pl-4 pt-2 border-l border-l-black">
            <div class="space-y-2 text-sm">
                @foreach ($penerimaOptions as $item)
                    <div class="flex items-center">
                        <div class="w-5 h-5 border border-black mr-2 flex items-center justify-center">
                            @if (in_array($item, $disposisi->diteruskan_kepada))
                                <span class="font-bold">✓</span>
                            @endif
                        </div>
                        <span>{{ $item }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="w-1/2 border border-x-black">
            <div class="space-y-2 text-sm pt-2 border-l pl-4 pb-2">
                @foreach ($instruksiOptions as $item)
                    <div class="flex items-center">
                        <div class="w-5 h-5 border border-black  mr-2 flex items-center justify-center">
                            @if (in_array($item, $disposisi->instruksi))
                                <span class="font-bold">✓</span>
                            @endif
                        </div>
                        <span>{{ $item }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="flex border border-black border-t-0">
        <div class="w-2/3 border-r border-black p-2">
            <h4 class="font-bold">C A T A T A N</h4>
            <p class="mt-2 text-sm min-h-[150px]">
                {{ $disposisi->catatan }}
            </p>
        </div>

        <div class="w-1/3 flex flex-col">

            <div class="flex-1 border-b border-black min-h-[250px]">
            </div>

            <div class="p-2">
                <div class="text-center">
                    <p>Gorontalo, {{ \Carbon\Carbon::parse($disposisi->tanggal_disposisi)->translatedFormat('d F Y') }}</p>
                    <p class="font-bold">Kepala Dinas</p>
                    <br><br>
                    <p class="font-bold underline">Drs. Risjon Sunge, M.Si.</p>
                    <p>NIP. 196909241989021001</p>
                </div>
            </div>
        </div>
    </div>
@endsection
