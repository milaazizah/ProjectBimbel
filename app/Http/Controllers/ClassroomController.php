<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    // Menampilkan daftar kelas
    public function index()
    {
        $classrooms = Classroom::all();
        return view('teachers.manajemen', compact('classrooms'));
    }

    // Menyimpan kelas baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'class_time' => 'nullable|date',
        ]);

        Classroom::create($request->all());

        return redirect()->route('teachers.manajemen')->with('success', 'Kelas berhasil ditambahkan.');
    }

    // Mengupdate kelas
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'class_time' => 'nullable|date',
        ]);

        $classroom = Classroom::findOrFail($id);
        $classroom->update($request->all());

        return redirect()->route('teachers.manajemen')->with('success', 'Kelas berhasil diperbarui.');
    }

    // Menghapus kelas
    public function destroy($id)
    {
        $classroom = Classroom::findOrFail($id);
        $classroom->delete();

        return redirect()->route('teachers.manajemen')->with('success', 'Kelas berhasil dihapus.');
    }
}
