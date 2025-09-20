@extends('layout.master')
@section('title', 'Retur Pembelian')
@section('content')

@if(\Session::has('nota'))
    <script>
        window.open('{{ url("/order-retur-invoice?id=") . session("nota") }}');
    </script>
@endif

<div class="card border-0 shadow mb-4" id="list" hidden>
    <div class="card-body">
        <p>
            <strong>
                List Barang Retur Pembelian
            </strong>
        </p>
        <div class="divider"></div>
        <div class="table-responsive">
            <table class="table table-striped shadow rounded" id="datatable2">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Aksi Retur</th>
                        <th>Tanggal</th>
                        <th>Petugas</th>
                        <th>Product</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Total</th>
                        <th>Status Barang</th>
                    </tr>
                </thead>
                <tbody id="bodyRetur">
                </tbody>
            </table>
        </div>
        <button class="btn btn-info btn-sm shadow" onclick="view()"><i class="fa fa-arrow-left"></i></button>
    </div>
</div>

<div class="card border-0 shadow mb-4" id="views">
    <div class="card-body">
        <p>
            <strong>
                Retur Pembelian
            </strong>
        </p>
        <div class="divider"></div>
        <button class="btn btn-sm shadow btn-primary mb-4" onclick="insert()"><i class="fa fa-plus"></i> Retur Pembelian
        </button>
        <table class="table table-striped shadow dt-responsive" id="datatable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>List</th>
                    <th>No Nota</th>
                    <th>Company Name</th>
                    <th>Tanggal Retur</th>
                    <th>Status Return</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $d)
                    <tr>
                        <td>{{ $loop->index + 1 }}</td>
                        <td>
                            <button type="button" class="btn btn-sm shadow" data-toggle="tooltip" title="List" onclick="listRetur({{ $d->Order_ID }})">
                            <i class="fa fa-newspaper-o text-info"></i></button>
                            <a href="/order-retur-invoice?id={{ $d->Order_Retur_ID }}" data-toggle="tooltip" title="Invoice" class="btn btn-sm shadow"><i class="fa fa-file-text text-info"></i></a>
                        </td>
                        <td>{{ $d->No_Nota }}</td>
                        <td>{{ $d->CompanyName }}</td>
                        <td>{{ date('d M Y', strtotime($d->Retur_Date)) }}</td>
                        <td>{{ $d->Status_Return }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card border-0 shadow mb-4" id="inserts" hidden>
    <div class="card-body">
        <p>
            <strong>
                Retur Pembelian
            </strong>
        </p>
        <div class="divider"></div>
        <form action="/order-retur/store" method="post">
            @csrf
            <div class="row">
                <div class="col-md-2">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control"
                        value="{{ \Carbon\Carbon::now('Asia/Jakarta')->format('Y-m-d') }}">
                </div>
                <div class="col-md-4">
                    <label>Supplier</label>
                    <select name="supplier" class="form-control select2" id="supplier" onchange="listnota()" required>
                        <option selected disabled>Pilih supplier</option>
                        @foreach ($supplier as $p)
                            <option value="{{ $p->SupplierID }}">{{ $p->CompanyName }}</option>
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
                    <input type="text" class="form-control" id="GTotal" disabled>
                </div>
            </div>
            <div class="divider mt-4"></div>
            <div class="row mt-3">
                <div class="col-md-12">
                    <p>
                        Daftar Barang Dibeli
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
                            Teretur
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
                    <textarea class="form-control mt-3" name="keteranganRetur" placeholder="Keterangan"></textarea>
                    <button type="reset" class="btn btn-danger btn-sm" style="float:right; margin-left:12px" onclick="view()">
                        <i class="fa fa-remove"></i> Batal</button>
                    <button type="submit" class="btn btn-info btn-sm" style="float:right">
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
            $('#inserts').attr('hidden', true );
            $('#list'   ).attr('hidden', true );
            $('#views'  ).attr('hidden', false);
    }

    function insert() {
            $('#inserts').attr('hidden', false);
            $('#views'  ).attr('hidden', true );
            $('#list'   ).attr('hidden', true );
    }

    function listnota(){
        $.ajax({
            type: "get",
            url: "/order-listnota",
            data: {"id":$("#supplier").val()},
            success: function (data) {
            console.log(data);
            $('#notas').attr('disabled', false);

            var html = '<option selected disabled>Pilih Nota</option>';

            for(i in data){
                html += '<option value="'+data[i].Order_ID+'">'+data[i].OrderDate+' - '+data[i].No_Nota+'</option>';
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
            url: "/order-listbarang",
            data: {"id":$('#notas').val()},
            success: function (data) {
            console.log(data)
            var html = '';
                for (i in data) {
                    html += '<div class="row mb-5">';
                    html += '<div class="col-md-5">';
                    html += '<input name="pID[]" type="hidden" class="form-control" value="' + data[i].Product_ID + '">';
                    html += '<input id="name'+data[i].Product_ID+'" type="text" class="form-control" value="'  + data[i].Product_Name + '" readonly>';
                    html += '</div>';

                    html += '<div class="col-md-2">';
                    html += '<input name="order[]" type="text" class="form-control" value="' + data[i].Price_Order + '" readonly>';
                    html += '</div>';

                    html += '<div class="col-md-2">';
                    html += '<input id="sale'+data[i].Product_ID+'" type="text" class="form-control" value="' + data[i].Price_Sales + '" readonly>';
                    html += '</div>';

                    html += '<div class="col-md-1">';
                    html += '<input id="qty'+data[i].Product_ID+'" type="number" class="form-control" value="' + data[i].Order_Qty + '" readonly>';
                    html += '<input name="diskon[]" type="hidden" class="form-control" value="' + data[i].Diskon    + '">';
                    html += '</div>';

                    html += '<div class="col-md-1">';
                    html += '<input id="qty'+data[i].Product_ID+'" type="number" class="form-control" value="' + data[i].Qty_Return + '" readonly>';
                    html += '</div>';

                    html += '<div class="col-md-1">';
                    html += '<input type="number" name="qty[]" class="form-control" value="0" min="0" max="'+(data[i].Order_Qty - data[i].Qty_Return)+'">';
                    html += '</div>';

                    html += '<div class="col-md-12 mt-2">';
                    html += '<input type="text" class="form-control" name="keterangan[]" placeholder="Keterangan">';
                    html += '</div>';

                    html += '</div>';
                };

                $('#listBarang').html(html);

            }
        });

    }

    function listRetur(i){

        $('#inserts').attr('hidden', true  );
        $('#views'  ).attr('hidden', true );
        $('#list'   ).attr('hidden', false);

        $.ajax({
            type: "get",
            url: "/order-retur/list",
            data: {
                'id' : i
            },
            success: function (data) {

                var html = '';
                var no   = 1;

                for (i in data){

                    html += '<tr>';
                    html += '<td>' +  no                                                                  + '</td>';
                    html += `
                        <td>
                            <select class="form-control select2 select-retur" id="selectretur`+data[i].Order_Retur_Details_ID+`" data-id="`+data[i].Order_Retur_Details_ID+`">
                            <option selected disabled>Pending</option>
                            <option>Ganti_Barang</option>
                            <option>Potong_Nota</option>
                            </select>
                        </td>
                    `;
                    html += '<td>' +  data[i].EmployeeName                                                + '</td>';
                    html += '<td>' +  data[i].Retur_Date                                                  + '</td>';
                    html += '<td>' +  data[i].Product_Name                                                + '</td>';
                    html += '<td>' +  data[i].Quantity                                                    + '</td>';
                    html += '<td>' +  data[i].OrderPrice.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '</td>';
                    html += '<td>' +  data[i].Total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")   + '</td>';
                    html += '<td id="sb'+data[i].Order_Retur_Details_ID+'">' +  data[i].Status_Barang   + '</td>';
                    html += '</tr>';

                    no++;
                }

                $('#bodyRetur').html(html);

                for (i in data){
                    if (data[i].Status_Barang != 'Pending'){
                        $('#selectretur' + data[i].Sales_Retur_Details_ID).val(data[i].Status_Barang).trigger('change');
                        $('#selectretur' + data[i].Order_Retur_Details_ID).attr('disabled', true);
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
            url: "/order-retur/statusbarang",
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

</script>
@endsection
