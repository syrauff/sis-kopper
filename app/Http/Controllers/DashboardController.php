<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\SuratSpt;
use App\Models\Disposisi;
use App\Models\SuratSppd;
use App\Models\SuratMasuk;
use App\Models\SuratKeluar;
use App\Models\SuratTelaah;
use Illuminate\Http\Request;
use App\Models\SuratKeputusan;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard dengan data.
     */
    public function index()
    {
        // === 1. DATA UNTUK STATS CARDS ===
        $totalSuratMasuk = SuratMasuk::count();
        $totalSuratKeluar = SuratKeluar::count();
        $totalDisposisi = Disposisi::count();
        $totalSpt = SuratSpt::count();
        $totalSppd = SuratSppd::count();
        $totalSk = SuratKeputusan::count();
        $totalTelaah = SuratTelaah::count();

        // === 2. DATA UNTUK AKTIVITAS TERBARU ===
        $recentSuratMasuk = SuratMasuk::with('disposisis')
                            ->latest('tanggal_diterima')
                            ->take(5)
                            ->get();

        // === 3. DATA UNTUK CHART ===
        $labels = [];
        $dataMasuk = [];
        $dataKeluar = [];
        $dataSpt = [];      // <-- BARU
        $dataSppd = [];     // <-- BARU
        $dataSk = [];       // <-- BARU
        $dataTelaah = [];   // <-- BARU

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthKey = $month->month;
            $yearKey = $month->year;
            
            $labels[] = $month->isoFormat('MMM');

            // Ambil data Surat Masuk
            $dataMasuk[] = SuratMasuk::whereYear('tanggal_diterima', $yearKey)
                                        ->whereMonth('tanggal_diterima', $monthKey)
                                        ->count();
            
            // Ambil data Surat Keluar
            $dataKeluar[] = SuratKeluar::whereYear('tanggal_surat', $yearKey)
                                        ->whereMonth('tanggal_surat', $monthKey)
                                        ->count();
            
            // Ambil data SPT (SuratSpt)
            $dataSpt[] = SuratSpt::whereYear('tanggal_surat', $yearKey)
                                    ->whereMonth('tanggal_surat', $monthKey)
                                    ->count();
                                    
            // Ambil data SPPD (SuratSppd)
            $dataSppd[] = SuratSppd::whereYear('tanggal_surat', $yearKey)
                                    ->whereMonth('tanggal_surat', $monthKey)
                                    ->count();

            // Ambil data SK (SuratKeputusan)
            $dataSk[] = SuratKeputusan::whereYear('tanggal_surat', $yearKey)
                                        ->whereMonth('tanggal_surat', $monthKey)
                                        ->count();

            // Ambil data Telaah (SuratTelaah)
            $dataTelaah[] = SuratTelaah::whereYear('tanggal_surat', $yearKey)
                                        ->whereMonth('tanggal_surat', $monthKey)
                                        ->count();
        }

        // === 4. KIRIM SEMUA DATA KE VIEW ===
        return view('admin.dashboard', compact(
            'totalSuratMasuk',
            'totalSuratKeluar',
            'totalDisposisi',
            'totalSpt',
            'totalSppd',
            'totalSk',
            'totalTelaah',
            'recentSuratMasuk',
            'labels',
            'dataMasuk',
            'dataKeluar',
            'dataSpt',      // <-- BARU
            'dataSppd',     // <-- BARU
            'dataSk',       // <-- BARU
            'dataTelaah'    // <-- BARU
        ));
    }
    
}
