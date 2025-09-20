<?php

namespace App\Http\Controllers;

use App\Models\PosBebanUsaha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CPosBebanUsaha extends Controller
{
    public function index()
    {
        $pos = DB::select('SELECT * FROM pos_beban_usaha');

        return view('master.posbebanusaha', [
            'pos' => $pos
        ]);
    }


    public function store(Request $r)
    {
        $pos = new PosBebanUsaha();
        $pos->kode_beban = "6001." . $r->kode;
        $pos->nama_beban = $r->nama;

        $pos->save();
        return redirect('/master-posbebanusaha')->with('info', 'beban usaha berhasil ditambahkan.');
    }


    public function update(Request $r)
    {
        $pos = PosBebanUsaha::find($r->id);
        $pos->kode_beban = "6001." . $r->kode;
        $pos->nama_beban = $r->nama;

        $pos->save();
        return redirect('/master-posbebanusaha')->with('info', 'beban usaha berhasil diedit.');

    }
}
