<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Ekspedisi;
use App\Models\Employee;
use Illuminate\Http\Request;
use Throwable;

class CCustomer extends Controller
{

    public function index()
    {
       $customer = Customer::all();
       $eks      = Ekspedisi::all();
       $sales    = Employee::where('Title', 'Sales')->get();

       return view('master.customer', [
           'customer'  => $customer,
           'ekspedisi' => $eks,
           'sales'     => $sales
       ]);
    }

    public function store(Request $r){
        //return $r->input();

        $customer = new Customer();
        $customer->CustomerStore            = $r->namatoko;
        $customer->CustomerName             = $r->cp;
        $customer->Address                  = $r->alamat;
        $customer->Kota                     = $r->kota;
        $customer->CustomerPhone            = $r->telepon;
        $customer->TermIn                   = $r->termin;
        $customer->Ekspedisi                = $r->ekspedisi;
        $customer->Plafon                   = $r->plafon;
        $customer->CustomerLimit            = $r->plafon;
        $customer->Keterangan               = $r->keterangan;
        $customer->Status_Anggota           = $r->status_anggota;
        $customer->SalesID                  = $r->sales;

        /* try {
            $customer->save();
        } catch (Throwable $e) {
            return back()->withInput()->with('error', 'customer gagal ditambahkan, mohon periksa ulang data yang anda tambahkan.');
        } */

        $customer->save();

        return redirect('/master-customer')->with('info', 'customer berhasil ditambahkan.');

    }

    public function update(Request $r){
        //return $r->input();

        $customer = Customer::find($r->id);

        $customer->CustomerStore            = $r->namatoko;
        $customer->CustomerName             = $r->cp;
        $customer->Address                  = $r->alamat;
        $customer->Kota                     = $r->kota;
        $customer->CustomerPhone            = $r->telepon;
        $customer->TermIn                   = $r->termin;
        $customer->Ekspedisi                = $r->ekspedisi;
        $customer->Plafon                   = $r->plafon;
        $customer->CustomerLimit            = $r->plafon;
        $customer->Keterangan               = $r->keterangan;
        $customer->Status_Anggota           = $r->status_anggota;
        $customer->SalesID                  = $r->sales;

        try {
            $customer->save();
        } catch (Throwable $e) {
            //return $e->getMessage();
            return back()->withInput()->with('error', 'Customer gagal diubah, mohon periksa ulang data yang anda tambahkan.');
        }


        return redirect('/master-customer')->with('info', 'Customer berhasil diubah.');
    }

    public function plafon(){
        $cust = Customer::all();

        foreach ($cust as $c){
            $customer = Customer::find($c->CustomerID);
            $customer->CustomerLimit = $customer->Plafon;
            $customer->save();
        }

        return 'Success';
    }
}
