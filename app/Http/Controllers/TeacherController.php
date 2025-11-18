<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
    {
        // Passing data $user ke view
        return view('teachers.index');
    }

    public function dashboard()
    {
        return view('teachers.dashboard');
    }

    public function jadwal()
    {
        return view('teachers.jadwal');
    }

    public function nilai()
    {
        return view('teachers.nilai');
    }

    public function profil()
    {
        return view('teachers.profil');
    }

    /**
     * Memproses update profil guru dengan validasi
     */
    
}
