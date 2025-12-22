<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\SuratTelaah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;

class SuratTelaahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = SuratTelaah::query();

        // 2. Cek apakah ada filter tanggal
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal_surat', [
                $request->start_date, 
                $request->end_date
            ]);
        }

        $suratList = $query->latest()
                                ->paginate(10)
                                ->withQueryString(); 
        
        return view('admin.surat-telaah.index', [
            'suratList' => $suratList
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.surat-telaah.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nomor_surat' => 'required|string|max:255|unique:surat_telaahs',
            'tanggal_surat' => 'required|date',
            'jenis_kegiatan' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        // $tahunIni = Carbon::parse($request->tanggal_surat)->year;
        // $lastAgenda = SuratTelaah::whereYear('tanggal_surat', $tahunIni)
        //     ->max('nomor_surat');
        // $validatedData['nomor_surat'] = $lastAgenda ? $lastAgenda + 1 : 1;

        SuratTelaah::create($validatedData);

        return redirect()->route('surat-telaah.index')
                         ->with('success', 'Surat Telaah berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(SuratTelaah $suratTelaah)
    {
        return view('admin.surat-telaah.show', [
            'surat' => $suratTelaah
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SuratTelaah $suratTelaah)
    {
        return view('admin.surat-telaah.edit', [
            'surat' => $suratTelaah
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SuratTelaah $suratTelaah)
    {
        $validatedData = $request->validate([
            'nomor_surat' => 'required|string|max:255|unique:surat_telaahs',
            'tanggal_surat' => 'required|date',
            'jenis_kegiatan' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        // if ($request->filled('tanggal_surat')) {
        //     $tahunBaru = Carbon::parse($request->tanggal_surat)->year;
        //     $tahunLama = Carbon::parse($suratTelaah->tanggal_surat)->year;

        //     // 2. Cek apakah tahunnya BERBEDA
        //     if ($tahunBaru != $tahunLama) {
        //         $lastAgenda = SuratTelaah::whereYear('tanggal_surat', $tahunBaru)
        //             ->max('nomor_spt');
        //         $validatedData['nomor_spt'] = $lastAgenda ? $lastAgenda + 1 : 1;
        //     }
        // }

        $suratTelaah->update($validatedData);

        return redirect()->route('surat-telaah.index')
                         ->with('success', 'Surat Telaah berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SuratTelaah $suratTelaah)
    {
        // if ($suratTelaah->file_surat) {
        //     Storage::delete($suratTelaah->file_surat);
        // }
        $suratTelaah->delete();

        return redirect()->route('surat-telaah.index')
                         ->with('success', 'Surat Telaah berhasil dihapus.');
    }
}
