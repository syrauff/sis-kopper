<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Pegawai;
use App\Models\SuratSpt;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;

class SuratSptController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = SuratSpt::query();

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
        
        return view('admin.surat-spt.index', [
            'suratList' => $suratList
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pegawais = Pegawai::orderBy('nama', 'asc')->get();
        
        return view('admin.surat-spt.create', compact('pegawais'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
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

        $tahunIni = Carbon::parse($request->tanggal_surat)->year;
        $lastAgenda = SuratSpt::whereYear('tanggal_surat', $tahunIni)
            ->max('nomor_spt');
        $validatedData['nomor_spt'] = $lastAgenda ? $lastAgenda + 1 : 1;

        SuratSpt::create($validatedData);

        return redirect()->route('surat-spt.index')
                         ->with('success', 'Surat Perintah Tugas (SPT) berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(SuratSpt $suratSpt)
    {
        return view('admin.surat-spt.show', [
            'surat' => $suratSpt
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $surat = SuratSpt::find($id);
        $pegawais = Pegawai::orderBy('nama', 'asc')->get();

        return view('admin.surat-spt.edit', compact('surat', 'pegawais'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SuratSpt $suratSpt)
    {
        $validatedData = $request->validate([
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

        if ($request->filled('tanggal_surat')) {
            
            // Ambil tahun dari inputan baru dan tahun dari data lama
            $tahunBaru = Carbon::parse($request->tanggal_surat)->year;
            $tahunLama = Carbon::parse($suratSpt->tanggal_surat)->year;

            // 2. Cek apakah tahunnya BERBEDA
            if ($tahunBaru != $tahunLama) {
                $lastAgenda = SuratSpt::whereYear('tanggal_surat', $tahunBaru)
                    ->max('nomor_spt');
                $validatedData['nomor_spt'] = $lastAgenda ? $lastAgenda + 1 : 1;
            }
        }

        $suratSpt->update($validatedData);

        return redirect()->route('surat-spt.index')
                         ->with('success', 'SPT berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SuratSpt $suratSpt)
    {
        $suratSpt->delete();

        return redirect()->route('surat-spt.index')
                         ->with('success', 'SPT berhasil dihapus.');
    }
}
