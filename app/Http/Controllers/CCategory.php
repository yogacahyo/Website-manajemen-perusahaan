<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ViewProduct;
use Illuminate\Http\Request;
use Throwable;

class CCategory extends Controller
{
    function index(){
        $kategori = Category::all();

        return view('master.kategori', [
            'kategori' => $kategori
        ]);
    }

    function store(Request $r){

        $kategori = new Category();

        $kategori->Category_Name = $r->nama;
        $kategori->Description   = $r->deskripsi;

        try {
            $kategori->save();
        } catch (Throwable $e) {
            return back()->withInput()->with('error', 'Kategori gagal ditambahkan, mohon periksa ulang data yang anda tambahkan.');
        }


        return redirect('/master-kategori')->with('info', 'Kategori berhasil ditambahkan.');

    }

    function update(Request $r){
        $kategori = Category::find($r->id);

        $kategori->Category_Name = $r->nama;
        $kategori->Description   = $r->deskripsi;

        try {
            $kategori->save();
        } catch (Throwable $e) {
            return back()->withInput()->with('error', 'Kategori gagal diubah, mohon periksa ulang data yang anda tambahkan.');
        }


        return redirect('/master-kategori')->with('info', 'Kategori berhasil diubah.');
    }

    function visible($id){
        return ViewProduct::all();
    }
}
