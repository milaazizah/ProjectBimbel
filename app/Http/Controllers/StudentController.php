<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function profile()
    {

        // Passing data $user ke view
        return view('student.profile');
    }

}
