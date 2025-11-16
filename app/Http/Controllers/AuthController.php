<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Login
    public function processLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $user = User::where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            session(['user_id' => $user->id, 'role' => $user->role]);

            return redirect('/dashboard');
        }
        return back()->with('error', 'Akun tidak ada, silakan register.');
    }

    public function processRegister(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users',
            'password' => 'required|min:6',
        ]);

        User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/login');
    }

    public function checkRole()
    {
        if (Auth::check()) {

            $role = Auth::user()->role; // Ambil nilai dari kolom 'role' di tabel users

            if ($role === 'teacher') {
                // Arahkan ke dashboard guru
                return redirect()->route('teachers.profile');
            }

            elseif ($role === 'student') {
                // Arahkan ke dashboard siswa
                return redirect()->route('student.profile');
            }

        }
    }
}
