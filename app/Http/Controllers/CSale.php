<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Ekspedisi;
use App\Models\Employee;
use App\Models\OldSales;
use App\Models\Product;
use App\Models\Sales;
use App\Models\SalesDetail;
use App\Models\ViewProduct;
use App\Models\viewSales;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class CSale extends Controller{
    public function index(){
        $cust     = Customer::all();
        $exp      = Ekspedisi::all();
        $sale     = Sales::all();
        $salesman = Employee::where('Title', '=', 'Sales')->get();
        $sales    = viewSales::select('No_Nota_Sales','CustomerStore','EmployeeName','Sales_Date','Sales_ID')
        ->addSelect('GrandTotalSale','Terbayar','Tunai','Biaya_Pengiriman', 'GrandTotalNominalReturn')
        ->OrderBy('Sales_Date', 'DESC')
        ->distinct('viewSales.Sales_ID')
        //->whereRaw('LEFT(Sales_Date, 10) = "' . Carbon::now('Asia/Jakarta')->format('Y-m-d') . '"')
        ->get();

        //return $exp;

        return view('transaksi.sale', [
            'cust'     => $cust,
            'sales'    => $sales,
            'exp'      => $exp,
            'sale'     => $sale,
            'salesman' => $salesman
        ]);
    }

    public function pending(){
        return Sales::select('sales.*', 'EmployeeName')
        ->join('employees', 'employees.EmployeeID', 'sales.EmployeeID')
        ->where('StatusPrint', 0)->get();
    }

    public function nofaktur(){

        $date = Carbon::now('Asia/Jakarta')->format('Ymd') . '/';

        $data = Sales::where('No_Nota_Sales', 'LIKE', $date.'%')->first();
        $num  = 1;
        //return $data;
        if($data === null){
            $num =  1;
        } else {
            $data = Sales::where('No_Nota_Sales', 'LIKE',  $date.'%')
            ->orderBy('Sales_ID', 'DESC')
            ->first();
            //dd($data->No_Nota_Sales);
            $last = substr($data->No_Nota_Sales, 9, 14);
            $last = intval($last) + 1;

            $num = $last;
        }

        if($num < 10 ){
            $date .= '0000' . $num;
        } else if($num < 100   ){
            $date .= '000'  . $num;
        } else if($num < 1000  ){
            $date .= '00'   . $num;
        } else if($num < 10000 ){
            $date .= '0'    . $num;
        } else{
            $date .= $num;
        }

        return $date;
    }

    public function faktur(Request $r){

        $data = Sales::where('No_Nota_Sales', 'LIKE', $r->faktur.'%')->first();
        //return $data;
        if($data === null){
            return "1";
        } else {
            $data = Sales::where('No_Nota_Sales', 'LIKE',  $r->faktur.'%')
            ->orderBy('Sales_ID', 'DESC')
            ->first();
            //dd($data->No_Nota_Sales);
            $last = substr($data->No_Nota_Sales, 9, 14);
            $last = intval($last) + 1;

            return $last;
        }

    }

    public function store(Request $r){
        //return $r->input();

        $subTotal   = 0;
        $subTotalD  = 0;
        $Diskon     = 0;
        //$GrandTotal = 0;

        for ($i = 0 ; $i < count($r->idb); $i++ ){
            $P = Product::find($r->idb[$i]);
            $subTotalD  = $subTotalD  + ($P->Order_Price * $r->jumlah[$i]);
            $subTotal   = $subTotal   + ($r->harga[$i]   * $r->jumlah[$i]);
            $Diskon     = $Diskon     + (($r->harga[$i]  * $r->diskon[$i] / 100)  * $r->jumlah[$i]);
            //$GrandTotal = $GrandTotal + (($r->harga[$i]  - $r->diskon[$i]) * $r->jumlah[$i]);
        }

        $sale = new Sales();
        $sale->DiskonTransaksi     = $Diskon;
        $sale->GrandTotalSale      = $subTotal - $Diskon + $r->ongkir;
        $sale->SubTotal            = $subTotal;
        $sale->SubDasarTotal       = $subTotalD;
        $sale->Tunai               = $r->tunai;
        $sale->Biaya_Pengiriman    = $r->ongkir;
        $sale->ETD                 = Carbon::now('Asia/Jakarta')->format('Y-m-d');
        $sale->Sales_Date          = Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s');
        $sale->ETP                 = $r->tenggat;
        $sale->CustomerID          = $r->customer;
        $sale->No_Nota_Sales       = $this->nofaktur();
        $sale->Salesman            = $r->salesman;
        $sale->Kurir               = $r->ekspedisi;
        $sale->Catatan             = $r->catatan;
        $sale->StatusPrint         = 0;
        $sale->EmployeeID          = session('userid');

        $sale->save();

        for ($i=0 ; $i < count($r->idb); $i++ ){
            $saleD = new SalesDetail();

            $OP = Product::find($r->idb[$i]);

            $saleD->Product_ID  = $r->idb[$i];
            $saleD->Sales_Qty   = $r->jumlah[$i];
            $saleD->Sales_Price = $r->harga[$i];
            $saleD->Order_Price = $OP->Order_Price;
            $saleD->Diskon      = $r->harga[$i] * $r->diskon[$i] / 100;
            $saleD->Sales_ID    = $sale->Sales_ID;
            $saleD->save();
        }

        return $sale->Sales_ID;
    }

    public function edit(Request $r){
        $sales  = Sales::find($r->id);
        $detail = SalesDetail::select('sales_details.*', 'Product_Name as ProductName')
        ->join('products', 'products.Product_ID', '=', 'sales_details.Product_ID')
        ->where('Sales_ID', $sales->Sales_ID)->get();

        return array('sales' => $sales, 'det' => $detail);

    }

    public function update(Request $r){
        //return $r->input();

        $subTotal   = 0;
        $subTotalD  = 0;
        $Diskon     = 0;
        $GrandTotal = 0;

        for ($i = 0 ; $i < count($r->idb); $i++ ){
            $P = Product::find($r->idb[$i]);
            $subTotalD  = $subTotalD  + ($P->Order_Price * $r->jumlah[$i]);
            $subTotal   = $subTotal   + ($r->harga[$i]   * $r->jumlah[$i]);
            $Diskon     = $Diskon     + ($r->diskon[$i]  * $r->jumlah[$i]);
            $GrandTotal = $GrandTotal + (($r->harga[$i]  - $r->diskon[$i]) * $r->jumlah[$i]);
        }

        $sale = Sales::find($r->idS);
        $sale->DiskonTransaksi     = $Diskon;
        $sale->GrandTotalSale      = $GrandTotal + $r->ongkir;
        $sale->SubTotal            = $subTotal;
        $sale->SubDasarTotal       = $subTotalD;
        $sale->Tunai               = $r->tunai;
        $sale->Biaya_Pengiriman    = $r->ongkir;
        $sale->ETD                 = $r->tanggal;
        $sale->Sales_Date          = $r->tanggal;
        $sale->ETP                 = $r->tenggat;
        $sale->CustomerID          = $r->customer;
        $sale->Salesman            = $r->salesman;
        $sale->Kurir               = $r->ekspedisi;
        $sale->EmployeeID          = session('userid');

        $sale->save();

        SalesDetail::where('Sales_ID', $r->idS)->delete();

        for ($i=0 ; $i < count($r->idb); $i++ ){
            $saleD = new SalesDetail();

            $OP = Product::find($r->idb[$i]);

            $saleD->Product_ID  = $r->idb[$i];
            $saleD->Sales_Qty   = $r->jumlah[$i];
            $saleD->Sales_Price = $r->harga[$i];
            $saleD->Order_Price = $OP->Order_Price;
            $saleD->Diskon      = $r->diskon[$i];
            $saleD->Sales_ID    = $sale->Sales_ID;

            $saleD->save();
        }


        return $r->idS;
    }

    public function ongkir(Request $r){
        //return $r->input();

        $sale = Sales::find($r->id);
        $sale->Biaya_Pengiriman_Fix = $r->ongkir;
        $sale->save();

        return redirect('/sale')->with('info', 'Update Data Pengiriman Berhasil.');
    }

    public function prodList(Request $r){
        $data = ViewProduct::all();

        $cust = Customer::select('*')
        ->leftJoin('view_piutang', 'view_piutang.CustomerID', 'customers.CustomerID')
        ->where('customers.CustomerID', $r->id)
        ->first();

        //SELECT GrandTotalSale, Terbayar FROM view_sales WHERE CustomerID = 10000 GROUP BY No_Nota_Sales
        $hutang = DB::table('view_sales')
                ->select('Tagihan')
                ->where('CustomerID', $r->id)
                ->where('Tagihan', '>', '0')
                ->groupBy('No_Nota_Sales')
                ->get();

        return array(
            'data' => $data,
            'cust' => $cust,
            'tglt' => Carbon::now('Asia/jakarta')->addDays($cust->TermIn)->format('Y-m-d'),
            'htng' => $hutang
        );
    }

    public function invoice(Request $r){

        $data = Sales::select('sales.*', 'sales_details.*', 'EmployeeName', 'customers.*', 'Product_Name', 'UOM_Name', 'EkspedisiNama', 'EkspedisiKode')
                ->leftjoin('ekspedisis', 'EkspedisiId', '=', 'Kurir')
                ->join('sales_details', 'sales.Sales_ID', '=', 'sales_details.Sales_ID')
                ->join('customers', 'customers.CustomerID', '=', 'sales.CustomerID')
                ->join('products', 'products.Product_ID', '=', 'sales_details.Product_ID')
                ->join('employees', 'employees.EmployeeID', '=', 'sales.EmployeeID')
                ->join('uom', 'uom.UOM_ID', '=', 'products.UOM_ID')
                ->where('sales.Sales_ID', $r->id)
                ->get();
        $sales = viewSales::where('Sales_ID', $r->id)
                ->first();

        //return $data;

        return view('nota', [
            'data'  => $data,
            'sales' => $sales->SalesmanName
        ]);
    }

    public function print(Request $r){
        $data              = Sales::find($r->id);
        $data->StatusPrint = 1;
        $data->save();
    }

    public function search(Request $r){
        //dd($r->all());
        $data = OldSales::select('products.Product_ID' , 'products.Product_Name' , 'view_old_sales_price.Sales_Price as price', 'products.Picture')
        ->addSelect('Product_Code', 'Warehouses.GudangStock as Stock')
        ->join('products' , 'products.Product_ID' , '=' , 'view_old_sales_price.Product_ID')
        ->join('Warehouses', 'Warehouses.Product_ID', '=', 'view_old_sales_price.Product_ID')
        ->where('CustomerID' , $r->cust)
        ->where('products.Product_Name', 'LIKE', '%'.$r->search.'%')
        ->where('GudangNo', 1)
        ->get();

        $data = Product::where('CustomerID' , $r->cust)
        ->where('products.Product_Name', 'LIKE', '%'.$r->search.'%')
        ->get();

        //dd($data);

        $list = array();
        $key=0;

        foreach($data as $d){
            $list[$key]['id'   ] = $d->Product_ID;
            $list[$key]['code' ] = $d->Product_Code;
            $list[$key]['pict' ] = $d->Picture;
            $list[$key]['stock'] = $d->Stock;
            $list[$key]['name' ] = $d->Product_Name;

            $key++;
        }
        //dd(json_encode($list));
        return json_encode($list);
    }

    public function savecustomer(Request $r){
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

        try {
            $customer->save();

            return array(
            'status'     => 'ok',
            'judul'      => 'Berhasil',
            'keterangan' => 'Customer Berhasil Ditambah',
            'data'       => Customer::all()
            );
        } catch (Throwable $e) {
            return array(
            'judul'     => 'customer gagal ditambahkan, mohon periksa ulang data yang anda tambahkan.',
            'keterangan'=> $e->getMessage()
            );
        }
    }

    public function saveekspedisi(Request $r){
        //return $r->input();
        $ekspedisi = new Ekspedisi();
        $ekspedisi->EkspedisiNama  = $r->namaEks ? $r->namaEks : '-' ;
        $ekspedisi->EKspedisiKode  = $r->kodeEks ? $r->kodeEks : '-' ;
        $ekspedisi->Jurusan        = $r->jurEks  ? $r->jurEks  : '-' ;

        try {
            $ekspedisi->save();

            return array(
                'status'     => 'ok',
                'judul'      =>'Berhasil',
                'keterangan' =>'Ekspedisi Berhasil Ditambah',
                'data'       => Ekspedisi::all()
            );
        } catch (Throwable $e) {
            return array(
                'status'     => 'error',
                'judul'     => 'ekspedisi gagal ditambahkan, mohon periksa ulang data yang anda tambahkan.',
                'keterangan'=> $e->getMessage()
            );
        }
    }

    public function savesalesman(Request $r){
        //return $r->input();

        $pegawai = new Employee();

        $pegawai->User              = $r->user;
        $pegawai->EmployeePassword  = md5('12345');
        $pegawai->EmployeeName      = $r->namaPegawai;
        $pegawai->EmployeePhone     = $r->nomorPegawai;
        $pegawai->BirthDate         = $r->tanggalLahir;
        $pegawai->HireDate          = $r->tanggalMasuk;
        $pegawai->Address           = $r->alamat;
        $pegawai->Title             = $r->jabatan;
        $pegawai->Komisi            = $r->komisi;

        try {
            $pegawai->save();

            return array(
                'status'     => 'ok',
                'judul'      => 'Berhasil',
                'keterangan' => 'Data Salesman Baru Berhasil Ditambahkan!',
                'data'       => Employee::where('Title', '=', 'Sales')->get()
            );

        } catch (Throwable $e){

            return array(
                'status'     => 'error',
                'judul'      => 'Data Salesman Gagal Ditambahkan!',
                'keterangan' => $e->getMessage()
            );

        }
    }

    public function updateplafon(Request $r){
        $cust                = Customer::find($r->id);
        $cust->Plafon        = $r->plafon;
        $cust->CustomerLimit = $r->plafon;
        $cust->save();
    }

    public function oldprice(Request $r){
        return DB::select(DB::raw("CALL old_sales_price($r->customer, $r->product)"));
    }
}
