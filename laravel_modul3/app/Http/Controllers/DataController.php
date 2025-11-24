<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DataController extends Controller
{
    public function form()
    {
        return view('form');
    }

    public function proses(Request $request)
    {
        $nama = $request->input('Riris');
        $umur = $request->input('19');
        $alamat = $request->input('pga');

        return view('hasil', compact('nama', 'umur', 'alamat'));
    }
}