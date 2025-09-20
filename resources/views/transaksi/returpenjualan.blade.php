@extends('layout.master')
@section('title', 'Retur Penjualan')
@section('content')

@if(\Session::has('nota'))
    <script>
        window.open('{{ url("/sale-retur-invoice?id=") . session("nota") }}');
    </script>
@endif

<div class="card border-0 shadow mb-4" id="views">
    <div class="card-body">
        <p>
            <strong>
                Retur Penjualan
            </strong>
        </p>
        <div class="divider"></div>
        <button class="btn btn-sm shadow btn-primary mb-4" onclick="insert()"><i class="fa fa-plus"></i> Retur Penjualan
        </button>
        <table class="table table-striped shadow" id="datatables">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Invoice</th>
                    <th>Customer</th>
                    <th>Tanggal Retur</th>
                    <th>Status Retur</th>
                    <th>List</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $d)
                    <tr>
                        <td>{{ $loop->index + 1 }}</td>
                        <td>{{ $d->No_Nota_Sales }}</td>
                        <td>{{ $d->CustomerStore }}</td>
                        <td>{{ date('d M Y', strtotime($d->Retur_Date)) }}</td>
                        <td>{{ $d->Status_Return }}</td>
                        <td>
                            <button type="button" class="btn btn-sm shadow" data-toggle="tooltip" title="List" onclick="listReturSale({{ $d->Sales_ID }})"><i
                            class="fa fa-table text-info"></i></button>
                            <a href="/sale-retur-invoice?id={{ $d->Sales_Retur_ID }}"  data-toggle="tooltip" title="Invoice" class="btn btn-sm shadow"><i class="fa fa-newspaper-o text-primary"></i></a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card border-0 shadow mb-4" id="list" hidden>
    <div class="card-body">
        <p>
            <strong>
                List Barang Retur Penjualan
            </strong>
        </p>
        <div class="divider"></div>
        <div class="table-responsive">
            <table class="table table-striped shadow rounded" id="">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Aksi Return</th>
                        <th>Tanggal</th>
                        <th>Petugas</th>
                        <th>Faktur Sales</th>
                        <th>Product</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="bodyRetur">
                </tbody>
            </table>
        </div>
        <button type="button" class="btn btn-info btn-sm shadow" onclick="view()"><i
            class="fa fa-arrow-left"></i></button>
    </div>
</div>

<div class="card border-0 shadow mb-4" id="inserts" hidden>
    <div class="card-body">
        <p>
            <strong>
                Retur Penjualan
            </strong>
        </p>
        <div class="divider"></div>
        <form action="/sale-retur/store" method="post">
            @csrf
            <div class="row">
                <div class="col-md-2">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control"
                        value="{{ \Carbon\Carbon::now('Asia/Jakarta')->format('Y-m-d') }}">
                </div>
                <div class="col-md-4">
                    <label>Customer</label>
                    <select type="text" name="customer" class="form-control select2" id="customer" onchange="listnota()"
                            required>
                            <option selected disabled>Pilih Customer</option>
                            @foreach ($cust as $c)
                            <option value="{{ $c->CustomerID }}">{{ $c->CustomerStore }}
                            </option>
                            @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label>No Nota</label>
                    <select name="nonota" class="form-control select2" id="notas"  required disabled onchange="listbarang()">
                        <option selected disabled>Pilih Nota</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label>Jumlah</label>
                    <input type="text" class="form-control" id="GTotal" value="0" disabled>
                </div>
            </div>
            <div class="divider mt-4"></div>
            <div class="row mt-3">
                <div class="col-md-12">
                    <p>
                        Daftar Barang Terjual
                    </p><div class="divider"></div>
                    <div class="row">
                        <div class="col-md-5">
                            Nama Produk
                        </div>
                        <div class="col-md-2">
                            Harga Beli
                        </div>
                        <div class="col-md-2">
                            Harga Jual
                        </div>
                        <div class="col-md-1">
                            Jumlah
                        </div>
                        <div class="col-md-1">
                            Kembali
                        </div>
                        <div class="col-md-1">
                            Retur
                        </div>
                    </div>
                    <div id="listBarang"></div>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-12">
                    <textarea class="form-control mt-3 mb-3" name="keteranganRetur" placeholder="Keterangan"></textarea>
                    <button type="reset" class="btn btn-danger btn-sm" style="float:right; margin-left:12px" onclick="view()">
                        <i class="fa fa-remove"></i> Batal</button>
                    <button type="submit" class="btn btn-info btn-sm" style="float:right" >
                        <i class="fa fa-save"></i> Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function dItem(id){
        $('#item' + id).remove();
    }

    function view() {
        $('#inserts').attr('hidden', true);
        $('#views').attr('hidden', false);
        $('#list').attr('hidden', true);
    }

    function insert() {
        $('#inserts').attr('hidden', false);
        $('#views').attr('hidden', true);
        $('#list').attr('hidden', true);
    }

    function listnota(){
        $.ajax({
            type: "get",
            url: "/sale-listnota",
            data: {"id":$("#customer").val()},
            success: function (data) {
            console.log(data);
            $('#notas').attr('disabled', false);

            var html = '<option selected disabled>Pilih Nota</option>';

            for(i in data){
                html += '<option value="'+data[i].Sales_ID+'">'+data[i].No_Nota_Sales+'</option>';
            }

            $('#notas').html(html);
            $('#listBarang').html('');
            $('#listRetur' ).html('');
            }
        });
    }

    function listbarang() {
        $.ajax({
            type: "get",
            url: "/sale-listbarang",
            data: {"id":$('#notas').val()},
            success: function (data) {
            console.log(data)
            var html = '';
                for (i in data) {
                    html += '<div class="row mt-3">';
                    html += '<div class="col-md-5">';
                    html += '<input type="hidden" class="form-control" name="pID[]" value="' + data[i].Product_ID + '" required>';
                    html += '<input type="text"   class="form-control" value="' + data[i].Product_Name + '" readonly>';
                    html += '</div>';

                    html += '<div class="col-md-2">';
                    html += '<input name="order[]" type="text" class="form-control" value="' + data[i].Order_Price + '" readonly>';
                    html += '</div>';

                    html += '<div class="col-md-2">';
                    html += '<input name="sale[]" type="text" class="form-control" value="' + data[i].Sales_Price + '" readonly>';
                    html += '<input name="diskon[]" type="hidden" value="' + data[i].Diskon + '">';
                    html += '</div>';

                    html += '<div class="col-md-1">';
                    html += '<input  type="number" class="form-control" value="' + (parseInt(data[i].Sales_Qty) - parseInt(data[i].Qty_Return)) + '" readonly required>';
                    html += '</div>';

                    html += '<div class="col-md-1">';
                    html += '<input type="text" class="form-control" value="' + parseInt(data[i].Qty_Return) + '" readonly>';
                    html += '</div>';

                    html += '<div class="col-md-1">';
                    html += '<input name="qty[]" type="number" class="form-control mp" value="0" min="0" max="' + (parseInt(data[i].Sales_Qty) - parseInt(data[i].Qty_Return)) + '" required>';
                    html += '</div>';

                    html += '<div class="col-md-12 mt-2 mb-2">';
                    html += '<input type="text" class="form-control" name="keterangan[]" placeholder="Keterangan">';
                    html += '</div>';

                    html += '</div>';
                };

                $('#listBarang').html(html);

            }
        });

    }

    function tostring() {
        toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function update(i) {
        $('#updates').attr('hidden', true);
        $('#inserts').attr('hidden', false);
        $('#selects').attr('hidden', false);
    }

    function listReturSale(i){

        $('#inserts').attr('hidden', true);
        $('#views').attr('hidden', true);
        $('#list').attr('hidden', false);

        $.ajax({
            type: "get",
            url: "/sale-retur/list",
            data: {"id":i},
            success: function (data) {
            var html = '';
            var no = 1;

            for (i in data){
                html += '<tr>';
                html += '<td>' + no + '</td>';
                html += `
                        <td>
                            <select class="form-control select2 select-retur" id="selectretur`+data[i].Sales_Retur_Details_ID+`" data-id="`+data[i].Sales_Retur_Details_ID+`">
                            <option selected disabled>Pending</option>
                            <option>Ganti_Barang</option>
                            <option>Potong_Nota</option>
                            </select>
                        </td>
                `;
                html += '<td>'      + data[i].Retur_Date                                                 + '</td>';
                html += '<td>'      + data[i].EmployeeName                                               + '</td>';
                html += '<td>'      + data[i].No_Nota_Sales                                              + '</td>';
                html += '<td>'      + data[i].Product_Name                                               + '</td>';
                html += '<td>'      + data[i].Quantity                                                   + '</td>';
                html += '<td>'      + data[i].SalePrice.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '</td>';
                html += '<td>'      + data[i].Total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")     + '</td>';
                html += '<td id="sb'+ data[i].Sales_Retur_Details_ID+'">' + data[i].Status_Barang        + '</td>';
                html += '</tr>';

                no++;
            }

            $('#bodyRetur').html(html);

            for (i in data){
                    if (data[i].Status_Barang != 'Pending'){
                        $('#selectretur' + data[i].Sales_Retur_Details_ID).val(data[i].Status_Barang).trigger('change');
                        $('#selectretur' + data[i].Sales_Retur_Details_ID).attr('disabled', true);
                    }
                }
        }
        });
    }

    $(document).on('change', '.select-retur', function () {
        id     = $(this).attr('data-id');
        status = $(this).val();
        $.ajax({
            type: "get",
            url: "/sale-retur/statusbarang",
            data: {
                id     : id,
                status : status
            },
            success: function (response) {
                console.log(response);
                $(this).attr('disabled', true);
                $('#sb' + id).html(this.value);

            }
        });
    });

    $(document).on('keyup', '.mp', function () {
        total = 0;
        $.each($('[name="qty[]"]'), function(i, e) {
            total = parseFloat(total) + parseFloat($('[name="qty[]"]').eq(i).val()) * $('[name="sale[]"]').eq(i).val();
        });
        $('#GTotal').val(numberFormat(total));
    });

</script>
@endsection
