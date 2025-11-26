<?php

namespace App\Http\Controllers\Admin;

use App\Models\SuratSppd;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;

class SuratSppdController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $suratList = SuratSppd::latest()->paginate(10);
        return view('admin.surat-sppd.index', compact('suratList'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.surat-sppd.create');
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
            'pegawai_diperintahkan' => 'required|string',
            'lama_perjalanan' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'status' => 'required|string|in:Draft,Selesai',
        ]);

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
    public function edit(SuratSppd $suratSppd)
    {
        return view('admin.surat-sppd.edit', [
            'surat' => $suratSppd
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SuratSppd $suratSppd)
    {
        $validatedData = $request->validate([
            'nomor_sppd' => [
                'required',
                'string',
                'max:255',
                Rule::unique('surat_sppds')->ignore($suratSppd->id),
            ],
            'tanggal_surat' => 'required|date',
            'tujuan' => 'required|string|max:255',
            'maksud_perjalanan' => 'required|string',
            'pegawai_diperintahkan' => 'required|string',
            'lama_perjalanan' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'status' => 'required|string|in:Draft,Selesai',
        ]);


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
