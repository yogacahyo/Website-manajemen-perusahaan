<?php

namespace App\Http\Controllers;

use App\Models\PosPendapatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CPosPendapatan extends Controller
{
    public function index()
    {
        $pos = DB::select('SELECT * FROM pos_pendapatan_usaha');

        return view('master.pospendapatan', [
            'pos' => $pos
        ]);
    }


    public function store(Request $r)
    {
        $pos = new PosPendapatan();
        $pos->kode_pendapatan = '7001.' . $r->kode;
        $pos->nama_pendapatan = $r->nama;

        $pos->save();
        return redirect('/master-pospendapatan')->with('info', 'pendapatan usaha berhasil ditambahkan.');
    }


    public function update(Request $r)
    {
        $pos = PosPendapatan::find($r->id);
        $pos->kode_pendapatan = '7001.' . $r->kode;
        $pos->nama_pendapatan = $r->nama;

        $pos->save();
        return redirect('/master-pospendapatan')->with('info', 'pendapatan usaha berhasil diperbarui.');

    }
}
