<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Employee;
use App\Models\Migrasi;
use App\Models\Product;
use App\Models\StockOpname;
use App\Models\Supplier;
use App\Models\Uom;
use App\Models\ViewProduct;
use App\Models\viewStock;
use App\Models\Warehouse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class CProduct extends Controller
{
    function fstock(Request $r)
    {
        //return $r->input();

        for ($i = 0; $i < count($r->id); $i++) {
            $prod = Product::find($r->id[$i]);
            $prod->First_Stock = $r->jumlah[$i];
            $prod->Order_Price = $r->hpp[$i];
            $prod->save();
        }

        return redirect('/master-produk')->with('info', 'Stok Awal Berhasil Ditambahkan.');
    }

    function index(Request $r){
        //Data Table Produk Join Table UOM(Satuan) dan Table Kategorii

        if ($r->ajax()) {
            $produk = Product::select('products.*', 'UOM_Code', 'categories.Category_Name', 'suppliers.CompanyName', 'view_products.Stock as stock')
                ->leftjoin('uom', 'products.UOM_ID', '=', 'uom.UOM_ID')
                ->leftjoin('categories', 'products.Category_ID', 'categories.Category_ID')
                ->join('suppliers', 'suppliers.SupplierID', 'products.SupplierID')
                ->join('view_products', 'view_products.Product_Id', 'products.Product_ID')
                ->orderBy('Discontinued', 'ASC')
                ->get();
            return DataTables::of($produk)->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = '<a class="btn-sm shadow" onclick="update('. $row->Product_ID .')"><i class="fa fa-edit text-success" data-toggle="tooltip" data-placement="top" title="Edit"></i></a>';
                    return $btn;
                })
                ->addColumn('image', function($row){
                    $img = '<td><img src="'.  url('storage/' . $row->Picture) .'" alt="Foto Produk" class="img img-fluid zoom" style="max-width:25px">';
                    return $img;
                })
                ->rawColumns(['action', 'image'])
                ->make(true);
        }
        

        $sAwal = ViewProduct::all();

        //Data Satuan Untuk Dropdown (select)
        $satuan = Uom::all();

        //Data Kategori Untuk Dropdown (select)
        $kategori = Category::all();

        //Data Supplier Untuk Dropdown (select)
        $supplier = Supplier::all();

        return view('master.produk', [
            'satuan'   => $satuan,
            'kategori' => $kategori,
            'supplier' => $supplier,
            'sAwal'    => $sAwal
        ]);
    }

    function store(Request $r)
    {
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
            return back()->withInput()->with('error', $e->getMessage());
        }


        return redirect('/master-produk')->with('info', 'Produk berhasil ditambahkan.');
    }

    function edit(Request $r){
        return Product::select('products.*', 'UOM_Code', 'categories.Category_Name', 'suppliers.CompanyName', 'view_products.Stock as stock')
        ->leftjoin('uom', 'products.UOM_ID', '=', 'uom.UOM_ID')
        ->leftjoin('categories', 'products.Category_ID', 'categories.Category_ID')
        ->join('suppliers', 'suppliers.SupplierID', 'products.SupplierID')
        ->join('view_products', 'view_products.Product_Id', 'products.Product_ID')
        ->where('products.Product_ID', $r->id)
        ->orderBy('Discontinued', 'ASC')
        ->first();
    }

    function update(Request $r)
    {
        $date   = Carbon::now('Asia/Jakarta')->format('dmYHis');

        $produk = Product::find($r->id);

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

        if ($r->gambar) {
            $produk->Picture = 'produk/' . $r->input('gambar') . $date . '.jpg';
            $r->file('gambar')->storeAs('public/produk', $r->input('gambar') . $date . '.jpg');
        }

        try {
            $produk->save();
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage())->withInput();
            return back()->with('error', 'Produk gagal diperbarui, mohon periksa ulang data yang anda ubah.')->withInput();
        }

        return redirect('/master-produk')->with('info', 'Produk berhasil diperbarui.');
    }

    function visible($id)
    {
        $product = Product::find($id);
        $product->Discontinued == 'n' ? $product->Discontinued = 'y' : $product->Discontinued = 'n';

        try {
            $product->save();
        } catch (Throwable $e) {
            return back()->with('error', 'Produk gagal diskontinu.');
        }

        return redirect('/master-produk')->with('info', 'Produk telah diperbarui.');
    }

    function migrasi()
    {
        $product = Product::all();
        $pegawai = Employee::where('Title', 'Operasional')->get();
        $migrasi = Migrasi::select('migrasi.*', 'EmployeeName', 'Product_Name')
            ->join('products', 'products.Product_ID', '=', 'migrasi.Product_ID')
            ->join('employees', 'employees.EmployeeID', '=', 'migrasi.Employee_ID')
            ->get();
        //->toSql();

        //return $migrasi;

        return view('master/migrasi', [
            'prod' => $product,
            'emps' => $pegawai,
            'migs' => $migrasi
        ]);
    }

    function stock(Request $r)
    {
        $data = Warehouse::where('Product_ID', $r->Barang)
            ->where('GudangName', $r->Gudang)
            ->first();

        if ($data === NULL) {
            return array('GudangStock' => 0);
        } else {
            return $data;
        }
    }

    function mstore(Request $r)
    {

        if ($r->gudang == 'Gudang Utama') {
            $O = 'Gudang Utama';
            $D = 'Gudang ke-2';
        } else {
            $D = 'Gudang Utama';
            $O = 'Gudang ke-2';
        }

        Warehouse::where('Product_ID', $r->produk)
            ->where('GudangName', $O)
            ->update(['GudangStock' => DB::raw('GudangStock-' . $r->qty)]);

        //        $WM->GudangStock = $WM->GudangStock - $r->qty;
        //        $WM->save();

        Warehouse::where('Product_ID', $r->produk)
            ->where('GudangName', $D)
            ->update(['GudangStock' => DB::raw('GudangStock+' . $r->qty)]);

        //        $WP->GudangStock = $WM->GudangStock + $r->qty;
        //        $WP->save();


        $migrasi = new Migrasi();
        $migrasi->Product_ID     = $r->produk;
        $migrasi->Quantity       = $r->qty;
        $migrasi->Employee_ID    = $r->kurir;
        $migrasi->Admin          = session('userid');
        $migrasi->OriginWH       = $O;
        $migrasi->DestinationWH  = $D;
        $migrasi->save();

        return redirect('/migrasi')->with('info', 'Migrasi Produk Berhasil dilakukan.');
    }

    function opname(){
        $prod = ViewProduct::orderBy('Product_name', 'ASC')->get();
        $data = StockOpname::select('stock_opname.*', 'EmployeeName as Name')
        ->join('employees', 'employees.EmployeeID', '=', 'Employee_ID')
        ->GroupBy('Opname_Date')->get();

        return view('master.opname', [
            'prod' => $prod,
            'data' => $data
        ]);
    }

    function storeopname(Request $r){
        //return $r->input();
        $tgl = Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s');
        for($i = 0; $i < count($r->product); $i++){
            $data = new StockOpname();
            $data->Product_ID      = $r->product[$i];
            $data->Stock_System    = $r->qtyS[$i];
            $data->Stock_Real      = $r->qtyR[$i];
            $data->Order_Price     = str_replace(".","",$r->order[$i]);
            $data->Opname_Date     = $tgl;
            $data->Keterangan      = $r->keterangan[$i];
            $data->Approval_Status = 0;
            $data->Employee_ID     = session('userid');
            $data->save();
        }

        return redirect('/opname')->with('info', 'Data Stock Opname Berhasil Ditambahkan');

    }

    function approveopname(Request $r){
        for($i = 0; $i < count($r->id); $i++){
            $data                  = StockOpname::find($r->id[$i]);
            $data->Approver        = session('userid');
            $data->Approval_Status = 1;
            $data->Approval_Date   = Carbon::now('Asia/Jakarta')->Format('Y-m-d');
            $data->save();
        }

        return redirect('/opname')->with('info', 'Data Stock Opname Berhasil Disetujui');
    }

    function updateopname(Request $r){
        for($i = 0; $i < count($r->product); $i++){
            $data = StockOpname::find($r->id[$i]);
            $data->Stock_Real      = $r->real[$i];
            $data->Keterangan      = $r->keterangan[$i];
            $data->save();
        }

        return redirect('/opname')->with('info', 'Data Stock Opname Berhasil Diperbarui');
    }

    function listopname(Request $r){
        return StockOpname::select('Product_Code', 'stock_opname.*', 'Product_Name')
        ->join('products', 'products.Product_ID', '=', 'stock_opname.Product_ID')
        ->where('Opname_Date', $r->tgl)
        ->get();
    }

    function pricelist(Request $r){
        $data = viewStock::all();

        return view('laporan.pricelist', ['data' => $data]);
    }

    function getProduct($id){
        return Product::find($id);
    }
}
