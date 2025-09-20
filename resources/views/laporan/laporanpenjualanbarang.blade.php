@extends('layout.master')
@section('title', 'Customer')
@section('content')

<div class="card border-0 shadow mb-4 mt-3">
    <div class="card-body">
        <p>
            <strong>
                Laporan Penjualan Per-Produk
            </strong>
        </p>
        <div class="divider"></div>
        <div class="row mt-3">
            <div class="col-md-3">Customer</div>
            <div class="col-md-3">Product</div>
            <div class="col-md-2">Tanggal Awal</div>
            <div class="col-md-2">Tanggal Akhir</div>
        </div>
        <div class="row">
            <div class="col-md-3">
                <select name="customer" id="customer" class="form-select select2 rounded" onchange="$('#product').attr('disabled', false)">
                    <option selected disabled>-</option>
                    @foreach($customer as $c)
                        <option value="{{$c->CustomerID}}">{{ $c->CustomerStore }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="product" id="product" class="form-select select2 rounded" onchange="$('#start').attr('disabled', false)" disabled>
                    <option selected disabled>-</option>
                    @foreach($product as $p)
                        <option value="{{$p->Product_ID}}">{{ $p->Product_Name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="start" id="start" class="form-control rounded" onchange="$('#end').attr('disabled', false)" disabled>
            </div>
            <div class="col-md-2">
                <input type="date" name="end" id="end" class="form-control rounded" onchange="$('.btn-search').attr('disabled', false)" disabled>
            </div>
            <div class="col-md-2">
                <button class="btn btn-info btn-search" disabled><i class="fa fa-search"></i> Cari</button>
            </div>
        </div>

        <div class="divider mt-3"></div>

        <div class="konten mb-3" id="konten"></div>

        <button class="btn btn-sm rounded shadow" onclick="printDiv('konten')"><i class="fa fa-print"></i> Print</button>
    </div>
</div>

<script>
    $('.btn-search').on('click', function () {
        start = $('#start'   ).val();
        end   = $('#end'     ).val();
        cust  = $('#customer').val(); 
        prod  = $('#product' ).val(); 

        $.ajax({
            type: "get",
            url: "/pembukuan-barang/query",
            data: {
                start    : start,
                end      : end,
                customer : cust,
                product  : prod 
            },
            success: function (response) {
                $('.konten').html(response);
            }
        });
    });
</script>

@endsection
