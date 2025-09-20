<?php

namespace App\Http\Controllers;

use App\Models\StockOpname;
use App\Models\ViewProduct;
use Carbon\Carbon;
use Illuminate\Http\Request;

class COpnameSatuan extends Controller {
    function index(){
        return view('master.opnamesatuan', [
            'product' => ViewProduct::get()
        ]);
    }

    function store(Request $r){
        //return $r->input();
        $data = new StockOpname();
        $data->Product_ID      = $r->product;
        $data->Stock_System    = $r->system;
        $data->Stock_Real      = $r->real;
        $data->Order_Price     = $r->hpp;
        $data->Opname_Date     = Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s');
        $data->Keterangan      = $r->keterangan;
        $data->Approval_Status = 0;
        $data->Employee_ID     = session('userid');
        $data->save();

        $so = StockOpname::find($data->Opname_ID);
        $so->Approval_Status = 1;
        $so->Approval_Date   = Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s');
        $so->Approver        = session('userid');
        $so->save();

        return redirect('/opname-satuan')->with('info', 'Data Opname Berhasil Ditambahkan');
    }
}
