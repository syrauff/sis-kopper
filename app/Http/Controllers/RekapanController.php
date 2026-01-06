<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\SuratSpt;
use App\Models\SuratSppd;
use App\Models\SuratMasuk;
use App\Models\SuratKeluar; // <--- TAMBAHAN: Import Model
use App\Models\SuratTelaah;
use Illuminate\Http\Request;
use App\Exports\RekapanExport;
use App\Models\SuratKeputusan;
use Maatwebsite\Excel\Facades\Excel;

class RekapanController extends Controller
{
    public function index(Request $request)
    {
        $data = [];
        $jenis = $request->input('jenis_surat');
        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');

        if ($jenis) {
            $data = $this->getDataSurat($jenis, $bulan, $tahun);
        }

        return view('admin.rekapan.index', compact('data', 'jenis', 'bulan', 'tahun'));
    }

    public function export(Request $request)
    {
        $jenis = $request->jenis_surat;
        $bulan = $request->bulan;
        $tahun = $request->tahun;

        $query = null;
        
        // 1. Tentukan Default Nama Kolom Tanggal
        $namaKolomTanggal = 'tanggal_surat'; // Default untuk semua surat (Keluar, SK, SPT, dll)

        // 2. Logic Query per Jenis
        if ($jenis == 'surat_masuk') {
            $query = \App\Models\SuratMasuk::query();
            
            // KHUSUS SURAT MASUK: Gunakan tanggal_diterima untuk filter
            $namaKolomTanggal = 'tanggal_diterima'; 

        } elseif ($jenis == 'surat_keluar') {
            $query = \App\Models\SuratKeluar::query();
        } elseif ($jenis == 'spt') {
            $query = \App\Models\SuratSpt::with('pegawai'); 
        } elseif ($jenis == 'sppd') {
            $query = \App\Models\SuratSppd::with('pegawai'); 
        } elseif ($jenis == 'telaah') {
            $query = \App\Models\SuratTelaah::query();
        } elseif ($jenis == 'sk') {
            $query = \App\Models\SuratKeputusan::query();
        }

        if (!$query) {
            return redirect()->back()->with('error', 'Jenis surat tidak valid');
        }

        // 3. Eksekusi Query dengan Nama Kolom Dinamis
        try {
            $data = $query->whereYear($namaKolomTanggal, $tahun)
                        ->whereMonth($namaKolomTanggal, $bulan)
                        ->get();
                        
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengambil data: ' . $e->getMessage());
        }

        if ($data->isEmpty()) {
            return redirect()->back()->with('error', 'Data kosong pada Bulan/Tahun tersebut.');
        }

        $namaFile = 'Rekapan_' . strtoupper($jenis) . '_' . $bulan . '-' . $tahun . '.xlsx';

        return Excel::download(new RekapanExport($data, $jenis), $namaFile);
    }

    private function getDataSurat($jenis, $bulan, $tahun)
    {
        switch ($jenis) {
            case 'surat_masuk':
                return SuratMasuk::whereMonth('tanggal_diterima', $bulan)->whereYear('tanggal_diterima', $tahun)->get();
            
            // --- TAMBAHAN KASE SURAT KELUAR ---
            case 'surat_keluar':
                return SuratKeluar::whereMonth('tanggal_surat', $bulan)->whereYear('tanggal_surat', $tahun)->get();
            
            case 'spt':
                return SuratSpt::whereMonth('tanggal_surat', $bulan)->whereYear('tanggal_surat', $tahun)->get();
            case 'sppd':
                return SuratSppd::whereMonth('tanggal_surat', $bulan)->whereYear('tanggal_surat', $tahun)->get();
            case 'telaah':
                return SuratTelaah::whereMonth('tanggal_surat', $bulan)->whereYear('tanggal_surat', $tahun)->get();
            case 'sk':
                return SuratKeputusan::whereMonth('tanggal_surat', $bulan)->whereYear('tanggal_surat', $tahun)->get();
            
            case 'semua':
                // Ambil data satu per satu
                $masuk = SuratMasuk::whereMonth('tanggal_diterima', $bulan)->whereYear('tanggal_diterima', $tahun)->get()->map(function($item){ $item->tipe = 'Surat Masuk'; return $item; });
                
                // --- TAMBAHAN MAP SURAT KELUAR ---
                $keluar = SuratKeluar::whereMonth('tanggal_surat', $bulan)->whereYear('tanggal_surat', $tahun)->get()->map(function($item){ $item->tipe = 'Surat Keluar'; return $item; });

                $spt = SuratSpt::whereMonth('tanggal_surat', $bulan)->whereYear('tanggal_surat', $tahun)->get()->map(function($item){ $item->tipe = 'SPT'; return $item; });
                $sppd = SuratSppd::whereMonth('tanggal_surat', $bulan)->whereYear('tanggal_surat', $tahun)->get()->map(function($item){ $item->tipe = 'SPPD'; return $item; });
                $telaah = SuratTelaah::whereMonth('tanggal_surat', $bulan)->whereYear('tanggal_surat', $tahun)->get()->map(function($item){ $item->tipe = 'Telaah'; return $item; });
                $sk = SuratKeputusan::whereMonth('tanggal_surat', $bulan)->whereYear('tanggal_surat', $tahun)->get()->map(function($item){ $item->tipe = 'SK'; return $item; });

                // Gabungkan semuanya (concat $keluar)
                return $masuk->concat($keluar)->concat($spt)->concat($sppd)->concat($telaah)->concat($sk);
            
            default:
                return collect([]);
        }
    }
}