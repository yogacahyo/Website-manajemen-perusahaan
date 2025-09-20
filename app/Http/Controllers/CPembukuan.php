<?php

namespace App\Http\Controllers;

use App\Models\aktiva;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\pasiva;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\viewLabaRugi;
use App\Models\viewOrder;
use App\Models\viewSales;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CPembukuan extends Controller
{
    function bukubesar(){
        $kode = DB::select("SELECT * FROM data_perkiraan WHERE LENGTH(No_Perkiraan) = 4 AND Status = 1");

        return view('laporan.bukubesar', [
            'kode' => $kode
        ]);
    }

    function bbq(Request $r){
        $data = DB::select('CALL bukubesar('.$r->no.')');
        $node = DB::select('CALL infonode('.$r->no.')');

        return array(
            'data' => $data,
            'node' => $node
        );
    }

    function labarugi(){
        return view('laporan.labarugi');
    }

    function lrq(Request $r){
        $periode = Carbon::createFromFormat('Y-m', $r->periode)->format('M-Y');
        $lr      = viewLabaRugi::all();
        return array(
            'periode' => $periode,
            'lr'      => $lr
        );
    }

    function bukubantu(){
        $kode = DB::select("SELECT * FROM data_perkiraan WHERE LENGTH(No_Perkiraan) = 4  AND Status = 1");

        return view('laporan.bukupembantu', [
            'kode' => $kode
        ]);
    }

    function buq(Request $r){
        $data = DB::select('CALL bukubesarpembantu('.$r->no.')');
        $node = DB::select('CALL infonode('.$r->no.')');

        return array(
            'data' => $data,
            'node' => $node
        );
    }

    function neraca(){
        return view('laporan.neraca');
    }

    function nrq(Request $r){
        $aktiva = DB::select('Call Activa("'.$r->val.'")'   );
        $pasiva = DB::select('Call Pasiva("'.$r->val.'")'   );
        $labaru = DB::select('Call Laba_Rugi("'.$r->val.'")');

        return array(
            'aktiva'  => $aktiva,
            'pasiva'  => $pasiva,
            'labaru'  => $labaru
        );
    }

    function sls(){

        $salesman = Employee::where('Title', 'Sales')->get();
        $customer = Customer::all();

        return view('laporan.laporanpenjualan', [
            'salesman' => $salesman,
            'customer' => $customer
        ]);
    }

    function slq(Request $r){
        $start = Carbon::createFromFormat('Y-m-d', $r->start)->format('Y-m-d');
        $end   = Carbon::createFromFormat('Y-m-d', $r->end  )->format('Y-m-d');
        $data  = DB::table('view_sales_report')->select('view_sales_report.*');

        if($r->sales != 'Semua'){
            $data->where('view_sales_report.employeeid', $r->sales);
        }

        if($r->customer != 'Semua'){
            $data->where('view_sales_report.customerid', $r->customer);
        }

        if($r->city){
            $data->where('Kota', 'LIKE %'.strtoupper($r->city).'%');
        }

        $data->whereDate('view_sales_report.salesdate', '>=', $start)
        ->whereDate('view_sales_report.salesdate', '<=', $end);

        $data = $data->get();


        return $data;
    }

    function ord(){

        $supplier = Supplier::all();

        return view('laporan.laporanpembelian', [
            'supplier' => $supplier
        ]);
    }

    function ordq(Request $r){
       //dd($r->all());
        $start = Carbon::createFromFormat('Y-m-d', $r->start)->format('Y-m-d');
        $end   = Carbon::createFromFormat('Y-m-d', $r->end  )->format('Y-m-d');
        $data  = viewOrder::select('*');

        if($r->sales != 'Semua'){
            $data->where('SupplierID', $r->sales);
        }

        $data->whereDate('OrderDate', '>=', $start)
        ->whereDate('OrderDate', '<=', $end)
        ->groupBy('No_Nota');

        $data = $data->get();


        return $data;
    }

    function slsp(){
        $cust = Customer::all();
        $prod = Product::all();

        return view('laporan.laporanpenjualanbarang', [
            'customer' => $cust,
            'product'  => $prod
        ]);
    }

    function slspq(Request $r){

        $start = Carbon::createFromFormat('Y-m-d', $r->start)->format('Y-m-d');
        $end   = Carbon::createFromFormat('Y-m-d', $r->end  )->format('Y-m-d');
        $data  = viewSales::select('view_sales.*')
                ->where('CustomerID', $r->customer)
                ->where('Product_ID', $r->product)
                ->whereDate('view_sales.ETD', '>=', $start)
                ->whereDate('view_sales.ETD', '<=', $end)
                ->get();

        return view('tables.laporanpenjualanbarangtable', [
            'data' => $data
        ]);

    }

    function slsg(){

        $salesman = Employee::where('Title', 'Sales')->get();
        $customer = Customer::all();

        return view('laporan.laporanpenjualangrouped', [
            'salesman' => $salesman,
            'customer' => $customer
        ]);
    }

    function slgq(Request $r){
        $start = Carbon::createFromFormat('Y-m-d', $r->start)->format('Y-m-d');
        $end   = Carbon::createFromFormat('Y-m-d', $r->end  )->format('Y-m-d');
        $data  = DB::table('view_sales_report_grouped')->select('view_sales_report_grouped.*');

        if($r->sales != 'Semua'){
            $data->where('view_sales_report_grouped.employeeid', $r->sales);
        }

        if($r->customer != 'Semua'){
            $data->where('view_sales_report_grouped.customerid', $r->customer);
        }

        if($r->city){
            $data->where('Kota', 'LIKE %'.strtoupper($r->city).'%');
        }

        $data->whereDate('view_sales_report_grouped.salesdate', '>=', $start)
        ->whereDate('view_sales_report_grouped.salesdate', '<=', $end);

        $data = $data->get();


        return $data;
    }
}
