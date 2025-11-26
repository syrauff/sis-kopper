<?php

namespace App\Http\Controllers\Admin;

use App\Models\SuratSpt;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;

class SuratSptController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $suratList = SuratSpt::latest()->paginate(10);
        return view('admin.surat-spt.index', compact('suratList'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.surat-spt.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nomor_spt' => 'required|string|max:255|unique:surat_spts',
            'tanggal_surat' => 'required|date',
            'tujuan' => 'required|string|max:255',
            'maksud_perjalanan' => 'required|string',
            'pegawai_diperintahkan' => 'required|string',
            'lama_perjalanan' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'status' => 'required|string|in:Draft,Selesai',
        ]);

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
    public function edit(SuratSpt $suratSpt)
    {
        return view('admin.surat-spt.edit', [
            'surat' => $suratSpt
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SuratSpt $suratSpt)
    {
        $validatedData = $request->validate([
            'nomor_spt' => [
                'required',
                'string',
                'max:255',
                Rule::unique('surat_spts')->ignore($suratSpt->id),
            ],
            'tanggal_surat' => 'required|date',
            'tujuan' => 'required|string|max:255',
            'maksud_perjalanan' => 'required|string',
            'pegawai_diperintahkan' => 'required|string',
            'lama_perjalanan' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'status' => 'required|string|in:Draft,Selesai',
        ]);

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
