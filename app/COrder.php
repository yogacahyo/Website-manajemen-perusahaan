<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\viewOrder;
use Illuminate\Http\Request;

class COrder extends Controller
{
    function index(){
        $orders   = viewOrder::select('Order_ID', 'No_Nota', 'CompanyName', 'USER', 'OrderDate', 'DueDatePayOrder', 'SubTotal', 'Tunai', 'Terbayar')
        ->distinct('view_orders.No_Nota')->get();
        $supplier = Supplier::all();
        $produk   = Product::all();

        return $orders;

        return view('transaksi.order', [
            'supplier' => $supplier,
            'produk' => $produk,
            'order' => $orders
        ]);
    }

    function store(Request $r){
        //return $r->input();

        $Order = new Order();

        $Order->No_Nota         = $r->nota;
        $Order->SupplierID      = $r->supplier;
        $Order->EmployeeID      = session('userid');
        $Order->OrderDate       = $r->tanggal;
        $Order->DueDatePayOrder = $r->tenggat;
        $Order->SubTotal        = $r->grandTotal;
        $Order->DiskonOrder     = $r->diskon;
        $Order->GrandTotalOrder = $r->grandTotal -  $r->diskon;
        $Order->Tunai           = $r->tunai;
        $Order->save();

        for ($i = 0; $i < count($r->id); $i++){
            $OD = new OrderDetail();

            $OD->Order_ID     = $Order->Order_ID;
            $OD->Product_ID   = $r->id[$i];
            $OD->Order_QTY    = $r->qty[$i];
            $OD->Price_Order  = $r->price[$i];
            $OD->Price_Sales  = $r->sellPrice[$i];
            $OD->Price_Sales2 = $r->hj2[$i];
            $OD->Price_Sales3 = $r->hj3[$i];

            $OD->save();

        }

        return redirect('/order')->with('info', 'Data Pembelian Berhasil Ditambahkan');
    }

    function edit(Request $r){
        $data = OrderDetail::select('products.Product_ID', 'order_details.Price_Order', 'order_details.Price_Sales', 'Order_QTY as qty')
        ->addSelect('Product_Name')
        ->join('products', 'products.Product_ID', '=', 'order_details.Product_ID')
        ->where('Order_ID', $r->id)->get();

        $order = Order::find($r->id);

        return array(
            'Order' => $order,
            'Detail' => $data
        );
    }

    function update(Request $r){

        //return $r->input();

        $Order = Order::find($r->idO);

        $Order->No_Nota         = $r->nota;
        $Order->SupplierID      = $r->supplier;
        $Order->EmployeeID      = session('userid');
        $Order->OrderDate       = $r->tanggal;
        $Order->DueDatePayOrder = $r->tenggat;
        $Order->SubTotal        = $r->grandTotal;
        $Order->DiskonOrder     = $r->diskon;
        $Order->GrandTotalOrder = $r->grandTotal -  $r->diskon;
        $Order->Tunai           = $r->tunai;
        $Order->save();

        OrderDetail::where('Order_Id', $Order->Order_ID)->delete();

        for ($i = 0; $i < count($r->id); $i++){
            $OD = new OrderDetail();

            $OD->Order_ID     = $Order->Order_ID;
            $OD->Product_ID   = $r->id[$i];
            $OD->Order_QTY    = $r->qty[$i];
            $OD->Price_Order  = $r->price[$i];
            $OD->Price_Sales  = $r->sellPrice[$i];
            $OD->Price_Sales2 = $r->hj2[$i];
            $OD->Price_Sales3 = $r->hj3[$i];

            $OD->save();

        }

        return redirect('/order')->with('info', 'Data Pembelian Berhasil Ditambahkan');

    }
}
