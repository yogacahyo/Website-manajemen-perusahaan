@extends('layout.master')
@section('title', 'Pembelian')
@section('content')

@if(\Session::has('nota'))
    <script>
        window.open('{{ url("/order-invoice?id=") . session("nota") }}');
    </script>
@endif
    <input type="hidden" id="_token" value="{{ csrf_token() }}">

    <div class="card border-0 shadow mb-4" id="views">
        <div class="card-body">
            <p>
                <strong>
                    Pembelian
                </strong>
            </p>
            <div class="divider"></div>
            <button class="btn btn-primary btn-sm shadow rounded mb-4" onclick="insertion()"><i class="fa fa-plus"></i>
                Pembelian</button>
            <table class="table table-striped shadow dt-responsive" id="datatable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No. Faktur</th>
                        <th>Supplier</th>
                        <th>Admin</th>
                        <th>Pembelian</th>
                        <th>Pembayaran</th>
                        <th>Total</th>
                        <th>Tunai</th>
                        <th>Terbayar</th>
                        <th>Opsi</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <td></td>
                        <th class="th">No. Faktur</th>
                        <th class="th">Supplier</th>
                        <th class="th">Admin</th>
                        <th class="th">Pembelian</th>
                        <th class="th">Pembayaran</th>
                        <th class="th">Total</th>
                        <th class="th">Tunai</th>
                        <th class="th">Terbayar</th>
                        <td></td>
                    </tr>
                </tfoot>
                <tbody>
                    @foreach ($order as $o)
                        <tr>
                            <td>{{ $loop->index + 1 }}</td>
                            <td>{{ $o->No_Nota }}</td>
                            <td>{{ $o->CompanyName }}</td>
                            <td>{{ $o->USER }}</td>
                            <td>{{ date('d M Y', strtotime($o->OrderDate)) }}</td>
                            <td>{{ date('d M Y', strtotime($o->DueDatePayOrder)) }}</td>
                            <td>Rp. {{ number_format($o->SubTotal, 0, '', '.') }}</td>
                            <td class="{{ $o->Tunai == $o->SubTotal ? '' : 'text-danger' }}">Rp.
                                {{ number_format($o->Tunai, 0, '', '.') }}</td>
                                <td>Rp. {{ number_format($o->Terbayar, 0, '', '.') }}</td>
                            <td>
                                <button type="button" class="btn btn-sm shadow btn-edit" data-toggle="tooltip" data-placement="top" title="Edit" onclick="edit({{ $o->Order_ID }})"
                                    {{-- {{ ($o->Terbayar > 0 || $o->GrandTotalNominalReturn > 0) ? 'disabled' : '' }} --}} disabled>
                                    <i class="fa fa-edit text-success"></i></button>
                                <a href="/order-invoice?id={{ $o->Order_ID }}" class="btn btn-sm shadow" data-toggle="tooltip" data-placement="top" title="Invoice"><i class="fa fa-newspaper-o text-info"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card border-0 shadow mb-4" id="inserts" hidden>
        <div class="card-body">
            <form action="/order-store" method="post" id="forms">
                @csrf
                <div class="row">
                    <div class="col-md-3">
                        <p><strong>Pembelian Baru</strong></p>
                    </div>
                    <div class="col-md-9">
                        <button type="button" class="btn btn-success text-white btn-sm rounded shadow btn-product  " data-bs-toggle="modal" data-bs-target="#modalProduk"    style="float:right; margin:10px"><i class="fa fa-plus"></i> Product</button>
                        <button type="button" class="btn btn-success text-white btn-sm rounded shadow btn-ekspedisi" data-bs-toggle="modal" data-bs-target="#modalEkspedisi" style="float:right; margin:10px"><i class="fa fa-plus"></i> Ekspedisi</button>
                        <button type="button" class="btn btn-success text-white btn-sm rounded shadow btn-supplier " data-bs-toggle="modal" data-bs-target="#modalSupplier"  style="float:right; margin:10px"><i class="fa fa-plus"></i> Supplier</button>
                    </div>
                </div>

                <div class="divider"></div>

                <div class="row">
                    <div class="col-md-3">
                        <label>Tanggal</label>
                        <input type="hidden" name="idO" id="idOrder">
                        <input type="date" class="form-control" name="tanggal" id="tanggal"
                            value="{{ \Carbon\Carbon::now('Asia/Jakarta')->format('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-3">
                        <label>Supplier</label>
                        <select name="supplier" class="form-control select2" id="supplier" onchange="itemListing()" required>
                            <option selected disabled>Pilih supplier</option>
                            @foreach ($supplier as $p)
                                <option value="{{ $p->SupplierID }}">{{ $p->CompanyName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label>No. Nota</label>
                        <input type="text" class="form-control" name="nota" id="nota" placeholder="No. Nota / No. Faktur"
                            required>
                    </div>
                    <div class="col-md-2">
                        <label>Tgl Pembayaran</label>
                        <input type="date" class="form-control" name="tenggat" id="tenggat"
                            value="{{ \Carbon\Carbon::now('Asia/Jakarta')->addDays(7)->format('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-2">
                        <label>Ekspedisi</label>
                        <select name="Ekspedisi" id="Ekspedisi" class="form-control select2">
                            @foreach($ekspedisi as $e)
                                <option value="{{ $e->EkspedisiId }}">{{ $e->EkspedisiNama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="divider"></div>
                <div class="row" id="label1" hidden>
                    <div class="col-md-2">Nama Barang</div>
                    <div class="col-md-1">Jumlah</div>
                    <div class="col-md-2">Harga Beli (Rp)</div>
                    <div class="col-md-2">Harga Jual 1 (Rp)</div>
                    <div class="col-md-2">Harga Jual 2 (Rp)</div>
                    <div class="col-md-2">Harga Jual 3 (Rp)</div>
                    <div class="col-md-1">Dsc</div>
                </div>
                <div id="list"></div>
                <div class="row">
                    <div class="col-md-12">
                        <select class="select2 form-control" id="itemList" onchange="addItem()" disabled>
                            <option selected disabled>Pilih Barang</option>
                        </select>
                    </div>
                </div>
                <div class="divider"></div>
                <br>
                <div class="row" id="label2" hidden>
                    <div class="col-md-9">
                        <p style="text-align: right" class="mt-4">Ongkir </p>
                        <p style="text-align: right" class="mt-4">Tunai </p>
                        <p style="text-align: right" class="mt-4">Total </p>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="ongkir" id="ongkir" class="form-control mt-2" min="0" value="0">
                        <input type="text" name="tunai" id="tunai" class="form-control mt-2" value="0">
                        <input type="text" id="totalHarga" class="form-control mt-2" readonly>
                        <input type="hidden" name="grandTotal" id="grandTotal">
                    </div>
                </div>
                <div class="divider">
                    <button class="btn btn-sm btn-danger mt-3" type="button" style="margin-left:12px;float:right" onclick="cancelation()">
                        <i class="fa fa-remove"></i> Batal</button>
                    <button class="btn btn-sm btn-primary mt-3 btn-save" type="button" style="margin-left:12px; float:right"><i class="fa fa-save"></i>
                        Simpan</button>
                    <button type="button" class="btn btn-secondary mt-3 text-white btn-sm rounded shadow btn-products" data-bs-toggle="modal" data-bs-target="#modalDaftar" style="float:right;"><i class="fa fa-list"></i> Daftar Product</button>
                </div>
            </form>
        </div>
    </div>

    @include('layout.modalOrder')

    <img id="img" class="img img-thumbnail" style="position: fixed; bottom: 15px; left: auto; right: 15px; display: none; z-index: 1234; max-height:235px">

    <!-- CRUD -->
    <script>
        var save = 0;

        $(document).on('click', '.btn-save', function (e) {
            e.preventDefault();

            if (save == 0){
                $('#forms').submit();
            }

            save++;
        });

        function insertion() {
            $('#views').attr('hidden', true);
            $('#inserts').attr('hidden', false);
            $('#forms').attr('action', '/order-store');
        }

        function cancelation() {
            $('#forms').attr('action', '/order-store');
            $('#views').attr('hidden', false);
            $('#inserts').attr('hidden', true);

            $('#forms').trigger('reset');

            $('#list').html('');
        }

        function edit(i) {
            $('#idOrder').val(i);

            //console.log($('#idOrder').val());

            $('#forms').attr('action', '/order-update');
            $('#views').attr('hidden', true);
            $('#inserts').attr('hidden', false);

            $('#label1').attr('hidden', false);
            $('#label2').attr('hidden', false);


            $.ajax({
                type: "get",
                url: "/order-edit",
                data: {
                    'id': i
                },
                success: function(data) {
                    //console.log(data);
                    //Header Order
                    var tanggal = data.Order.OrderDate.substring(0, 10);
                    $('#tanggal').val(tanggal);
                    $('#nota').val(data.Order.No_Nota);
                    $('#ongkir').val(data.Order.Ongkir);
                    $('#supplier').val(data.Order.SupplierID).select2({
                        theme: 'bootstrap-5'
                    }).trigger('change');
                    $('#tenggat').val(data.Order.DueDatePayOrder);

                    //Detail Order
                    var sum = 0;
                    for (i in data.Detail) {
                        sum += data.Detail[i].Price_Order * data.Detail[i].qty;

                        html = '<div id="item' + data.Detail[i].Product_ID + '">';
                        html += '<div class="row mt-3">';
                        html += '<div class="col-md-2">';
                        html += '<input type="hidden" name="id[]" value="' + data.Detail[i].Product_ID + '">';
                        html += '<input type="text" class="form-control fname" placeholder="' + data.Detail[i].Product_Name + '">';
                        /* html += '<span class="fname">' + data.Detail[i].Product_Name + '</span>'; */
                        html += '</div>';
                        html += '<div class="col-md-1">';
                        html += '<input type="text" class="form-control fqty a" min="1"  name="qty[]" value="' + data.Detail[i].qty + '" required>';
                        html += '</div>';
                        html += '<div class="col-md-2">';
                        html += '<input type="text" class="form-control a fharga" name="price[]" value="' + data.Detail[i].Price_BS + '" required>';
                        html += '</div>';
                        html += '<div class="col-md-2">';
                        html += '<input type="text" class="form-control" name="sellPrice[]" value="' + data.Detail[i].Price_Sales + '" required>';
                        html += '</div>';
                        html += '<div class="col-md-2">';
                        html += '<input type="text" class="form-control" value="' + data.Detail[i].Price_Sales2 + '" name="hj2[]">';
                        html += '</div>';
                        html += '<div class="col-md-2">';
                        html += '<input type="text" class="form-control" value="' + data.Detail[i].Price_Sales3 + '" name="hj3[]">';
                        html += '</div>';
                        html += '<div class="col-md-1">';
                        html += '<input type="text" class="form-control a fdsc" name="diskon[]" value="' + data.Detail[i].Diskon + '">';
                        html += '</div>';
                        html += '<div class="col-md-3"></div>';
                        html += '<div class="col-md-2">HPP. '+ data.Detail[i].Price_Order.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") +'</div>';
                        html += '<div class="col-md-2"></div>';
                        html += '<div class="col-md-2"><label class="mt-2" style="text-align:right">Sub Total</label></div>';
                        html += '<div class="col-md-2">';
                        html += '<input type="number" class="form-control price ftotal" name="total[]" value="' + data.Detail[i].Price_Order * data.Detail[i].qty + '" readonly>';
                        html += '</div>';
                        html += '<div class="col-md-1">';
                        html += '<button class="btn btn-sm btn-danger form-control" onclick="removeItem(' + data.Detail[i].Product_ID +')"><i class="fa fa-remove"></i></button>';
                        html += '</div>';
                        html += '</div>';
                        html += '</div>';

                        if ($('#item' + data.Detail[i].Product_ID).length > 0) {
                            alert('Item sudah ada!');
                        } else {
                            $('#list').append(html);
                            var price  = $(this).parent().parent().find('input[name="price[]"]');
                            var qty    = $(this).parent().parent().find('input[name="qty[]"]');
                            var total  = $(this).parent().parent().find('input[name="total[]"]');
                            var diskon = $(this).parent().parent().find('input[name="diskon[]"]');

                            total.val(qty.val() * (price.val() - diskon.val()));

                            var sum = 0;
                            $(".price").each(function() {
                                sum += +$(this).val();
                            });

                            sum += parseInt($('#ongkir').val());

                            $("#totalHarga").val('Rp. ' + sum.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."));
                            $("#grandTotal").val(sum);
                        }
                    }
                    $('#tunai').val(data.Order.Tunai);
                    $('#totalHarga').val(sum.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."));
                    $('#grandTotal').val(sum);
                }
            });

        }

        function itemListing(){
            id = $('#supplier').val();

            $("body").addClass("loading");
            $.ajax({
                type: "get",
                url: "/order-list",
                data: {'id':id},
                success: function(data) {
                    $('#itemList').attr('disabled', false);

                    var html = '<option selected disabled>Pilih Barang</option>';

                    for (i in data){
                        html += '<option value="' + data[i].Product_ID + '" ';
                        html += 'data-name="' + data[i].Product_Name + '" ';
                        html += 'data-sp1="'  + data[i].Sales_Price  + '" ';
                        html += 'data-sp2="'  + data[i].Sales_Price2 + '" ';
                        html += 'data-sp3="'  + data[i].Sales_Price3 + '" ';
                        html += 'data-odp="'  + data[i].Order_Price  + '" ';
                        html += 'data-pct="'  + data[i].Picture      + '" ';
                        html += 'class="opsi"';
                        html += '>';
                        html += data[i].Product_Code + '-' + data[i].Stock + '-' + data[i].Product_Name;
                        html += '</option>';
                    }

                    $('#itemList').html(html);
                    $("body").removeClass("loading");
                }
            });
        }

        $(document).ready(function () {
            $(window).keydown(function(event) {
                if (event.keyCode == 13) {
                    event.preventDefault();
                    return false;
                }
            });

            $('#itemList').select2()
            .on("select2:opening", () => ($(img).show(), onHighlight()))
            .on("select2:closing", () => ($(img).hide(), onHighlight()));
        });

        function onHighlight(event) {
            setTimeout(() => {
                // only for the "#example" select2
                const el = document.querySelector(`[id^="select2-itemList-"].select2-results__option--highlighted`);
                if (el) {
                // depending on the id of the original select, the value to slice differs
                    const value = el.id.split("-").slice(4).join("-"),
                    text = el.innerText;
                    pict = $('.opsi[value="'+value+'"]').data('pct');
                // set the image matching the text and value
                //console.log( 'data = ' + value);
                    img.src = window.location.origin + '/storage/' + pict ;
                }
            });
        }

        document.body.addEventListener("mouseenter", onHighlight, true);
        document.body.addEventListener("keydown", onHighlight, true);
    </script>

    <!-- DOM Manipulation For Cart-->
    <script>
        function addItem() {
            $('#label1').attr('hidden', false);
            $('#label2').attr('hidden', false);

            var id   = $('#itemList').val();
            var nm   = $("#itemList").select2().find(":selected").data("name");
            var sp1  = $("#itemList").select2().find(":selected").data("sp1" );
            var sp2  = $("#itemList").select2().find(":selected").data("sp2" );
            var sp3  = $("#itemList").select2().find(":selected").data("sp3" );
            var odp  = $("#itemList").select2().find(":selected").data("odp" );
            var html = '';

            html += '<div id="item' + id + '">';
            html += '<div class="row mt-3">';
            html += '<div class="col-md-2">';
            html += '<input type="hidden" name="id[]" value="' + id + '">';
            html += '<input type="text" class="form-control fname" value="' + nm + '" placeholder="' + nm + '">';
            html += '</div>';
            html += '<div class="col-md-1">';
            html += '<input type="text" class="form-control fqty a" id="QTY' + id + '" min="1" value="1" name="qty[]" required>';
            html += '</div>';
            html += '<div class="col-md-2">';
            html += '<input type="text" class="form-control a fharga" id="OP'+id+'" name="price[]"  value="' + odp + '" required>';
            html += '</div>';
            html += '<div class="col-md-2">';
            html += '<input type="text" class="form-control" onchange="hargaLebih($(this).val(),'+id+')" name="sellPrice[]" value="' + sp1 + '" required>';
            html += '</div>';
            html += '<div class="col-md-2">';
            html += '<input type="text" class="form-control" onchange="hargaLebih($(this).val(),'+id+')" name="hj2[]" value="' + sp2 + '" required>';
            html += '</div>';
            html += '<div class="col-md-2">';
            html += '<input type="text" class="form-control" onchange="hargaLebih($(this).val(),'+id+')" name="hj3[]" value="' + sp3 + '" required>';
            html += '</div>';
            html += '<div class="col-md-1">';
            html += '<input type="text" class="form-control a fdsc" name="diskon[]" min="0" value="0">';
            html += '</div>';
            html += '<div class="col-md-8"></div>';
            html += '<div class="col-md-1"><label class="mt-2">Sub Total</label></div>';
            html += '<div class="col-md-2">';
            html += '<input type="number" class="form-control price ftotal" name="total[]" readonly>';
            html += '</div>';
            html += '<div class="col-md-1">';
            html += '<button class="btn btn-sm btn-danger form-control" onclick="removeItem(' + id + ')"><i class="fa fa-remove"></i></button>';
            html += '</div>';
            html += '</div>';
            html += '</div>';

            if ($('#item' + id).length > 0) {
                alert('Item sudah ada!');
            } else {
                $('#list').append(html);
                $('#QTY' + id).focus();

                var price  = $('#item' + id).find('input[name="price[]"]');
                var qty    = $('#item' + id).find('input[name="qty[]"]');
                var total  = $('#item' + id).find('input[name="total[]"]');
                var diskon = $('#item' + id).find('input[name="diskon[]"]');

                total.val(qty.val() * (price.val() - diskon.val()));

                var sum = 0;
                $(".price").each(function() {
                    sum += +$(this).val();
                });

                sum += parseInt($('#ongkir').val());

                $("#totalHarga").val('Rp. ' + sum.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."));
                $("#grandTotal").val(sum);
            }
        }

        function hargaLebih(val, id){
            if(parseInt(val) < parseInt($('#OP' + id).val())){
                alert("Harga Jual Kurang Dari Harga Order, yaitu : " + val);
                $('.btn-save').attr('disabled', true);
            } else if(val == $('#OP' + id).val()){
                alert("Harga Sama Dengan Harga Order");
                $('.btn-save').attr('disabled', true);
            } else {
                $('.btn-save').attr('disabled', false);
            }
        }

        $('#ongkir').on('change', function () {
            if(!$(this).val()){
                $(this).val(0);

                var sum = 0;
                $(".price").each(function() {
                    sum += +$(this).val();
                });

                sum += parseInt($(this).val());

                $("#totalHarga").val('Rp. '  + sum.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."));
                $("#grandTotal").val(sum);
            }
        });

        $('#ongkir').on('keyup', function () {
            var sum = 0;
            $(".price").each(function() {
                sum += +$(this).val();
            });

            sum += parseInt($(this).val());

            $("#totalHarga").val('Rp. '  + sum.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."));
            $("#grandTotal").val(sum);
        });

        $(document).on('keyup', '.a', function(e) {

            var price  = $(this).parent().parent().find('input[name="price[]"]');
            var qty    = $(this).parent().parent().find('input[name="qty[]"]');
            var total  = $(this).parent().parent().find('input[name="total[]"]');
            var diskon = $(this).parent().parent().find('input[name="diskon[]"]');

            total.val(qty.val() * (price.val() - diskon.val()));

            var sum = 0;
            $(".price").each(function() {
                sum += +$(this).val();
            });

            sum += parseInt($('#ongkir').val());

            $("#totalHarga").val('Rp. ' + sum.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."));
            $("#grandTotal").val(sum);
        });

        $(document).on('change', '.a', function(e) {

            var price  = $(this).parent().parent().find('input[name="price[]"]');
            var qty    = $(this).parent().parent().find('input[name="qty[]"]');
            var total  = $(this).parent().parent().find('input[name="total[]"]');
            var diskon = $(this).parent().parent().find('input[name="diskon[]"]');

            total.val(qty.val() * (price.val() - diskon.val()));

            var sum = 0;
            $(".price").each(function() {
                sum += +$(this).val();
            });

            sum += parseInt($('#ongkir').val());

            $("#totalHarga").val('Rp. ' + sum.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."));
            $("#grandTotal").val(sum);
        });

        function removeItem(e) {
            $('#item' + e).remove();
            var sum = 0;
            $(".price").each(function() {
                sum += +$(this).val();
            });

            sum += parseInt($('#ongkir').val());

            $("#totalHarga").val('Rp. ' + sum.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."));
            $("#grandTotal").val(sum);
        }
    </script>

    <script>
        $('.btn-save-supplier').on('click', function () {
            $.ajax({
                type: "POST",
                url: "/order-supplier?_token=" + $('#_token').val(),
                data: $('#formSupplier').serialize(),
                success: function (response) {
                    swal.fire(response.message);

                    html = '<option selected disabled>Pilih Supplier</option>';

                    for (i in response.data){
                        html += '<option value="'+ response.data[i].SupplierID +'">'+ response.data[i].CompanyName +'</option>';
                    }

                    $('#supplier'       ).html(html);
                    $('#supplier'       ).select2();
                    $('#supplierProduct').html(html);
                    $('#supplierProduct').select2();

                    $('#modalSupplier').modal('hide');

                }
            });
        });

        $('.btn-save-ekspedisi').on('click', function () {
            $.ajax({
                type: "POST",
                url: "/order-ekspedisi?_token=" + $('#_token').val(),
                data: $('#formEkspedisi').serialize(),
                success: function (response) {
                    swal.fire(response.message);

                    html = '<option selected disabled>Pilih Ekspedisi</option>';

                    for (i in response.data){
                        html += '<option value="'+ response.data[i].EkspedisiId +'">'+ response.data[i].EkspedisiNama +'</option>';
                    }

                    $('#Ekspedisi').html(html);
                    $('#Ekspedisi').select2();

                    $('#modalEkspedisi').modal('hide');

                }
            });
        });

        $('.btn-save-product').on('click', function () {
            $.ajax({
                type: "POST",
                url: "/order-product?_token=" + $('#_token').val(),
                data: $('#formProduct').serialize(),
                success: function (response) {
                    swal.fire(response.message);
                    itemListing();

                    $('#modalProduk').modal('hide');
                }
            });
        });
    </script>
@endsection
