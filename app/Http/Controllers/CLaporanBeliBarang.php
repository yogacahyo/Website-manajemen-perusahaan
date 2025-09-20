<?php

namespace App\Http\Controllers;

use App\Models\viewOrder;
use App\Models\ViewProduct;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CLaporanBeliBarang extends Controller {
    function index(){
        return view('laporan.belibarang', [
            'Product' => ViewProduct::get()
        ]);
    }

    function query(Request $r){
        $start = Carbon::createFromFormat('Y-m-d', $r->start)->format('Y-m-d');
        $end   = Carbon::createFromFormat('Y-m-d', $r->end  )->format('Y-m-d');
        $data  = viewOrder::select('*');

        $data->whereDate('OrderDate', '>=', $start)
        ->whereDate('OrderDate', '<=', $end)
        ->where('Product_ID', $r->produk)
        ->orderBy('OrderDate', 'DESC');

        $data = $data->get();


        return $data;
    }
}
