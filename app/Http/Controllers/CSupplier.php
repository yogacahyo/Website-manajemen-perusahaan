<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Throwable;

class CSupplier extends Controller
{
    function index(){
        $Supplier = Supplier::all();

        return view('master.supplier', [
            'Supplier' => $Supplier
        ]);
    }

    function store(Request $r){
        $Supplier = new Supplier();

        $Supplier->CompanyName = $r->company;
        $Supplier->ContactName = $r->name;
        $Supplier->ContactTitle = $r->title;
        $Supplier->Address = $r->address;
        $Supplier->City = $r->city;
        $Supplier->Country = $r->country;
        $Supplier->PostalCode = $r->post;
        $Supplier->Phone = $r->phone;
        $Supplier->Fax = $r->fax;
        $Supplier->HomePage = $r->web;

        $Supplier->save();

        try {
            $Supplier->save();
        } catch (Throwable $e) {
            return back()->withInput()->with('error', 'Supplier gagal ditambahkan, mohon periksa ulang data yang anda tambahkan.');
        }


        return redirect('/master-supplier')->with('info', 'Supplier berhasil ditambahkan.');

    }

    function update(Request $r){
        $Supplier = Supplier::find($r->id);

        $Supplier->CompanyName = $r->company;
        $Supplier->ContactName = $r->name;
        $Supplier->ContactTitle = $r->title;
        $Supplier->Address = $r->address;
        $Supplier->City = $r->city;
        $Supplier->Country = $r->country;
        $Supplier->PostalCode = $r->post;
        $Supplier->Phone = $r->phone;
        $Supplier->Fax = $r->fax;
        $Supplier->HomePage = $r->web;

        $Supplier->save();

        try {
            $Supplier->save();
        } catch (Throwable $e) {
            return back()->withInput()->with('error', 'Supplier gagal diperbarui, mohon periksa ulang data yang anda tambahkan.');
        }


        return redirect('/master-supplier')->with('info', 'Data Supplier berhasil diperbarui.');

    }

}
