<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class RekapanExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $data;
    protected $jenis;

    public function __construct($data, $jenis)
    {
        $this->data = $data;
        $this->jenis = $jenis;
    }

    public function collection()
    {
        return $this->data;
    }

    /**
     * TENTUKAN JUDUL KOLOM (HEADER) BERDASARKAN JENIS SURAT
     */
    public function headings(): array
    {
        $commonHeaders = ['No', 'Nomor Surat'];

        if ($this->jenis == 'surat_masuk') {
            return array_merge($commonHeaders, [
                'Tanggal Surat', 'Tanggal Diterima', 'Pengirim', 'Perihal', 'Keterangan'
            ]);
        } 
        elseif ($this->jenis == 'surat_keluar') {
            return array_merge($commonHeaders, [
                'Tanggal Surat', 'Tujuan', 'Perihal', 'Keterangan'
            ]);
        }
        elseif ($this->jenis == 'sk') {
            return array_merge($commonHeaders, [
                'Tanggal Surat', 'Penerima', 'Perihal', 'Keterangan'
            ]);
        }
        elseif ($this->jenis == 'sppd') {
            return ['No', 'Nomor SPPD', 'Tanggal Surat', 'Tujuan', 'Maksud Perjalanan', 'Pegawai Diperintahkan', 'Lama Perjalanan', 'Keterangan'];
        }
        elseif ($this->jenis == 'spt') {
            return ['No', 'Nomor SPT', 'Tanggal Surat', 'Tujuan', 'Maksud Perjalanan', 'Pegawai Diperintahkan', 'Lama Perjalanan', 'Keterangan'];
        }
        elseif ($this->jenis == 'telaah') {
            return array_merge($commonHeaders, [
                'Tanggal Surat', 'Jenis Kegiatan', 'Keterangan'
            ]);
        }

        return [];
    }

    /**
     * MAPPING DATA BARIS PER BARIS
     */
    public function map($row): array
    {
        // Hitung index manual karena map tidak menyediakan $loop->iteration
        static $index = 0;
        $index++;

        // Format Tanggal Helper
        $tglSurat = $row->tanggal_surat ? Carbon::parse($row->tanggal_surat)->format('d-m-Y') : '-';
        
        // Data Dasar
        $data = [$index]; // Kolom No

        if ($this->jenis == 'surat_masuk') {
            $tglTerima = $row->tanggal_diterima ? Carbon::parse($row->tanggal_diterima)->format('d-m-Y') : '-';
            array_push($data, 
                $row->nomor_surat,
                $tglSurat,
                $tglTerima,
                $row->alamat_pengirim,
                $row->perihal,
                $row->keterangan
            );
        } 
        elseif ($this->jenis == 'surat_keluar') {
            array_push($data, 
                $row->nomor_surat,
                $tglSurat,
                $row->tujuan,
                $row->perihal,
                $row->keterangan
            );
        }
        elseif ($this->jenis == 'sk') {
            array_push($data, 
                $row->nomor_surat,
                $tglSurat,
                $row->penerima,
                $row->perihal,
                $row->keterangan
            );
        }
        elseif ($this->jenis == 'sppd') {
            // Ambil nama pegawai dari relasi (asumsi relasi bernama 'pegawai')
            $namaPegawai = $row->pegawai->pluck('nama')->join(', ');

            array_push($data, 
                $row->nomor_sppd,
                $tglSurat,
                $row->tujuan,
                $row->maksud_perjalanan,
                $namaPegawai, // List nama pegawai dipisah koma
                $row->lama_perjalanan,
                $row->keterangan
            );
        }
        elseif ($this->jenis == 'spt') {
            $namaPegawai = $row->pegawai->pluck('nama')->join(', ');

            array_push($data, 
                $row->nomor_spt,
                $tglSurat,
                $row->tujuan,
                $row->maksud_perjalanan,
                $namaPegawai,
                $row->lama_perjalanan,
                $row->keterangan
            );
        }
        elseif ($this->jenis == 'telaah') {
            array_push($data, 
                $row->nomor_surat,
                $tglSurat,
                $row->jenis_kegiatan,
                $row->keterangan
            );
        }

        return $data;
    }

    /**
     * Styling Header (Bold)
     */
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}