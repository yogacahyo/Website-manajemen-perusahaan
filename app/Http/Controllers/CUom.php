<?php

namespace App\Http\Controllers;

use App\Models\Uom;
use Illuminate\Http\Request;
use Throwable;

class CUom extends Controller
{
    function index(){
        $uom = Uom::all();

        return view('master.satuan', [
            'satuan' => $uom
        ]);
    }

    function store(Request $r){
        $uom = new Uom();

        $uom->UOM_Name = $r->nama;
        $uom->UOM_Code = $r->kode;

        try {
            $uom->save();
        } catch (Throwable $e) {
            return back()->withInput()->with('error', 'Satuan gagal ditambahkan, mohon periksa ulang data yang anda tambahkan.');
        }


        return redirect('/master-satuan')->with('info', 'Satuan berhasil ditambahkan.');

    }

    function update(Request $r){
        $uom = Uom::find($r->id);

        $uom->UOM_Name = $r->nama;
        $uom->UOM_Code = $r->kode;

        try {
            $uom->save();
        } catch (Throwable $e) {
            return back()->withInput()->with('error', 'Satuan gagal diubah, mohon periksa ulang data yang anda tambahkan.');
        }


        return redirect('/master-satuan')->with('info', 'Satuan berhasil diubah.');
    }
}
