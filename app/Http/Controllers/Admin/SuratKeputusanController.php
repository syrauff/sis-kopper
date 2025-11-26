<?php

namespace App\Http\Controllers\Admin;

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
    public function index()
    {
        $suratList = SuratKeputusan::latest()->paginate(10);
        return view('admin.surat-keputusan.index', compact('suratList'));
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
            'status' => 'required|string|in:Draft,Ditetapkan',
        ]);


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
            'nomor_surat' => [
                'required',
                'string',
                'max:255',
                Rule::unique('surat_keputusans')->ignore($suratKeputusan->id),
            ],
            'tanggal_surat' => 'required|date',
            'penerima' => 'required|string|max:255',
            'perihal' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'status' => 'required|string|in:Draft,Ditetapkan',
        ]);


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
