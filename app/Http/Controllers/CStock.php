<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\viewStock;
use App\Models\Product;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CStock extends Controller
{
    public function index()
    {
        $stock = viewStock::orderBy('Product_name')->get();

        //return $stock;

        return view('laporan.laporanstockbarang', [
            'stock' => $stock
        ]);
    }

    public function indexcetak(Request $r)
    {
        $stock = viewStock::orderBy('Product_name');

        if ($r->val == 'N'){
            $stock->where('Stock', '>', 0);
        }
        $stock = $stock->get();
        //return $stock;

        if ($r->val == 'N'){
            return view('laporan.laporanstockbarangcetak', [
                'stock' => $stock,
                'val'   => true
            ]);
        } else {
            return view('laporan.laporanstockbarangcetak', [
                'stock' => $stock
            ]);
        }
    }

    public function indexHistory()
    {
        $stock = viewStock::orderBy('Product_name')->get();

        //return $stock;

        return view('laporan.laporanriwayatbarang', [
            'stock' => $stock
        ]);
    }

    public function inoutbarang()
    {
        $product = Product::orderBy('Product_Name')->get();
        $cust    = Customer::all();

        return view('transaksi.inoutbarang', [
            'product' => $product,
            'cust'    => $cust,
        ]);
    }

    public function detail(Request $r){

        $datas     = [];

        if($r->customer == 0){
            $datas = DB::select(DB::raw("CALL History_Products3($r->produk)"));
        } else {
            $datas = DB::select(DB::raw("CALL History_Products_Customer($r->produk, $r->customer)"));
        }


        $startDate = new DateTime($r->awal  . ' 00:00:00');
        $endDate   = new DateTime($r->akhir . ' 23:59:59');

        foreach($datas as $key => $data){
            $now = new DateTime($data->xDate);

            if($now < $startDate || $now > $endDate){
                unset($datas[$key]);
            }
        }

        return $datas;
    }

}
