<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function profile()
    {

        // Passing data $user ke view
        return view('teachers.profile');
    }

    /**
     * Memproses update profil guru dengan validasi
     */
    public function updateProfile(Request $request)
    {
        // 1. VALIDASI DATA
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . Auth::id()],
            'bio' => ['nullable', 'string'],
        ], [
            // Pesan validasi kustom
            'name.required' => 'Nama wajib diisi.',
            'email.unique' => 'Email ini sudah digunakan oleh pengguna lain.',
        ]);

        // 2. PASSING DATA & UPDATE
        $user = Auth::user();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->bio = $request->bio;
        $user->save();

        // Redirect dengan pesan sukses
        return redirect()->route('teacher.profile')
                         ->with('status', 'Profil berhasil diperbarui!');
    }
}
