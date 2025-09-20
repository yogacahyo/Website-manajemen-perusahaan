<?php

namespace App\Http\Controllers;

use App\Models\Dashboard;
use App\Models\DashboardSales;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CDashboard extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $product = DB::select("SELECT IFNULL(COUNT(product_ID),0) CountProducts FROM products ;");
        $order = DB::select("SELECT IFNULL(COUNT(order_ID),0) CountOrders FROM orders WHERE DATE_FORMAT(OrderDate, '%Y')=DATE_FORMAT(CURDATE(), '%Y')");
        $sales = DB::select("SELECT IFNULL(COUNT(Sales_ID),0) CountSales FROM sales WHERE DATE_FORMAT(Sales_Date, '%Y')=DATE_FORMAT(CURDATE(), '%Y')");
        $noorder = DB::select("SELECT IFNULL(SUM(GrandTotalOrder),0) AS TotalNominalOrder FROM orders WHERE DATE_FORMAT(OrderDate, '%Y')=DATE_FORMAT(CURDATE(), '%Y')");
        $nosales = DB::select("SELECT IFNULL(SUM(GrandTotalSale),0) AS TotalNominalSale FROM sales WHERE DATE_FORMAT(Sales_Date, '%Y')=DATE_FORMAT(CURDATE(), '%Y')");
        $taorder = DB::select("SELECT SUM(Tagihan) AS Tagihan_Order FROM (SELECT * FROM view_orders GROUP BY Order_ID) AS view_orders WHERE Tagihan > 0 AND YEAR(orderdate)=YEAR(NOW())");
        $tasales = DB::select("SELECT SUM(Tagihan) AS Tagihan_Sales FROM (SELECT * FROM view_sales GROUP BY sales_ID) AS view_sales WHERE Tagihan > 0 AND YEAR(sales_date)=YEAR(NOW())");
        $diagram = Dashboard::all();
        $diagram1 = DashboardSales::all();
        $data = [];
        $data1 = [];

        foreach($diagram as $d) {
            $data['label'][] = $d->Periode;
            $data['data'][] = $d->Total_order;
        }
            $chart_data= json_encode($data);

        foreach($diagram1 as $i) {
            $data1['label1'][] = $i->Periode;
            $data1['data1'][] = $i->Total_Sales;
        }
            $chart_data1= json_encode($data1);


       return view('index',  [
           'countproduct' => $product,
           'countorder' => $order,
           'countsales' => $sales,
           'countnoorder' => $noorder,
           'countnosales' => $nosales,
           'counttaorder' => $taorder,
           'counttasales' => $tasales,
           'data' => $data,
           'data1' => $data1,
           'chart_data' => $chart_data,
           'chart_data1' => $chart_data1

       ]);


    }






    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

}
