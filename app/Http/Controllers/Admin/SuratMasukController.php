<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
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
    public function index(Request $request)
    {
        $query = SuratMasuk::query();

        // 2. Cek apakah ada filter tanggal
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal_diterima', [
                $request->start_date, 
                $request->end_date
            ]);
        }

        $suratMasukList = $query->latest()
                                ->paginate(10)
                                ->withQueryString(); 
        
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
            'tanggal_surat' => 'required|date',
            'tanggal_diterima' => 'required|date',

            'alamat_pengirim' => 'nullable|string',

            'perihal' => 'required|string',
            'keterangan' => 'nullable|string',
        ]);

        $tahunIni = Carbon::parse($request->tanggal_diterima)->year;
        $lastAgenda = SuratMasuk::whereYear('tanggal_diterima', $tahunIni)
            ->max('nomor_agenda');
        $validatedData['nomor_agenda'] = $lastAgenda ? $lastAgenda + 1 : 1;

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
            'tanggal_surat' => 'required|date',
            'tanggal_diterima' => 'required|date|after_or_equal:tanggal_surat',
            'alamat_pengirim' => 'nullable|string',
            'perihal' => 'required|string',
            'keterangan' => 'nullable|string',
        ]);

        if ($request->filled('tanggal_diterima')) {
            $tahunBaru = Carbon::parse($request->tanggal_surat)->year;
            $tahunLama = Carbon::parse($suratMasuk->tanggal_surat)->year;

            // 2. Cek apakah tahunnya BERBEDA
            if ($tahunBaru != $tahunLama) {
                $lastAgenda = SuratMasuk::whereYear('tanggal_diterima', $tahunBaru)
                    ->max('nomor_agenda');
                $validatedData['nomor_agenda'] = $lastAgenda ? $lastAgenda + 1 : 1;
            }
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
