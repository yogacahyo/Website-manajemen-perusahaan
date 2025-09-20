<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\PembayaranBeli;
use App\Models\PembayaranJual;
use App\Models\viewOrder;
use App\Models\viewSales;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CPembayaran extends Controller{
    function index(){
        $Supplier = DB::select('SELECT DISTINCT(SupplierID), CompanyName FROM view_orders WHERE GrandTotalOrder!=Tunai+Terbayar');
        $Pembayaran = PembayaranBeli::join('orders', 'orders.Order_ID', '=', 'order_payment.Order_ID')
        ->join('suppliers', 'suppliers.SupplierID', '=', 'orders.SupplierID')
        ->orderBy('pay_date', 'DESC')
        ->get();
        $hutang = viewOrder::whereRaw('Tagihan > 0')
        ->groupBy('Order_ID')->get();

        //return $hutang;

        return view("transaksi.pembayaranbeli", [
            'Supplier' => $Supplier,
            'Payment'  => $Pembayaran,
            'Debt'     => $hutang
        ]);
    }

    function index2(){
        $Customer = Customer::all();
        $Pembayaran = PembayaranJual::join('sales', 'sales.Sales_ID', '=', 'sales_payment.Sales_ID')
        ->join('customers', 'customers.CustomerID', '=', 'sales.CustomerID')
        ->orderBy('pay_date', 'DESC')
        ->get();
        $piutang = viewSales::whereRaw('Tagihan > 0')->groupBy('Sales_ID')->get();

        return view("transaksi.pembayaranjual", [
            'Customer' => $Customer,
            'Payment'  => $Pembayaran,
            'Debt'     => $piutang
        ]);
    }

    public function store(Request $r){
        try {
            $Pay = new PembayaranBeli();
            $Pay->EmployeeID  = session('userid');
            $Pay->pay_date    = $r->tanggal;
            $Pay->pay_nominal = $r->jumlahbayar;
            $Pay->Order_ID    = $r->nonota;
            $Pay->save();
        }
        catch (Exception $e){
            return redirect('/pembayaranbeli')->with('error', 'Pembayaran pembelian gagal dilakukan. | ' . $e->getMessage());
        }

        return redirect('/pembayaranbeli')->with('info', 'Pembayaran pembelian berhasil dilakukan.');
    }

    public function store2(Request $r){
        try {
            $Pay = new PembayaranJual();
            $Pay->EmployeeID            = session('userid');
            $Pay->pay_date              = $r->tanggal;
            $Pay->pay_nominal           = $r->jumlahbayar;
            $Pay->Sales_ID              = $r->nonota;
            $Pay->metode_pembayaran     = $r->metode;
            $Pay->keterangan            = $r->ket;
            $Pay->save();
        }
        catch (Exception $e){
            return redirect('/pembayaranjual')->with('error', 'Pembayaran penjualan gagal dilakukan. | ' . $e->getMessage());
        }

        return redirect('/pembayaranjual')->with('info', 'Pembayaran penjualan berhasil dilakukan.');
    }

    public function nota(Request $r){
        $data = DB::select('SELECT DISTINCT(NO_Nota), Order_ID FROM view_orders WHERE GrandTotalOrder > Tunai+Terbayar AND SupplierID=' . $r->id);

        return $data;
    }

    public function nota2(Request $r){
        $data = viewSales::where('CustomerID', $r->id)
        ->whereRaw('GrandTotalSale > Tunai + Terbayar')
        ->groupBy('Sales_ID')
        ->get();

        return $data;
    }

    public function detail(Request $r){
        $total = 0;

        $nota = viewOrder::where('Order_ID', $r->id)->get();

        $Pembayaran = PembayaranBeli::where('Order_ID', $r->id)->get();

        if ($Pembayaran === null){
            $total = 0;
        } else {
            foreach($Pembayaran as $p){
                $total = $total - $p->pay_nominal;
            }
        }

        return array('nota' => $nota, 'total' => $total);
    }

    public function detail2(Request $r){

        $total = 0;

        $nota = viewSales::where('Sales_ID', $r->id)->get();

        $Pembayaran = PembayaranJual::where('Sales_ID', $r->id)->get();

        if ($Pembayaran === null){
            $total = 0;
        } else {
            foreach($Pembayaran as $p){
                $total = $total + $p->pay_nominal;
            }
        }

        return array('nota' => $nota, 'total' => $total, 'pembayaran' => $Pembayaran);

    }
}
