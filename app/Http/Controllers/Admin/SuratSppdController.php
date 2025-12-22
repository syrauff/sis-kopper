<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Pegawai;
use App\Models\SuratSppd;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;

class SuratSppdController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = SuratSppd::query();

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
        
        return view('admin.surat-sppd.index', [
            'suratList' => $suratList
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pegawais = Pegawai::orderBy('nama', 'asc')->get();

        return view('admin.surat-sppd.create', compact('pegawais'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nomor_sppd' => 'required|string|max:255|unique:surat_sppds',
            'tanggal_surat' => 'required|date',
            'tujuan' => 'required|string|max:255',
            'maksud_perjalanan' => 'required|string',
            'pegawai_diperintahkan' => 'required|array',
            'pegawai_diperintahkan.*' => 'exists:pegawais,id',
            'lama_perjalanan' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $nama_pegawai_array = Pegawai::whereIn('id', $request->pegawai_diperintahkan)
                                 ->pluck('nama')
                                 ->toArray();

        $validatedData['pegawai_diperintahkan'] = implode("\n", $nama_pegawai_array);

        // $tahunIni = Carbon::parse($request->tanggal_surat)->year;
        // $lastAgenda = SuratSppd::whereYear('tanggal_surat', $tahunIni)
        //     ->max('nomor_sppd');
        // $validatedData['nomor_sppd'] = $lastAgenda ? $lastAgenda + 1 : 1;

        SuratSppd::create($validatedData);

        return redirect()->route('surat-sppd.index')
                         ->with('success', 'Surat Perintah Perjalanan Dinas (SPPD) berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(SuratSppd $suratSppd)
    {
        return view('admin.surat-sppd.show', [
            'surat' => $suratSppd
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $surat = SuratSppd::find($id);
        $pegawais = Pegawai::orderBy('nama', 'asc')->get();

        return view('admin.surat-sppd.edit', compact('surat', 'pegawais'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SuratSppd $suratSppd)
    {
        $validatedData = $request->validate([
            'nomor_sppd' => 'required|string|max:255|unique:surat_sppds',
            'tanggal_surat' => 'required|date',
            'tujuan' => 'required|string|max:255',
            'maksud_perjalanan' => 'required|string',
            'pegawai_diperintahkan' => 'required|array',
            'pegawai_diperintahkan.*' => 'exists:pegawais,id',
            'lama_perjalanan' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $nama_pegawai_array = Pegawai::whereIn('id', $request->pegawai_diperintahkan)
                                 ->pluck('nama')
                                 ->toArray();

        $validatedData['pegawai_diperintahkan'] = implode("\n", $nama_pegawai_array);

        // if ($request->filled('tanggal_surat')) {
        //     $tahunBaru = Carbon::parse($request->tanggal_surat)->year;
        //     $tahunLama = Carbon::parse($suratSppd->tanggal_surat)->year;

        //     // 2. Cek apakah tahunnya BERBEDA
        //     if ($tahunBaru != $tahunLama) {
        //         $lastAgenda = SuratSppd::whereYear('tanggal_surat', $tahunBaru)
        //             ->max('nomor_sppd');
        //         $validatedData['nomor_sppd'] = $lastAgenda ? $lastAgenda + 1 : 1;
        //     }
        // }


        $suratSppd->update($validatedData);

        return redirect()->route('surat-sppd.index')
                         ->with('success', 'SPPD berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SuratSppd $suratSppd)
    {
        $suratSppd->delete();

        return redirect()->route('surat-sppd.index')
                         ->with('success', 'SPPD berhasil dihapus.');
    }
}
