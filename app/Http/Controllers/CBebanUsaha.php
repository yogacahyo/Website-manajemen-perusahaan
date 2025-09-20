<?php

namespace App\Http\Controllers;

use App\Models\BebanUsaha;
use App\Models\PosBebanUsaha;
use Illuminate\Http\Request;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CBebanUsaha extends Controller
{

    public function index()
    {
        $beban = BebanUsaha::all();
        $pos = DB::select('SELECT * FROM pos_beban_usaha');

        //return $pos;

        return view('master.beban', [
            'beban' => $beban,
            'pos' => $pos
        ]);

    }


    public function store(Request $r)
    {
        $date   = Carbon::now('Asia/Jakarta')->format('dmYHis');

        $beban = new BebanUsaha();
        $beban->No_Perkiraan    = $r->noperkiraan;
        $beban->Nominal         = $r->nominal;
        $beban->Note            = $r->note;
        $beban->Tanggal         = $r->tanggal;
        $beban->Jam             = $r->jam . ':00';
        $beban->EmployeeID      = session('userid');

        if ($r->picture) {
            $beban->Picture = 'beban/' . $r->input('picture') . $date . '.jpg';
            $r->file('picture')->storeAs('public/beban', $r->input('picture') . $date . '.jpg');
        }

        $beban->save();
        return redirect('/master-beban')->with('info', 'beban usaha berhasil ditambahkan.');
    }



    public function update(Request $r)
    {
        $date   = Carbon::now('Asia/Jakarta')->format('dmYHis');

        $beban = BebanUsaha::find($r->id);
        $beban->No_Perkiraan    = $r->noperkiraan;
        $beban->Nominal         = $r->nominal;
        $beban->Note            = $r->note;
        $beban->Tanggal         = $r->tanggal;
        $beban->Jam             = $r->jam . ':00';
        $beban->EmployeeID      = session('userid');

        if ($r->gambar) {
            $beban->Picture = 'beban/' . $r->input('picture') . $date . '.jpg';
            $r->file('picture')->storeAs('public/beban', $r->input('picture') . $date . '.jpg');
        }

        $beban->save();
        return redirect('/master-beban')->with('info', 'beban usaha berhasil diperbarui.');

    }



}
