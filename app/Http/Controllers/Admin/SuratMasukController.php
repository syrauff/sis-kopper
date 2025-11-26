<?php

namespace App\Http\Controllers\Admin;

use App\Models\SuratMasuk;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class SuratMasukController extends Controller
{
    /**
     * Menampilkan daftar surat masuk.
     */
    public function index()
    {
        // 1. Ambil data (terbaru dulu) dengan pagination
        $suratMasukList = SuratMasuk::latest()->paginate(10);
        
        // 2. Kirim data ke view
        return view('admin.surat-masuk.index', [
            'suratMasukList' => $suratMasukList
        ]);
    }

    /**
     * Menampilkan form untuk menambah surat baru.
     */
    public function create()
    {
        // Anda perlu membuat view ini:
        // resources/views/admin/surat-masuk/create.blade.php
        return view('admin.surat-masuk.create');
    }

    /**
     * Menyimpan surat baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi data
        $validatedData = $request->validate([
            'nomor_surat' => 'required|string|max:255',
            'nomor_agenda' => 'nullable|string|max:255',
            'tanggal_surat' => 'required|date',
            'tanggal_diterima' => 'required|date',

            'pengirim' => 'required|string|max:255',
            'alamat_pengirim' => 'nullable|string',
            'alamat_penerima' => 'nullable|string|max:255',

            'perihal' => 'required|string',
            'keterangan' => 'nullable|string',
            'hari_tanggal_acara' => 'nullable|string|max:255',
            
            'status' => 'required|string|max:50',

        ]);


        // 3. Simpan data ke database
        SuratMasuk::create($validatedData);

        // 4. Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('surat-masuk.index')
                         ->with('success', 'Surat masuk berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail satu surat.
     */
    public function show(SuratMasuk $suratMasuk)
    {
        // Anda perlu membuat view ini:
        // resources/views/admin/surat-masuk/show.blade.php
        return view('admin.surat-masuk.show', [
            'surat' => $suratMasuk
        ]);
    }

    /**
     * Menampilkan form untuk mengedit surat.
     */
    public function edit(SuratMasuk $suratMasuk)
    {
        // Anda perlu membuat view ini:
        // resources/views/admin/surat-masuk/edit.blade.php
        return view('admin.surat-masuk.edit', [
            'surat' => $suratMasuk
        ]);
    }

    /**
     * Update data surat di database.
     */
    public function update(Request $request, SuratMasuk $suratMasuk)
    {
        // 1. Validasi data
        $validatedData = $request->validate([
            'nomor_surat' => [
            'required',
            'string',
            'max:255',
            // Periksa unik, KECUALI untuk ID surat ini sendiri
            Rule::unique('surat_masuks')->ignore($suratMasuk->id),
            ],
            'nomor_agenda' => 'nullable|string|max:255',
            'tanggal_surat' => 'required|date',
            'tanggal_diterima' => 'required|date|after_or_equal:tanggal_surat',
            
            // Info Pengirim & Penerima
            'pengirim' => 'required|string|max:255',
            'alamat_pengirim' => 'nullable|string',
            'alamat_penerima' => 'nullable|string|max:255',

            // Detail Surat
            'perihal' => 'required|string',
            'keterangan' => 'nullable|string',
            'hari_tanggal_acara' => 'nullable|string|max:255',

            // File & Status
            'status' => 'required|string|in:Diterima,Pending',
        ]);

        // 2. Handle file upload (jika ada file baru)
        if ($request->hasFile('file_scan')) {
            // Hapus file lama jika ada
            if ($suratMasuk->file_scan) {
                Storage::delete($suratMasuk->file_scan);
            }
            // Simpan file baru
            $filePath = $request->file('file_scan')->store('public/surat-masuk');
            $validatedData['file_scan'] = $filePath;
        }

        // 3. Update data di database
        $suratMasuk->update($validatedData);

        // 4. Redirect
        return redirect()->route('surat-masuk.index')
                         ->with('success', 'Data surat masuk berhasil diperbarui.');
    }

    /**
     * Menghapus surat dari database.
     */
    public function destroy(SuratMasuk $suratMasuk)
    {
        // 1. Hapus file dari storage jika ada
        if ($suratMasuk->file_scan) {
            Storage::delete($suratMasuk->file_scan);
        }

        // 2. Hapus data dari database
        $suratMasuk->delete();

        // 3. Redirect
        return redirect()->route('surat-masuk.index')
                         ->with('success', 'Surat masuk berhasil dihapus.');
    }
}
