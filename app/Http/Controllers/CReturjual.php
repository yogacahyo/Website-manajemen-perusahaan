<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Sales;
use App\Models\SalesRetur;
use App\Models\SalesReturDet;
use App\Models\viewSales;
use App\Models\viewSalesRetur;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CReturjual extends Controller
{

    public function index(){
        $cust = Customer::all();
        $sales = viewSales::select('Order_Price','Product_ID','Sales_Details_ID','Sales_ID','Sales_Price','Sales_Qty')
        ->OrderBy('Sales_Date', 'DESC')
        ->get();

        $data = SalesRetur::select('sales_retur.*', 'CustomerStore', 'No_Nota_Sales')
        ->join('sales', 'sales.Sales_ID', '=', 'sales_retur.Sales_ID')
        ->join('customers', 'customers.CustomerID', '=', 'sales.CustomerID')
        ->groupBy('Sales_ID')
        ->get();

        return view('transaksi.returpenjualan',[
            "cust" => $cust,
            'sales' => $sales,
            'data' => $data
        ]);
    }

    public function list(Request $r){
        $nota = Sales::where('CustomerID',$r->id)->get();

        return $nota;
    }

    public function barang(Request $r){
        $nota = viewSales::where('Sales_ID',$r->id)->get();

        return $nota;
    }

    public function listReturSale(Request $r)
    {
        return viewSalesRetur::where('Sales_ID', $r->id) ->get();
    }

    public function store(Request $r)
    {
        //return $r->input();

        $SubTotal        = 0;
        $Diskon          = 0;
        $GrandTotal      = 0;
        $GrandDasarTotal = 0;

        for($i = 0; $i < count($r->qty); $i++){
            $SubTotal        = $SubTotal        + $r->sale[$i]  * $r->qty[$i];
            $Diskon          = $Diskon          + $r->diskon[$i] * $r->qty[$i];
            $GrandTotal      = $GrandTotal      + ($r->sale[$i] * $r->qty[$i]) - ($r->diskon[$i] * $r->qty[$i]);
            $GrandDasarTotal = $GrandDasarTotal + ($r->order[$i] * $r->qty[$i]) - ($r->diskon[$i] * $r->qty[$i]);
        }

        $jam = Carbon::now('Asia/Jakarta')->format('H:i:s');

        $retur = new SalesRetur();
        $retur->EmployeeID      = session('userid');
        $retur->Sales_ID        = $r->nonota;
        $retur->Retur_Date      = $r->tanggal . ' ' . $jam;
        $retur->SubTotal        = $SubTotal;
        $retur->Diskon          = $Diskon;
        $retur->GrandTotal      = $GrandTotal;
        $retur->GrandDasarTotal = $GrandDasarTotal;
        $retur->Keterangan      = $r->keteranganRetur;
        $retur->save();

        for($i = 0; $i < count($r->qty); $i++){
            if ((int) $r->qty[$i] > 0){
                $det = new SalesReturDet();
                $det->Sales_Retur_ID = $retur->Sales_Retur_ID;
                $det->ProductID      = $r->pID[$i];
                $det->Quantity       = $r->qty[$i];
                $det->SalePrice      = $r->sale[$i];
                $det->OrderPrice     = $r->order[$i];
                $det->Diskon         = $r->diskon[$i];
                $det->Total          = ((int)$r->sale[$i] - $r->diskon[$i]) * (int)$r->qty[$i];
                $det->Note           = $r->keterangan[$i];
                $det->save();
            }
        }

        return redirect('/sale-retur')
        ->with('nota', $retur->Sales_Retur_ID)
        ->with('info', 'Data retur berhasil ditambahkan.');
    }

    function invoice(Request $r){
        $data = viewSalesRetur::select('view_sales_return.*', 'Product_Code')
        ->join('products', 'products.Product_ID', 'ProductID')
        ->where('Sales_Retur_ID', $r->id)
        ->get();

        $cust = Customer::find($data[0]->CustomerID);

        return view('nota_retur_sales',[
            'data' => $data,
            'cust' => $cust
        ]);
    }

    public function status(Request $r){
        $data = SalesReturDet::find($r->id);
        $data->Status_Barang = $r->status;
        $data->save();

        return 'Sukses';
    }
}
