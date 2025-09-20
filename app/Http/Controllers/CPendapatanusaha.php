<?php

namespace App\Http\Controllers;

use App\Models\PendapatanUsaha;
use App\Models\posendapatan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class CPendapatanusaha extends Controller
{

    public function index()
    {
        $beban= PendapatanUsaha::all();
        $pos = DB::select('SELECT * FROM pos_pendapatan_usaha');


        return view('master.pendapatanusaha', [
            'beban' => $beban,
            'pos' => $pos
        ]);

    }


    public function store(Request $r)
    {
        $date   = Carbon::now('Asia/Jakarta')->format('dmYHis');

        $beban= new PendapatanUsaha();
        $beban->No_Perkiraan    = $r->noperkiraan;
        $beban->Nominal         = $r->nominal;
        $beban->Note            = $r->note;
        $beban->Tanggal         = $r->tanggal;
        $beban->Jam             = $r->jam . ':00';
        $beban->EmployeeID      = session('userid');

        if ($r->picture) {
            $beban->Picture = 'pendapatan/' . $r->input('picture') . $date . '.jpg';
            $r->file('picture')->storeAs('public/pedapatan', $r->input('picture') . $date . '.jpg');
        }

        $beban->save();
        return redirect('/master-pendapatanusaha')->with('info', 'pendapatan usaha berhasil ditambahkan.');
    }

    public function update(Request $r)
    {
        $date   = Carbon::now('Asia/Jakarta')->format('dmYHis');

        $beban  = PendapatanUsaha::find($r->id);
        $beban->No_Perkiraan    = $r->noperkiraan;
        $beban->Nominal         = $r->nominal;
        $beban->Note            = $r->note;
        $beban->Tanggal         = $r->tanggal;
        $beban->Jam             = $r->jam. ':00';
        $beban->EmployeeID      = session('userid');

        if ($r->gambar) {
            $beban->Picture = 'pendapatan/' . $r->input('picture') . $date . '.jpg';
            $r->file('picture')->storeAs('public/pendapatan', $r->input('picture') . $date . '.jpg');
        }

        try {
            $beban->save();
        } catch (Throwable $e) {
            return back()->withInput()->with('error', 'Pendapatan usaha gagal diubah, mohon periksa ulang data yang anda tambahkan.');
        }

        $beban->save();
        return redirect('/master-pendapatanusaha')->with('info', 'pendapatan usaha berhasil ditambahkan.');

    }

}
