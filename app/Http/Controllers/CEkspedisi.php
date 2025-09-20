<?php

namespace App\Http\Controllers;

use App\Models\Ekspedisi;
use Illuminate\Http\Request;

class CEkspedisi extends Controller
{

    public function index()
    {
        $ekspedisi = Ekspedisi::all();

        return view('master.ekspedisi', [
            'ekspedisi' => $ekspedisi
        ]);

    }



    public function store(Request $r)
    {
        //dd($r->input());

        $ekspedisi = new Ekspedisi();
        $ekspedisi->EkspedisiNama  = $r->namaEks ? $r->namaEks : '-' ;
        $ekspedisi->EKspedisiKode  = $r->kodeEks ? $r->kodeEks : '-' ;
        $ekspedisi->Jurusan        = $r->jurEks  ? $r->jurEks  : '-' ;

        $ekspedisi->save();
        return redirect('/master-ekspedisi')->with('info', 'ekspedisi berhasil ditambahkan.');
    }




    public function update(Request $r)
    {
        $ekspedisi = Ekspedisi::find($r->id);

        $ekspedisi->EkspedisiNama  = $r->namaEks;
        $ekspedisi->EKspedisiKode  = $r->kodeEks;
        $ekspedisi->Jurusan  = $r->jurEks;


        $ekspedisi->save();
        return redirect('/master-ekspedisi')->with('info', 'ekspedisi berhasil diubah.');

    }



}
