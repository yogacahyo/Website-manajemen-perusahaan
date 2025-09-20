@extends('layout.master')
@section('title', 'Dashboard')
@section('content')

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.js"></script>
<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>

<div class="card border-0 shadow mb-4 mt-3">
    <div class="card-body">
        <p>
            <strong>
                Summary
            </strong>
        </p>
        <div class="divider"></div>

        <div class="row">
            <div class="col-md-2">
                <div class="card border-0 shadow mb-2 mt-2 bg-primary text-white"> <a href="/order">
                        <p class="text-center h6 mt-3">
                            <strong>
                                Count Order
                            </strong>
                        </p>
                        <div class="card-body">
                            <p class="text-center h5">
                                <strong>
                                    {{ $countorder[0]->CountOrders }}
                                </strong>
                            </p>
                            <div class="divider"></div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card border-0 shadow mb-2 mt-2 bg-primary text-white"> <a href="/sale">
                        <p class="text-center h6 mt-3">
                            <strong>
                                Count Sales
                            </strong>
                        </p>
                        <div class="card-body">
                            <p class="text-center h5">
                                <strong>
                                    {{ $countsales[0]->CountSales }}
                                </strong>
                            </p>
                            <div class="divider"></div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card border-0 shadow mb-2 mt-2 bg-primary text-white">
                    <p class="text-center h6 mt-3">
                        <strong>
                            Nominal Order
                        </strong>
                    </p>
                    <div class="card-body">
                        <p class="text-center h5">
                            <strong>
                                {{ number_format($countnoorder[0]->TotalNominalOrder,0,'','.') }}
                            </strong>
                        </p>
                        <div class="divider"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card border-0 shadow mb-2 mt-2 bg-primary text-white">
                    <p class="text-center h6 mt-3">
                        <strong>
                            Nominal Sales
                        </strong>
                    </p>
                    <div class="card-body">
                        <p class="text-center h5">
                            <strong>
                                {{ number_format( $countnosales[0]->TotalNominalSale,0,'','.' )}}
                            </strong>
                        </p>
                        <div class="divider"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card border-0 shadow mb-2 mt-2 bg-primary text-white">
                    <p class="text-center h6 mt-3">
                        <strong>
                            Tagihan Order
                        </strong>
                    </p>
                    <div class="card-body">
                        <p class="text-center h5">
                            <strong>
                                {{ number_format($counttaorder[0]->Tagihan_Order,0,'','.') }}
                            </strong>
                        </p>
                        <div class="divider"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card border-0 shadow mb-2 mt-2 bg-primary text-white">
                    <p class="text-center h6 mt-3">
                        <strong>
                            Tagihan Sales
                        </strong>
                    </p>
                    <div class="card-body">
                        <p class="text-center h5">
                            <strong>
                                {{ number_format($counttasales[0]->Tagihan_Sales,0,'','.') }}
                            </strong>
                        </p>
                        <div class="divider"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<div class="card border-0 shadow mb-4">
    <div class="card-body">
        <p>
            <strong>
                Order / Sales Chart
            </strong>
        </p>
        <div class="divider"></div>
        <div class="row">
            <div class="col-md-6">
                <div class="card border-primary mb-2 mt-2">
                    <div class="card-body">
                        <div class="chart-container">
                            <div class="pie-chart-container">
                                <canvas id="pie-chart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-primary mb-2 mt-2">
                    <div class="card-body">
                        <div class="chart-container">
                            <div class="bar-chart-container">
                                <canvas id="bar-chart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(function() {
        //get the pie chart canvas
        var cData = JSON.parse(`<?php echo $chart_data; ?>`);

        var ctx = $("#pie-chart");

        //pie chart data
        var data = {
            labels: cData.label
            , datasets: [{
                label: "TOTAL ORDER"
                , data: cData.data
                , backgroundColor: [
                    "#DEB887"
                    , "#DC143C"
                    , "#A9A9A9"
                    , "#DC143C"
                    , "#F4A460"
                    , "#2E8B57"
                    , "#1D7A46"
                    , "#CDA776"
                , ]
                , borderColor: [
                    "#CDA776"
                    , "#989898"
                    , "#CB252B"
                    , "#E39371"
                    , "#1D7A46"
                    , "#F4A460"
                    , "#CDA776"
                , ]
                , borderWidth: [1, 1, 1, 1, 1, 1, 1]
            }]
        };

        //options
        var options = {
            responsive: true
            , title: {
                display: true
                , position: "top"
                , text: "Monthly Order Nominal"
                , fontSize: 30
                , fontColor: "#111"
            }
            , legend: {
                display: true
                , position: "bottom"
                , labels: {
                    fontColor: "#111"
                    , fontSize: 16
                }
            }
        };

        //create Pie Chart class object
        var chart1 = new Chart(ctx, {
            type: "bar"
            , data: data
            , options: options
        });


    });

    $(function a() {
        var cData1 = JSON.parse(`<?php echo $chart_data1; ?>`);
        var ctx1 = $("#bar-chart");

        var data1 = {
            labels: cData1.label1
            , datasets: [{
                label: "TOTAL SALES"
                , data: cData1.data1
                , backgroundColor: [
                    "#DEB887"
                    , "#DC143C"
                    , "#A9A9A9"
                    , "#DC143C"
                    , "#F4A460"
                    , "#2E8B57"
                    , "#1D7A46"
                    , "#CDA776"
                , ]
                , borderColor: [
                    "#CDA776"
                    , "#989898"
                    , "#CB252B"
                    , "#E39371"
                    , "#1D7A46"
                    , "#F4A460"
                    , "#CDA776"
                , ]
                , borderWidth: [1, 1, 1, 1, 1, 1, 1]
            }]
        };

        var options1 = {
            responsive: true
            , title: {
                display: true
                , position: "top"
                , text: "Monthly Sales Nominal"
                , fontSize: 30
                , fontColor: "#111"
            }
            , legend: {
                display: true
                , position: "bottom"
                , labels: {
                    fontColor: "#333"
                    , fontSize: 16
                }
            }
        };


        var chart2 = new Chart(ctx1, {
            type: "bar"
            , data: data1
            , options: options1
        });


    });

</script>


@endsection
