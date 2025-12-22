<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\SuratKeputusan;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class SuratKeputusanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = SuratKeputusan::query();

        // 2. Cek apakah ada filter tanggal
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal_surat', [
                $request->start_date, 
                $request->end_date
            ]);
        }

        $suratKeputusanList = $query->latest()
                                ->paginate(10)
                                ->withQueryString(); 
        
        return view('admin.surat-keputusan.index', [
            'suratKeputusanList' => $suratKeputusanList
        ]);
    }

    /**
     * Menampilkan form create.
     */
    public function create()
    {
        return view('admin.surat-keputusan.create');
    }

    /**
     * Menyimpan data baru.
     */
    public function store(Request $request)
    {
        
        $validatedData = $request->validate([
            'nomor_surat' => 'required|string|max:255|unique:surat_keputusans',
            'tanggal_surat' => 'required|date',
            'penerima' => 'required|string|max:255',
            'perihal' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        // $tahunIni = Carbon::parse($request->tanggal_surat)->year;
        // $lastAgenda = SuratKeputusan::whereYear('tanggal_surat', $tahunIni)
        //     ->max('nomor_surat');
        // $validatedData['nomor_surat'] = $lastAgenda ? $lastAgenda + 1 : 1;

        SuratKeputusan::create($validatedData);

        return redirect()->route('surat-keputusan.index')
                         ->with('success', 'Surat Keputusan berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail.
     */
    public function show(SuratKeputusan $suratKeputusan)
    {
        // Variabel $suratKeputusan otomatis di-pass sebagai 'surat'
        return view('admin.surat-keputusan.show', [
            'surat' => $suratKeputusan
        ]);
    }

    /**
     * Menampilkan form edit.
     */
    public function edit(SuratKeputusan $suratKeputusan)
    {
        return view('admin.surat-keputusan.edit', [
            'surat' => $suratKeputusan
        ]);
    }

    /**
     * Update data.
     */
    public function update(Request $request, SuratKeputusan $suratKeputusan)
    {
        $validatedData = $request->validate([
            'nomor_surat' => 'required|string|max:255|unique:surat_keputusans',
            'tanggal_surat' => 'required|date',
            'penerima' => 'required|string|max:255',
            'perihal' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        // if ($request->filled('tanggal_surat')) {
        //     $tahunBaru = Carbon::parse($request->tanggal_surat)->year;
        //     $tahunLama = Carbon::parse($suratKeputusan->tanggal_surat)->year;

        //     // 2. Cek apakah tahunnya BERBEDA
        //     if ($tahunBaru != $tahunLama) {
        //         $lastAgenda = SuratKeputusan::whereYear('tanggal_surat', $tahunBaru)
        //             ->max('nomor_surat');
        //         $validatedData['nomor_surat'] = $lastAgenda ? $lastAgenda + 1 : 1;
        //     }
        // }

        $suratKeputusan->update($validatedData);

        return redirect()->route('surat-keputusan.index')
                         ->with('success', 'Surat Keputusan berhasil diperbarui.');
    }

    /**
     * Hapus data.
     */
    public function destroy(SuratKeputusan $suratKeputusan)
    {
        if ($suratKeputusan->file_surat) {
            Storage::delete($suratKeputusan->file_surat);
        }
        $suratKeputusan->delete();

        return redirect()->route('surat-keputusan.index')
                         ->with('success', 'Surat Keputusan berhasil dihapus.');
    }
}
