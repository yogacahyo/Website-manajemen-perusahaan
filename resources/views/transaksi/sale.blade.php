<?php header('Access-Control-Allow-Origin: *'); ?>
@extends('layout.master')
@section('title', 'Penjualan')
@section('content')

    <div class="card border-0 shadow mb-4" id="delivery" hidden>
        <div class="card-body">
            <p>
                <strong>
                    Pengiriman
                </strong>
            </p>
            <div class="divider"></div>
            <form action="/sale-ongkir" method="post">
                @csrf
                <div class="row">
                    <div class="col"></div>
                    <div class="col border">
                        <h3 class="text-center">Detail Pengiriman</h3>
                        <p>Biaya Pengiriman di Nota : Rp. <span id="bpNota"></span></p>
                        <label class="mt-3">Biaya Pengiriman di Resi</label>
                        <input type="hidden" id="idSales" name="id">
                        <input type="text" class="form-control" name="ongkir" id="ongkirs">
                        <label> No. Resi</label>
                        <input type="text" class="form-control" name="resi" id="resi">
                        <label>Dokumen</label>
                        <input type="file" class="form-control" name="dokumen">
                        <button type="button" class="btn btn-danger mt-3" style="float: right; margin-right:6px; margin-bottom: 12px" onclick="batal()">Close</button>
                        <button type="submit" class="btn btn-info   mt-3" style="float: right; margin-right:6px; margin-bottom: 12px">Save</button>
                    </div>
                    <div class="col"></div>
                </div>
            </form>
        </div>
    </div>

    @foreach ($sale as $ss)
    <div hidden>
        <p id="bpf{{ $ss->Sales_ID }}" >{{ $ss->Biaya_Pengiriman_Fix }}</p>
        <p id="resi{{ $ss->Sales_ID }}">{{ $ss->NoResi }}</p>
    </div>
    @endforeach

    <div class="card border-0 shadow mb-4" id="views">
        <div class="card-body">
            <p><strong>Penjualan</strong></p>
            <div class="divider"></div>
            <button class="btn btn-primary btn-sm shadow rounded mb-4" onclick="adds()"><i class="fa fa-plus"></i>
                Penjualan</button>
            <div class="table-responsive">
                <table class="table table-striped shadow" id="datatable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Opsi</th>
                            <th>No. Faktur</th>
                            <th>Customer</th>
                            <th>Admin</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Tunai</th>
                            <th>Terbayar</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <td></td>
                            <td></td>
                            <th class="th">No. Faktur</th>
                            <th class="th">Customer</th>
                            <th class="th">Admin</th>
                            <th class="th">Tanggal</th>
                            <th class="th">Total</th>
                            <th class="th">Tunai</th>
                            <th class="th">Terbayar</th>
                        </tr>
                    </tfoot>
                    <tbody>
                        @foreach ($sales as $s)
                        <div hidden>
                            <p id="bpn{{ $s->Sales_ID }}">{{ number_format($s->Biaya_Pengiriman, 0, '', '.') }}</p>
                        </div>
                            <tr>
                                <td>{{ $loop->index + 1 }}</td>
                                <td>
                                    @if($s->Biaya_Pengiriman > 0 && $s->Biaya_Pengiriman_Fix == 0)
                                        <button type="button" class="btn btn-sm shadow" data-toggle="tooltip" data-placement="top" title="Pengiriman" onclick="deliv({{ $s->Sales_ID }})">
                                            <i class="fa fa-truck text-info"></i>
                                        </button>
                                    @endif
                                    <button type="button" class="btn btn-sm btn-edit shadow" data-toggle="tooltip" data-placement="top" title="Edit" onclick="edits({{ $s->Sales_ID }})"
                                        {{-- {{ ($s->Terbayar > 0 || $s->GrandTotalNominalReturn > 0) ? 'disabled' : '' }} --}} disabled>
                                        <i class="fa fa-edit text-success"></i></button>
                                    <a href="/sale-invoice?id={{ $s->Sales_ID }}" class="btn btn-sm shadow" data-toggle="tooltip" data-placement="top" title="Invoice"><i class="fa fa-newspaper-o text-info"></i></a>
                                </td>
                                <td>{{ $s->No_Nota_Sales }}</td>
                                <td>{{ $s->CustomerStore }}</td>
                                <td>{{ $s->EmployeeName }}</td>
                                <td>{{ substr($s->Sales_Date, 0, 10) }}</td>
                                <td>Rp. {{ number_format($s->GrandTotalSale, 0, '', '.') }}</td>
                                <td>Rp. {{ number_format($s->Tunai, 0, '', '.') }}</td>
                                <td>Rp. {{ number_format($s->Terbayar, 0, '', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow mb-4" id="inserts" hidden>
        <div class="card-body">
            <form method="post" action="/sale-store" id="forms">
                @csrf
                <input type="hidden" name="idS" id="idS">
                <div class="row">
                    <div class="col-md-3">
                        <p><strong>Penjualan Baru</strong></p>
                    </div>
                    <div class="col-md-9">
                        <button type="button" class="btn btn-success text-white btn-sm rounded shadow btn-plafon"    data-bs-toggle="modal" data-bs-target="#modalPlafon"    style="float:right; margin:10px" disabled><i class="fa fa-plus"></i> Plafon</button>
                        <button type="button" class="btn btn-success text-white btn-sm rounded shadow btn-ekspedisi" data-bs-toggle="modal" data-bs-target="#modalEkspedisi" style="float:right; margin:10px"><i class="fa fa-plus"></i> Ekspedisi</button>
                        <button type="button" class="btn btn-success text-white btn-sm rounded shadow btn-customer " data-bs-toggle="modal" data-bs-target="#modalCustomer"  style="float:right; margin:10px"><i class="fa fa-plus"></i> Customer</button>
                        <button type="button" class="btn btn-success text-white btn-sm rounded shadow btn-salesman " data-bs-toggle="modal" data-bs-target="#modalSalesman"  style="float:right; margin:10px"><i class="fa fa-plus"></i> Salesman</button>
                    </div>
                </div>
                <div class="divider"></div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <label>Tanggal</label>
                        <input type="date" class="form-control" name="tanggal" id="tanggal"
                            value="{{ \Carbon\Carbon::now('Asia/Jakarta')->format('Y-m-d') }}" readonly required>
                    </div>
                    <div class="col-md-3">
                        <label>Customer</label>
                        <select name="customer" class="form-control select2" id='kc' required
                            onchange="productList()">
                            <option selected disabled value="0">Pilih Customer</option>
                            @foreach ($cust as $c)
                                <option value="{{ $c->CustomerID }}">{{ $c->CustomerID . ' | ' . $c->CustomerStore . ' | ' . $c->CustomerName . ' | ' . $c->Address}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>No. Nota</label>
                        <input type="text" class="form-control" name="nota" id="faktur"
                            placeholder="No. Nota / No. Faktur" readonly>
                    </div>
                    <div class="col-md-3">
                        <label>Tanggal Pembayaran</label>
                        <input type="date" class="form-control" name="tenggat" id="tenggat"
                            value="{{ \Carbon\Carbon::now('Asia/Jakarta')->addDays(7)->format('Y-m-d') }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <label>Salesman</label>
                        <select name="salesman" id="salesman" class="form-control select2">
                            <option selected disabled>Pilih Sales</option>
                            @foreach ($salesman as $sa)
                                <option value="{{$sa->EmployeeID}}">{{$sa->EmployeeName}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Pengiriman</label>
                        <select name="ekspedisi" id="ekspedisi" class="form-control">
                            @foreach ($exp as $ex)
                                <option value="{{$ex->EkspedisiId}}">{{$ex->EkspedisiNama}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Plafon</label>
                        <input type="text" class="form-control" readonly id="plafonC">
                    </div>
                    <div class="col-md-3">
                        <label>Hutang</label>
                        <input type="text" class="form-control" readonly id="hutangC">
                    </div>
                </div>

                <div class="divider"></div>
                <div class="row" id="label1">
                    <div class="col-md-3">Nama Barang</div>
                    <div class="col-md-1">Jumlah</div>
                    <div class="col-md-2">Harga Jual (Rp)</div>
                    <div class="col-md-1">Dsc (%)</div>
                    <div class="col-md-2">Harga Terakhir (Rp)</div>
                    <div class="col-md-2">Sub Total (Rp)</div>
                    <div class="col-md-1">Opsi</div>
                </div>
                <div id="list"></div>
                <div class="row">
                    <div class="col-md-12 mt-3">
                        <select class="form-control select2" id='pl' disabled required onchange="toCart()">
                            <option selected disabled>Pilih Produk</option>
                        </select>
                    </div>
                </div>
                <div class="divider"></div>
                <div class="row" id="label2">
                    <div class="col-md-9">
                        <label>Catatan</label>
                        <textarea name="catatan" rows="3" class="form-control"></textarea>
                    </div>
                    <div class="col-md-1">
                        <p style="text-align: right">Tunai  : </p>
                        <p style="text-align: right">Ongkir : </p>
                        <p style="text-align: right">Total  : </p>
                    </div>
                    <div class="col-md-2">
                        <input type="hidden" name="grandTotal" id="grandTotal">
                        <input type="number" class="form-control" name="tunai"  id="tunai"  min="0" value="0">
                        <input type="number" class="form-control" name="ongkir" id="ongkir" min="0" value="0">
                        <input type="text" class="form-control" id="totalHarga">
                    </div>
                </div>
                <div class="divider">
                    <button type="reset" class="btn btn-sm mt-3 btn-danger" style="margin-left:12px; float:right" onclick="batal()">
                        <i class="fa fa-remove"></i> Batal
                    </button>
                    <button class="btn btn-sm mt-3 btn-primary btn-save" type="button" style="margin-left:12px; float:right">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <button type="button" class="btn btn-secondary mt-3 ms-3 me-3 text-white btn-sm rounded shadow btn-products" data-bs-toggle="modal" data-bs-target="#modalDaftar" style="float:right;"><i class="fa fa-list"></i> Daftar Product</button>
                    <button type="button" class="btn btn-secondary mt-3 ms-3 me-3 text-white btn-sm rounded shadow btn-unlock"   data-bs-toggle="modal" data-bs-target="#modalUnlock" style="float:right;"><i class="fa fa-lock"></i> Unlock Plafon</button>
                </div>
            </form>
        </div>
    </div>

    @include('layout.modalSales')

    <img id="img" class="img img-thumbnail" style="position: fixed; bottom: 15px; left: auto; right: 15px; display: none; z-index: 1234; max-height:235px">

    <script>
        var flagFaktur = 1;
        $(document).ready(function () {
            setInterval(faktur,3000);
        });

        function faktur(){
            var date = {{ \Carbon\Carbon::now('Asia/Jakarta')->format('Ymd') }};

            var faktur = date.toString() + '/';

            if (flagFaktur == 1){
                $.ajax({
                type: "GET",
                url: "/sale-faktur",
                data: {
                    faktur : faktur
                },
                success: function (data) {
                    if(parseInt(data) < 10 ){
                        faktur += '0000' + data;
                    } else if(parseInt(data) < 100   ){
                        faktur += '000'  + data;
                    } else if(parseInt(data) < 1000  ){
                        faktur += '00'   + data;
                    } else if(parseInt(data) < 10000 ){
                        faktur += '0'    + data;
                    } else{
                        faktur += data;
                    }
                    $('#faktur').val(faktur);
                }
            });
            }
        }

        function adds() {
            $('#views').attr('hidden', true);
            $('#inserts').attr('hidden', false);
            flagFaktur = 1;
            var MyDate = new Date();
            var MyDateString = ('0' + MyDate.getDate()).slice(-2) + '-' + ('0' + (MyDate.getMonth() + 1)).slice(-2) + '-' +
                MyDate.getFullYear();
            /* var Inv = MyDateString + ' ' + MyDate.getHours() + ':' + MyDate.getMinutes() + ':' + MyDate.getSeconds();

            $('#faktur').val(Inv); */
        }

        function deliv(e){
            $('#views'   ).attr('hidden', true);
            $('#inserts' ).attr('hidden', true);
            $('#delivery').attr('hidden', false);

            $('#idSales').val(e);
            $('#ongkirs').val($('#bpf'  + e).text());
            $('#resi'   ).val($('#resi' + e).text());
            $('#bpNota' ).text($('#bpn' + e).text());
        }

        function productList() {
            $('.btn-plafon').attr('disabled', false);
            $('#list').html('');
            id = $('#kc').val();

            $("body").addClass("loading");

            $.ajax({
                type: "get",
                url: "/sale-product",
                data: {
                    'id': id
                },
                success: function(data) {
                    $('#salesman' ).val(data.cust.SalesID  ).select2().trigger('change');
                    $('.btn-save').attr('disabled', false);
                    var html = "<option selected disabled>Pilih Produk</option>";

                    for (i in data.data) {
                        html += "<option class='opsi' data-pict='" + data.data[i].Picture + "' data-stock='" + data.data[i].Stock + "' data-name='" + data.data[i].Product_name + "' data-price='" + data.data[i].Sales_Price + "' value='" + data.data[i].Product_id + "'> " + data.data[i].Product_Code + ' - ' + data.data[i].Stock + ' ' + data.data[i].UOM_Name + ' - ' + data.data[i].Product_name + " </option> ";
                    }
                    $('#pl').html(html);

                    $('#ekspedisi').val(data.cust.Ekspedisi).select2().trigger('change');
                    $('#tenggat'  ).val(data.tglt          );

                    $("body").removeClass("loading");

                    $('#plafonC').val('Rp. ' + numberFormat(data.cust.CustomerLimit));

                    piutang = 0;

                    for(i in data.htng){
                        piutang += parseFloat(data.htng[i].Tagihan);
                    }

                    $('#hutangC').val('Rp. ' + numberFormat(piutang));

                    if (parseInt(data.cust.CustomerLimit) - parseInt(piutang) < 1){
                        swal.fire('Customer mencapai limit. Silahkan minta approve atasan untuk melanjutkan.')
                        $('.btn-save').attr('disabled', true);
                        $('#pl'      ).attr('disabled', true);
                    } else {
                        $('.btn-save').attr('disabled', false);
                        $('#pl'      ).attr('disabled', false);
                    }
                }
            });

        }

        function toCart() {
            id    = $('#pl').val();
            cust  = $('#kc').val();
            name  = $("#pl").select2().find(":selected").data("name");

            $.ajax({
                type: "get",
                url: "/sale-old-price",
                data: {
                    product  : id,
                    customer : cust
                },
                success: function (response) {
                    //console.log(response);
                    price = response[0].Sales_Price;
                    stock = response[0].Stock;
                    min   = response[0].Order_Price;
                    icon  = '!';

                    if (parseInt(response[0].Count_Sales) > 1){
                        icon = '';
                    }

                    //console.log(response);
                    html = '<div class="row" id="row' + id + '">';
                    html += '<div class="col-md-3">';
                    html += '<input type="hidden" name="idb[]"  id="idb'  + id + '" value="' + id + '">';
                    html += '<input type="text"   name="nama[]" id="nama' + id + '" class="form-control fname" value="' + name + '" readonly>';
                    html += '</div>';
                    html += '<div class="col-md-1">';
                    html += '<input type="text" name="jumlah[]" id="jumlah' + id + '" class="form-control a fqty qt" min="1" max="' + stock + '" value="1">';
                    html += '</div>';
                    html += '<div class="col-md-2">';
                    html += '<input type="text"   name="harga[]" id="harga' + id + '" class="form-control a fharga" min="' + min + '" value="' + price + '">';
                    html += '</div>';
                    html += '<div class="col-md-1">';
                    html += '<input type="text"   name="diskon[]" id="diskon' + id + '" class="form-control a fdsc" value="0" min="0">';
                    html += '</div>';
                    html += '<div class="col-md-2">';
                    html += '<input type="text"   name="hargaOld[]" id="hargaOld' + id + '" class="form-control" value="' + icon + price + '" readonly>';
                    html += '</div>';
                    html += '<div class="col-md-2">';
                    html += '<input type="text"   name="subtotal[]" id="subtotal' + id + '" class="form-control harga ftotal" readonly>';
                    html += '</div>';
                    html += '<div class="col-md-1">';
                    html += '<button class="btn btn-danger" onclick="remove(' + id + ')" ><i class="fa fa-remove"></i></button>';
                    html += '</div>';
                    html += '</div>';

                    if ($('#row' + id).length > 0) {
                        alert('Item sudah ada!');
                    }else if(response[0].Stock < 1){
                        alert('Stock Item Kosong');
                    } else {
                        $('#list').append(html);
                        $('#jumlah' + id).focus();

                        var price  = $('#jumlah' + id).parent().parent().find('input[name="harga[]"]'   );
                        var qty    = $('#jumlah' + id).parent().parent().find('input[name="jumlah[]"]'  );
                        var total  = $('#jumlah' + id).parent().parent().find('input[name="subtotal[]"]');
                        var diskon = $('#jumlah' + id).parent().parent().find('input[name="diskon[]"]'  );

                        total.val(qty.val() * (price.val() - (price.val() * diskon.val() / 100)));

                        sum = 0;

                        $(".harga").each(function() {
                            sum += +$(this).val();
                        });

                        sum = sum + parseInt($('#ongkir').val());

                        $("#totalHarga").val('Rp. ' + sum.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."));
                        $("#grandTotal").val(sum);
                    }
                }
            });

            $('#label1').attr('hidden', false);
        }

        function limitasi(sum){
            tunai  = $('#tunai'  ).val().toString().replace('Rp. ', '').replace('.', '').replace('.', '');
            limit  = $('#plafonC').val().toString().replace('Rp. ', '').replace('.', '').replace('.', '');
            hutang = $('#hutangC').val().toString().replace('Rp. ', '').replace('.', '').replace('.', '');
            sisa   = parseInt(limit) - parseInt(hutang);

            if (parseInt(sum) - parseInt(tunai) > parseInt(sisa)){
                swal.fire('Penjualan melebihi limit customer.');
                $('.btn-save').attr('disabled', true);
            } else {
                $('.btn-save').attr('disabled', false);
            }
        }

        $(document).on('keyup change', '.a', function() {
            var price = $(this).parent().parent().find('input[name="harga[]"]');
            var qty = $(this).parent().parent().find('input[name="jumlah[]"]');
            var total = $(this).parent().parent().find('input[name="subtotal[]"]');
            var diskon = $(this).parent().parent().find('input[name="diskon[]"]');

            total.val(qty.val() * (price.val() - (price.val() * diskon.val() / 100)));

            sum = 0;

            $(".harga").each(function() {
                sum += +$(this).val();
            });

            sum = sum + parseInt($('#ongkir').val());

            $("#totalHarga").val('Rp. ' + sum.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."));
            $("#grandTotal").val(sum);

            limitasi(sum);

        });

        $('#tunai').on('change', function () {
            sum = $("#grandTotal").val();
            limitasi(sum);
        });

        $('#ongkir').on('keyup', function () {
            var val = $(this).val();

            sum = 0;

            $(".harga").each(function() {
                sum += +$(this).val();
            });

            sum = parseInt(sum) + parseInt($('#ongkir').val());

            $("#totalHarga").val('Rp. ' + sum.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."));
            $("#grandTotal").val(sum);

            limitasi(sum);
        });

        function remove(i) {
            $('#row' + i).remove();

            sum = 0;

            $(".harga").each(function() {
                sum += +$(this).val();
            });

            sum = sum + parseInt($('#ongkir').val());

            $("#totalHarga").val('Rp. ' + sum.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."));
            $("#grandTotal").val(sum);
        }

        $(document).on('change', '.qt', function() {
            var max = $(this).prop('max');

            if (parseInt($(this).val()) > max) {
                $(this).val(max);
            }
        });

        function edits(id) {
            $('#forms'  ).attr('action', '/sale-update');
            $('#views'  ).attr('hidden', true          );
            $('#inserts').attr('hidden', false         );
            $('#label1' ).attr('hidden', false         );

            $('#idS' ).val(id);
            flagFaktur = 0;
            $.ajax({
                type: "get",
                url: "/sale-edit",
                data: {
                    'id': id
                },
                success: function(data) {
                    $('#ekspedisi').val(data.sales.Kurir                      ).select2().trigger('change');
                    $('#tanggal'  ).val(data.sales.Sales_Date.substring(0, 10));
                    $('#faktur'   ).val(data.sales.No_Nota_Sales              );
                    $('#tenggat'  ).val(data.sales.ETP                        );
                    $('#tunai'    ).val(data.sales.Tunai                      );
                    $('#ongkir'   ).val(data.sales.Biaya_Pengiriman           );
                    $('#kc'       ).val(data.sales.CustomerID                 ).select2().trigger('change');

                    var html;

                    for (i in data.det) {
                        html = '<div class="row" id="row' + data.det[i].Product_ID + '">';
                        html += '<div class="col-md-3">';
                        html += '<input type="hidden"  name="idb[]" id="idb' + data.det[i].Product_ID + '" value="' + data.det[i].Product_ID + '">';
                        html += '<input type="text"    name="nama[]" id="nama' + data.det[i].Product_ID + '" class="form-control fname" value="' + data.det[i].ProductName + '" readonly>';
                        html += '</div>';
                        html += '<div class="col-md-1">';
                        html += '<input type="text" name="jumlah[]" id="jumlah' + data.det[i].Product_ID + '" class="form-control a fqty" min="1" value="' + data.det[i].Sales_Qty + '">';
                        html += '</div>';
                        html += '<div class="col-md-2">';
                        html += '<input type="text"   name="harga[]" id="harga' + data.det[i].Product_ID + '" class="form-control a fharga" value="' + data.det[i].Sales_Price + '">';
                        html += '</div>';
                        html += '<div class="col-md-1">';
                        html += '<input type="text"   name="diskon[]" id="diskon' + data.det[i].Product_ID + '" class="form-control a fdsc" value="' + parseFloat(data.det[i].Diskon) / parseFloat(data.det[i].Sales_Price) * 100 + '" min="0">';
                        html += '</div>';
                        html += '<div class="col-md-2">';
                        html += '<input type="text"   name="hargaOld[]" id="hargaOld' + data.det[i].Product_ID + '" class="form-control" value="' + data.det[i].Sales_Price + '" readonly>';
                        html += '</div>';
                        html += '<div class="col-md-2">';
                        html += '<input type="text"   name="subtotal[]" id="subtotal' + data.det[i].Product_ID + '" class="form-control harga ftotal" readonly>';
                        html += '</div>';
                        html += '<div class="col-md-1">';
                        html += '<button class="btn btn-danger" onclick="remove(' + data.det[i].Product_ID + ')" ><i class="fa fa-remove"></i></button>';
                        html += '</div>';
                        html += '</div>';

                        $('#list').append(html);

                        var price  = $('#idb' + data.det[i].Product_ID).parent().parent().find('input[name="harga[]"]'   );
                        var qty    = $('#idb' + data.det[i].Product_ID).parent().parent().find('input[name="jumlah[]"]'  );
                        var total  = $('#idb' + data.det[i].Product_ID).parent().parent().find('input[name="subtotal[]"]');
                        var diskon = $('#idb' + data.det[i].Product_ID).parent().parent().find('input[name="diskon[]"]'  );

                        total.val(qty.val() * (price.val() - (price.val() * diskon.val() / 100)));

                        sum = 0;

                        $(".harga").each(function() {
                            sum += +$(this).val();
                        });

                        sum = sum + parseInt($('#ongkir').val());

                        $("#totalHarga").val('Rp. ' + sum.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."));
                        $("#grandTotal").val(sum);
                    }

                    setTimeout(() => {
                        $('#salesman' ).val(data.sales.Salesman).select2().trigger('change');
                    }, 2000);
                }
            });
        }

        function formatDate(i) {
            var d = new Date();
            d.setDate(d.getDate() + i);
            var month = '' + (d.getMonth() + 1),
                day = '' + d.getDate(),
                year = d.getFullYear();

            if (month.length < 2)
                month = '0' + month;
            if (day.length < 2)
                day = '0' + day;

            return [year, month, day].join('-');
        }

        function batal() {
            $('#views'   ).attr('hidden', false);
            $('#inserts' ).attr('hidden', true);
            $('#delivery').attr('hidden', true);
            $('#forms'   ).attr('action', '/sale-store');
            $('#tanggal' ).val(formatDate(0));
            //$('#kc'      ).val(0).select2().trigger('change');
            //$('#kc'      ).select2({theme: 'bootstrap-5'});
            $('#faktur'  ).val('');
            $('#tenggat' ).val(formatDate(7)); //Date
            $('#tunai'   ).val('');
            $('#list'    ).html('');

            flagFaktur = 1;
        }

        $(document).ready(function () {
            $('#pl').select2().on("select2:opening", () => ($(img).show(), onHighlight())).on("select2:closing", () => ($(img).hide(), onHighlight()));
        });

        function onHighlight(event) {
            setTimeout(() => {
                // only for the "#example" select2
                const el = document.querySelector(`[id^="select2-pl-"].select2-results__option--highlighted`);
                if (el) {
                // depending on the id of the original select, the value to slice differs
                const value = el.id.split("-").slice(4).join("-"),
                    text = el.innerText;
                    pict = $('.opsi[value="'+value+'"]').data('pict');
                // set the image matching the text and value
                //console.log(pict);
                img.src = window.location.origin + '/storage/' + pict ;
                }
            });
        }

        $('.btn-save').on('click', function () {
            $('.btn-save').attr('disabled', true);
            Swal.fire({
                title: 'Apakah data yang anda masukkan sudah benar?',
                text: "Begitu disimpan, anda tidak akan bisa mengedit!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Simpan!',
                cancelButtonText: 'Batal'
                }).then((result) => {
                    if(result.isDismissed){
                        console.log('batal');
                        $('.btn-save').attr('disabled', false);
                    } else if (result.isConfirmed) {
                        loading();
                        $('.swal2-confirm').attr('disabled', true);

                        $.ajax({
                            type: "POST",
                            url: $('#forms').attr('action'),
                            data: $('#forms').serialize(),
                            success: function (response) {
                                console.log(response);
                                stoploading();
                                Swal.fire({
                                    icon: 'success',
                                    text: 'Data Penjualan Berhasil Disimpan ...',
                                    confirmButtonColor: '#3085d6',
                                    confirmButtonText: 'OK'
                                    }).then((result) => {
                                    if (result.isConfirmed) {
                                        window.open('/sale-invoice?id=' + response, '_blank');
                                        setTimeout(function(){
                                            window.location.href = '/sale';
                                        }, 500);
                                    }
                                });
                            }
                        });
                }
            });
        });

        $(document).on('change', '.fharga', function () {
            min = $(this).attr('min');
            val = $(this).val();

            if (parseFloat(val) < parseFloat(min)){
                $(this).val(min);
                swal.fire('Stop!', 'Harga Jual Kurang Dari Harga Pokok!');
            }
        });

        document.body.addEventListener("mouseenter", onHighlight, true);
        document.body.addEventListener("keydown", onHighlight, true);
    </script>

@endsection
