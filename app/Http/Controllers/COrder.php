<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ekspedisi;
use App\Models\HistoryProduct;
use App\Models\OldOrders;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Uom;
use App\Models\viewOrder;
use App\Models\ViewProduct;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Throwable;

class COrder extends Controller
{
    function index(){
        $orders    = viewOrder::select('Order_ID', 'No_Nota', 'CompanyName', 'USER', 'OrderDate', 'DueDatePayOrder', 'SubTotal', 'Tunai', 'Terbayar', 'GrandTotalNominalReturn')
                     ->distinct('view_orders.No_Nota')
                     //->whereRaw('LEFT(OrderDate, 10) = "' . Carbon::now('Asia/Jakarta')->format('Y-m-d') . '"')
                     ->get();
        $supplier  = Supplier::all();
        $produk    = Product::all();
        $Ekspedisi = Ekspedisi::all();
        $satuan    = Uom::all();
        $kategori  = Category::all();


        return view('transaksi.order', [
            'supplier'  => $supplier,
            'produk'    => $produk,
            'order'     => $orders,
            'ekspedisi' => $Ekspedisi,
            'satuan'    => $satuan,
            'kategori'  => $kategori
        ]);
    }

    function store(Request $r){
        $Diskon   = 0;

        for ($i = 0; $i < count($r->id); $i++){
            $Diskon   = $Diskon   + ($r->diskon[$i] *  $r->qty[$i]);
        }

        $shipment = $r->ongkir / count($r->id);

        $Order = new Order();
        $Order->No_Nota         = $r->nota;
        $Order->SupplierID      = $r->supplier;
        $Order->EmployeeID      = session('userid');
        $Order->OrderDate       = $r->tanggal . ' ' . Carbon::now('Asia/Jakarta')->format('H:i:s');
        $Order->DueDatePayOrder = $r->tenggat;
        $Order->SubTotal        = $r->grandTotal + $Diskon;
        $Order->DiskonOrder     = $Diskon;
        $Order->GrandTotalOrder = $r->grandTotal;
        $Order->Tunai           = $r->tunai;
        $Order->Ongkir          = $r->ongkir;
        $Order->EkspedisiId     = $r->Ekspedisi;
        $Order->save();

        for ($i = 0; $i < count($r->id); $i++){
            $OD = new OrderDetail();

            $OD->Order_ID     = $Order->Order_ID;
            $OD->Product_ID   = $r->id[$i];
            $OD->Order_QTY    = $r->qty[$i];
            $OD->Price_Order  = $r->price[$i] + ($shipment / $r->qty[$i]);
            $OD->Price_BS     = $r->price[$i];
            $OD->Price_Sales  = $r->sellPrice[$i];
            $OD->Price_Sales2 = $r->hj2[$i];
            $OD->Price_Sales3 = $r->hj3[$i];
            $OD->Diskon       = $r->diskon[$i];

            $OD->save();            
        }

        return redirect('/order')
        ->with('info', 'Data Pembelian Berhasil Ditambahkan')
        ->with('nota', $Order->Order_ID);
    }

    function update(Request $r){

        //return $r->input();

        $Diskon = 0;

        for ($i = 0; $i < count($r->id); $i++){
            $Diskon   = $Diskon   + ($r->diskon[$i] *  $r->qty[$i]);
        }

        $shipment = $r->ongkir / count($r->id);

        $Order = Order::find($r->idO);

        //return $Order;

        $Order->No_Nota         = $r->nota;
        $Order->SupplierID      = $r->supplier;
        $Order->OrderDate       = $r->tanggal . ' ' . Carbon::now('Asia/Jakarta')->format('H:i:s');
        $Order->DueDatePayOrder = $r->tenggat;
        $Order->SubTotal        = $r->grandTotal + $Diskon;
        $Order->DiskonOrder     = $Diskon;
        $Order->GrandTotalOrder = $r->grandTotal;
        $Order->Tunai           = $r->tunai;
        $Order->Ongkir          = $r->ongkir;
        $Order->EkspedisiId     = $r->Ekspedisi;
        $Order->save();

        OrderDetail::where('Order_Id', $Order->Order_ID)->delete();

        for ($i = 0; $i < count($r->id); $i++){
            $OD = new OrderDetail();

            $OD->Order_ID     = $Order->Order_ID;
            $OD->Product_ID   = $r->id[$i];
            $OD->Order_QTY    = $r->qty[$i];
            $OD->Price_Order  = $r->price[$i] + ($shipment / $r->qty[$i]);
            $OD->Price_BS     = $r->price[$i];
            $OD->Price_Sales  = $r->sellPrice[$i];
            $OD->Price_Sales2 = $r->hj2[$i];
            $OD->Price_Sales3 = $r->hj3[$i];

            $OD->save();

        }
        //

        return redirect('/order')->with('info', 'Data Pembelian Berhasil Diperbarui');

    }

    function price(Request $r){
        $data = Product::find($r->id);

        return $data;
    }

    function edit(Request $r){
        $data = OrderDetail::select('products.Product_ID', 'order_details.Price_Order', 'order_details.Price_Sales', 'Order_QTY as qty')
        ->addSelect('Product_Name', 'Price_Sales2', 'Price_Sales3', 'order_details.Diskon', 'Price_BS')
        ->join('products', 'products.Product_ID', '=', 'order_details.Product_ID')
        ->where('Order_ID', $r->id)->get();

        $order = Order::find($r->id);

        return array(
            'Order'  => $order,
            'Detail' => $data
        );
    }

    function list(Request $r){
        /* $items = OldOrders::select('view_old_order_price.*', 'Product_Name', 'Product_Code', 'Picture')
        ->addSelect('Sales_Price', 'Sales_Price2', 'Sales_Price3', 'Warehouses.GudangStock as Stock')
        ->rightJoin('products', 'products.Product_ID', '=', 'view_old_order_price.Product_ID')
        ->join('Warehouses', 'Warehouses.Product_ID', '=', 'view_old_order_price.Product_ID')
        ->where('view_old_order_price.SupplierID', $r->id)
        ->where('GudangNo', 1)
        ->get(); */
     
        $items = OldOrders::selectRaw('*')
        ->where('view_old_order_price.SupplierID', $r->id)
        ->get();

        return $items;
    }

    function invoice(Request $r){
        $order = viewOrder::select('view_orders.*','Address','Phone')
        ->join('suppliers','suppliers.SupplierID','view_orders.SupplierID')
        //->leftjoin('ekspedisis', 'ekspedisis.EkspedisiId', 'orders.EkspedisiId')
        ->where('Order_ID', $r->id)
                ->get();
        //return $order;

        //return $data;
        return view('notaorder', [
            'data'  => $order,
        ]);
    }

    function getProduct(Request $r){
        //dd($r->input());
        $key = $r->key;
        $products = OldOrders::select('view_old_order_price.*', 'Product_Name', 'Product_Code', 'Picture')
        ->addSelect('Sales_Price', 'Sales_Price2', 'Sales_Price3',)
        ->join('products', 'products.Product_ID', '=', 'view_old_order_price.Product_ID')
        ->where('view_old_order_price.SupplierID', $r->id);

        if ($key != ''){
            $products->where('Product_Code', '%'.$key.'%')
            ->orWhere('Product_Name', '%'.$key.'%');
        }

        $products = $products->get();
        $result   = array();

        foreach($products as $p){
            $result[] = array(
                'id'   => $p->Product_ID,
                'text' => $p->Product_Code . ' - ' . $p->Product_Name
            );
        }

        return response()->json($result);
    }

    function addSupplier(Request $r){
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
            return array(
                'code'    => 'Gagal!',
                'message' => $e->getMessage()
            );
        }

        return array(
            'code'    => 'Sukses!',
            'message' => 'Data Supplier Baru Berhasil Ditambahkan!',
            'data'    => Supplier::all()
        );
    }

    function addEkspedisi(Request $r){
        $ekspedisi = new Ekspedisi();
        $ekspedisi->EkspedisiNama  = $r->namaEks;
        $ekspedisi->EKspedisiKode  = $r->kodeEks;
        $ekspedisi->Jurusan        = $r->jurEks;

        $ekspedisi->save();

        return array(
            'code'    => 'Sukses!',
            'message' => 'Data Ekspedisi Baru Berhasil Ditambahkan!',
            'data'    => Ekspedisi::all()
        );
    }

    function addProduct(Request $r){
        $date   = Carbon::now('Asia/Jakarta')->format('dmYHis');

        $exist  = Product::where('Product_Code', $r->kode)->get();
        
        if (count($exist) > 0){
            return back()->withInput()->with('kodeproduk', 'Terdapat Barang Dengan Kode Produk Yang Sama : ' . $exist[0]->Product_Name);
        }

        $produk = new Product();

        $produk->Product_Name = $r->nama;
        $produk->Product_Code = $r->kode;
        $produk->Category_ID  = $r->kategori;
        $produk->UOM_ID       = $r->satuan;
        $produk->First_Price  = $r->hargaAwal;
        $produk->Order_Price  = $r->hargaBeli;
        $produk->Sales_Price  = $r->hargaJual;
        $produk->SupplierID   = $r->supplier;
        $produk->Stock_Min    = $r->stokMinimum;
        $produk->Description  = $r->deskripsi;
        $produk->Discontinued = 'n';

        if ($r->gambar) {
            $produk->Picture = 'produk/' . $r->input('gambar') . $date . '.jpg';
            $r->file('gambar')->storeAs('public/produk', $r->input('gambar') . $date . '.jpg');
        }

        try {
            $produk->save();
        } catch (Throwable $e) {
            //return back()->withInput()->with('error', 'Produk gagal ditambahkan, mohon periksa ulang data yang anda tambahkan.');
            return array(
                'code'    => 'Gagal!',
                'message' => $e->getMessage()
            );
        }

        return array(
            'code'    => 'Sukses!',
            'message' => 'Product Baru Berhasil Ditambahkan'
        );
    }
}
