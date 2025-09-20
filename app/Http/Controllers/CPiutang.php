<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Employee;
use App\Models\viewSales;
use Illuminate\Http\Request;

class CPiutang extends Controller {
    function index(){
        return view('transaksi.daftarpiutang', [
            'salesman' => Employee::where('Title', 'Sales')->get(),
            'customer' => Customer::all()
        ]);
    }

    function search(Request $r){
        $start = $r->tanggalawal  . ' 00:00:00';
        $end   = $r->tanggalakhir . ' 23:59:59';
        $data  = viewSales::where('Tagihan', '>', 0)
                    ->whereBetween('Sales_Date', [$start, $end]);

        if($r->kota != null){
            $data->where('Kota', $r->kota);
        }

        if ($r->salesman != 'Semua'){
            $data->where('Salesman', $r->salesman);
        }

        if ($r->customer != 'Semua'){
            $data->where('CustomerID', $r->customer);
        }

        $data = $data->groupBy('Sales_ID')->get();
        return $data;
    }
}
