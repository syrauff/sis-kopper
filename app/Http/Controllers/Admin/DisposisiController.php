<?php

namespace App\Http\Controllers\Admin;

use App\Models\Disposisi;
use App\Models\SuratMasuk;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DisposisiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(SuratMasuk $suratMasuk)
    {
        return view('admin.disposisi.create', [
            'surat' => $suratMasuk
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, SuratMasuk $suratMasuk)
    {
        $validatedData = $request->validate([
            'diteruskan_kepada' => 'nullable|array|min:1',
            'diteruskan_kepada.*' => 'string', // Memastikan semua item array adalah string
            'instruksi' => 'nullable|array|min:1',
            'instruksi.*' => 'string',
            'catatan' => 'nullable|string',
            'tanggal_disposisi' => 'required|date',
        ]);

        // Tambahkan surat_masuk_id dan simpan
        $validatedData['surat_masuk_id'] = $suratMasuk->id;
        
        Disposisi::create($validatedData);

        // Kembali ke halaman detail surat masuk
        return redirect()->route('surat-masuk.show', $suratMasuk->id)
                         ->with('success', 'Disposisi berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Disposisi $disposisi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Disposisi $disposisi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Disposisi $disposisi)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Disposisi $disposisi)
    {
        //
    }

    public function print(Disposisi $disposisi)
    {
        // Kita memuat relasi 'suratMasuk' agar bisa diakses di view
        $disposisi->load('suratMasuk');
        
        return view('admin.disposisi.print', [
            'disposisi' => $disposisi
        ]);
    }
}
