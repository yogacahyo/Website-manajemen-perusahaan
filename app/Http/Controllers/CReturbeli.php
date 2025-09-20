<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderRetur;
use App\Models\OrderReturDet;
use App\Models\Supplier;
use App\Models\viewOrder;
use App\Models\viewOrderRetur;
use Illuminate\Http\Request;

class CReturbeli extends Controller
{

    public function index(){
        $supplier = Supplier::all();
        $orders   = viewOrder::select('Price_Sales','Product_ID','Detail_ID','Order_ID','Price_Order','Order_Qty')
        ->OrderBy('OrderDate', 'DESC')
        ->get();

        /* $data = OrderRetur::select('order_retur.*', 'CompanyName', 'No_Nota')
        ->leftjoin('orders', 'orders.Order_ID', '=', 'order_retur.Order_ID')
        ->leftjoin('suppliers', 'suppliers.SupplierID', '=', 'orders.SupplierID')
        ->GroupBy('Order_ID')
        ->get(); */

        $data = viewOrderRetur::groupBy('No_Nota')->get();

        //return $data;

        return view('transaksi.returpembelian',[
            "supplier" => $supplier,
            'orders' => $orders,
            'data' => $data
        ]);

    }

    public function list(Request $r){
        $nota = Order::where('SupplierID',$r->id)->get();

        return $nota;
    }

    public function barang(Request $r){
        $nota = viewOrder::where('Order_ID',$r->id)->get();

        return $nota;
    }

    public function store(Request $r){
        //return $r->input();

        $SubTotal   = 0;
        $Diskon     = 0;
        $GrandTotal = 0;

        for($i = 0; $i < count($r->qty); $i++){
            $SubTotal   = $SubTotal   + (int)$r->order[$i]   * (int)$r->qty[$i];
            $Diskon     = $Diskon     + ((int)$r->diskon[$i] * (int)$r->qty[$i]);
            $GrandTotal = $GrandTotal + ((int)$r->order[$i]  * (int)$r->qty[$i]) - ((int)$r->diskon[$i] * (int)$r->qty[$i]);
        }

        $Order = new OrderRetur();
        $Order->EmployeeID = session('userid');
        $Order->Order_ID   = $r->nonota;
        $Order->SubTotal   = $SubTotal;
        $Order->Diskon     = $Diskon;
        $Order->GrandTotal = $GrandTotal;
        $Order->Retur_Date = $r->tanggal;
        $Order->Keterangan = $r->keteranganRetur;
        $Order->save();

        for($i = 0; $i < count($r->qty); $i++){
            if((int)$r->qty[$i] > 0){
                $det = new OrderReturDet();
                $det->Order_Retur_ID = $Order->Order_Retur_ID;
                $det->ProductID      = $r->pID[$i];
                $det->Quantity       = $r->qty[$i];
                $det->OrderPrice     = $r->order[$i];
                $det->Diskon         = $r->diskon[$i];
                $det->Total          = ((int)$r->order[$i] - (int)$r->diskon[$i]) * ((int)$r->qty[$i]);
                $det->Note           = $r->keterangan[$i];
                $det->save();
            }
        }

        return redirect('/order-returbeli')
        ->with('nota',$Order->Order_Retur_ID)
        ->with('info', 'Data retur berhasil ditambahkan.');
    }

    public function listR(Request $r){
        return viewOrderRetur::where('Order_ID', $r->id)->get();
    }

    public function invoice(Request $r){
        $order = viewOrderRetur::select('view_orders_return.*','Product_Code')
        ->join('products', 'products.Product_ID', 'Product_ID')
        ->where('Order_Retur_ID',$r->id)
        ->get();

        $supp = Supplier::find($order[0]->SupplierID);

        //return $supp;

        return view('nota_retur', [
                'data'  => $order,
                'supp'  => $supp
        ]);
    }

    public function status(Request $r){
        $data = OrderReturDet::find($r->id);
        $data->Status_Barang = $r->status;
        $data->save();

        return 'Sukses';
    }

}
