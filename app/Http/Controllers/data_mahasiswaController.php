<?php

namespace App\Http\Controllers;

use App\Models\mahasiswa;
use Illuminate\Http\Request;

class data_mahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $data = mahasiswa::all();
        return view("data_mahasiswa.index", compact("data"));
    }
}
