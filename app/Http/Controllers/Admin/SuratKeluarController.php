<?php

namespace App\Http\Controllers\Admin;

use App\Models\SuratKeluar;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class SuratKeluarController extends Controller
{
    /**
     * Menampilkan daftar surat keluar.
     */
    public function index()
    {
        $suratKeluarList = SuratKeluar::latest()->paginate(10);
        
        return view('admin.surat-keluar.index', [
            'suratKeluarList' => $suratKeluarList
        ]);
    }

    /**
     * Menampilkan form untuk membuat surat keluar.
     */
    public function create()
    {
        // Akan memanggil _form.blade.php
        return view('admin.surat-keluar.create');
    }

    /**
     * Menyimpan surat keluar baru.
     */
    public function store(Request $request)
    {
        // 1. Validasi
        $validatedData = $request->validate([
            'nomor_surat' => 'required|string|max:255',
            'tanggal_surat' => 'required|date',
            'tujuan' => 'required|string|max:255',
            'alamat_penerima' => 'required|string',
            'perihal' => 'required|string',
            'keterangan' => 'nullable|string',
            'status' => 'required|string|in:Draft,Terkirim',
        ]);


        // 3. Simpan (karena pakai $guarded, kita bisa create langsung)
        SuratKeluar::create($validatedData);

        // 4. Redirect
        return redirect()->route('surat-keluar.index')
                         ->with('success', 'Surat keluar berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail surat keluar.
     */
    public function show(SuratKeluar $suratKeluar)
    {
        return view('admin.surat-keluar.show', [
            'surat' => $suratKeluar
        ]);
    }

    /**
     * Menampilkan form untuk edit surat keluar.
     */
    public function edit(SuratKeluar $suratKeluar)
    {
        return view('admin.surat-keluar.edit', [
            'surat' => $suratKeluar
        ]);
    }

    /**
     * Update surat keluar.
     */
    public function update(Request $request, SuratKeluar $suratKeluar)
    {
        // 1. Validasi
        $validatedData = $request->validate([
            'nomor_surat' => 'required|string|max:255',
            'tanggal_surat' => 'required|date',
            'tujuan' => 'required|string|max:255',
            'alamat_penerima' => 'required|string',
            'perihal' => 'required|string',
            'keterangan' => 'nullable|string',
            'status' => 'required|string|in:Draft,Terkirim',
        ]);

        // 3. Update data
        $suratKeluar->update($validatedData);

        // 4. Redirect
        return redirect()->route('surat-keluar.index')
                         ->with('success', 'Data surat keluar berhasil diperbarui.');
    }

    /**
     * Hapus surat keluar.
     */
    public function destroy(SuratKeluar $suratKeluar)
    {
        // 1. Hapus file
        if ($suratKeluar->file_surat) {
            Storage::delete($suratKeluar->file_surat);
        }

        // 2. Hapus data
        $suratKeluar->delete();

        // 3. Redirect
        return redirect()->route('surat-keluar.index')
                         ->with('success', 'Surat keluar berhasil dihapus.');
    }
}