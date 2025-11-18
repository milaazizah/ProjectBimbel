<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materi;
use Illuminate\Support\Facades\Storage;


class MateriController extends Controller
{
    public function index()
    {
        $materi = Materi::latest()->get();
        return view('teachers.materi.index', compact('materi'));
    }

    public function create()
    {
        return view('teachers.materi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'file' => 'required|mimes:pdf,docx,mp4|max:20480',
        ]);

        $file = $request->file('file')->store('materi');

        Materi::create([
            'judul' => $request->judul,
            'file'  => $file
        ]);

        return redirect()->route('materi.index')->with('success', 'Materi berhasil diupload.');
    }

    public function edit($id)
    {
        $materi = Materi::findOrFail($id);
        return view('teachers.materi.edit', compact('materi'));
    }

    public function update(Request $request, $id)
    {
    $materi = Materi::findOrFail($id);
    
    $validated = $request->validate([
        'judul' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'file' => 'nullable|file|mimes:pdf,docx,pptx|max:10240', // Validasi file jika ada
    ]);
    
    // Perbarui data materi
    $materi->judul = $request->judul;
    $materi->deskripsi = $request->deskripsi;

    // Cek apakah ada file baru yang diupload
    if ($request->hasFile('file')) {
        // Hapus file lama jika ada
        if ($materi->file) {
            Storage::delete('public/materi/' . $materi->file);
        }

        // Simpan file baru
        $file = $request->file('file');
        $fileName = $file->getClientOriginalName();
        $file->storeAs('public/materi', $fileName);

        // Perbarui nama file di database
        $materi->file = $fileName;
    }

    $materi->save();

    return redirect()->route('materi.index')->with('success', 'Materi berhasil diperbarui');
}


    public function destroy($id)
    {
        Materi::findOrFail($id)->delete();
        return redirect()->route('materi.index')->with('success', 'Materi dihapus.');
    }
}