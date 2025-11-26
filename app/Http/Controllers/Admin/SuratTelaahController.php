<?php

namespace App\Http\Controllers\Admin;

use App\Models\SuratTelaah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;

class SuratTelaahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $suratList = SuratTelaah::latest()->paginate(10);
        return view('admin.surat-telaah.index', compact('suratList'));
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
            'status' => 'required|string|in:Draft,Selesai',
            'file_surat' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        if ($request->hasFile('file_surat')) {
            $filePath = $request->file('file_surat')->store('public/surat-telaah');
            $validatedData['file_surat'] = $filePath;
        }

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
            'nomor_surat' => [
                'required',
                'string',
                'max:255',
                Rule::unique('surat_telaahs')->ignore($suratTelaah->id),
            ],
            'tanggal_surat' => 'required|date',
            'jenis_kegiatan' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'status' => 'required|string|in:Draft,Selesai',
            // 'file_surat' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        // if ($request->hasFile('file_surat')) {
        //     if ($suratTelaah->file_surat) {
        //         Storage::delete($suratTelaah->file_surat);
        //     }
        //     $filePath = $request->file('file_surat')->store('public/surat-telaah');
        //     $validatedData['file_surat'] = $filePath;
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
