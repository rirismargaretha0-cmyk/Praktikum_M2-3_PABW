<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TiketController extends Controller
{
    public function formPesan()
    {
        return view('form_tiket');
    }

    public function prosesPesan(Request $request)
    {
        $nama_pemesan = $request->input('nama_pemesan');
        $tujuan = $request->input('tujuan');
        $jumlah_tiket = (int)$request->input('jumlah_tiket');

        $harga_satuan = 0;
        
        if ($tujuan == 'Ujung Kulon Nasional Park') {
            $harga_satuan = 500000; 
        } elseif ($tujuan == 'Pulau Oar') {
            $harga_satuan = 950000;
        } elseif ($tujuan == 'Gunung Pulosari') {
            $harga_satuan = 150000;
        } else {
            $harga_satuan = 0; 
        }

        $total_bayar = $jumlah_tiket * $harga_satuan; 

        return view('hasil_tiket', compact('nama_pemesan', 'tujuan', 'jumlah_tiket', 'harga_satuan', 'total_bayar'));
    }
}