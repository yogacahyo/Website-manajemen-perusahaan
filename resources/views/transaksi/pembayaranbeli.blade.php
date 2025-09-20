@extends('layout.master')
@section('title', 'Pembayaran')
@section('content')

<div class="card border-0 shadow mb-4" id="views">
    <div class="card-body">
        <p>
            <strong>
                Daftar Hutang Nota Pembelian
            </strong>
        </p>
        <div class="divider"></div>
        <button class="btn btn-sm btn-primary mb-3" onclick="adds()"><i class="fa fa-plus"></i> Bayar</button>
        <button class="btn btn-sm btn-primary mb-3" onclick="adds1()"><i class="fa fa-history"></i> Riwayat</button>
        <table class="table table-striped shadow dt-responsive" id="datatable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Supplier</th>
                    <th>No Nota</th>
                    <th>Tanggal</th>
                    <th>Tenggat</th>
                    <th>GrandTotal</th>
                    <th>Tunai</th>
                    <th>Terbayar</th>
                    <th>Sisa</th>
                    <th>Bayar</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <td></td>
                    <th>Supplier</th>
                    <th>No Nota</th>
                    <th>Tanggal</th>
                    <th>Tenggat</th>
                    <th>GrandTotal</th>
                    <th>Tunai</th>
                    <th>Terbayar</th>
                    <th>Sisa</th>
                    <td></td>
                </tr>
            </tfoot>
            <tbody>
                @foreach ($Debt as $d)
                <tr>
                    <td>{{ $loop->index +1}}</td>
                    <td>{{ $d->CompanyName }}</td>
                    <td>{{ $d->No_Nota }}</td>
                    <td>{{ substr($d->OrderDate, 0, 10) }}</td>
                    <td>{{ $d->DueDatePayOrder }}</td>
                    <td>Rp. {{ number_format($d->GrandTotalOrder, 0, '', '.') }}</td>
                    <td>Rp. {{ number_format($d->Tunai, 0, '', '.') }}</td>
                    <td>Rp. {{ number_format($d->Terbayar, 0, '', '.') }}</td>
                    <td>Rp. {{ number_format($d->GrandTotalOrder - $d->Tunai - $d->Terbayar, 0, '', '.') }}</td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-success rounded shadow" onclick="pay({{ $d->SupplierID }}, {{ $d->Order_ID }})">
                            <i class="fa fa-money text-white"></i>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card border-0 shadow mb-4" id="show" hidden>
    <div class="card-body">
        <p>
            <strong>
                History Pembayaran Nota Pembelian
            </strong>
        </p>
        <div class="divider"></div>
        <table class="table table-striped shadow" id="datatable2">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Supplier</th>
                    <th>No Nota</th>
                    <th>Tanggal</th>
                    <th>Jumlah Bayar</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($Payment as $p)
                <tr>
                    <td>{{$loop->index +1}}</td>
                    <td>{{$p->CompanyName}}</td>
                    <td>{{$p->No_Nota}}</td>
                    <td>{{$p->pay_date}}</td>
                    <td>Rp. {{number_format($p->pay_nominal, 0, '', '.')}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="row mt-3">
            <div class="col-md-12">
                <button type="reset" class="btn btn-danger btn-sm" style="float:right; margin-left:12px" onclick="batal()">
                    <i class="fa fa-remove"></i> Kembali</button>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow mb-4" id="inserts" hidden>
    <div class="card-body">
        <p>
            <strong>
                Pembayaran Nota Pembelian
            </strong>
        </p>
        <div class="divider"></div>
        <form action="/pembayaranbeli/store" method="post">
            @csrf
            <div class="row">
                <div class="col-md-2">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="{{ \Carbon\Carbon::now('Asia/Jakarta')->format('Y-m-d') }}">
                </div>
                <div class="col-md-3">
                    <label>Supplier</label>
                    <select type="text" name="supplier" class="form-control select2" id="supp" onchange="nota()" required>
                        <option selected disabled>Pilih Supplier</option>
                        @foreach ($Supplier as $s)
                        <option value="{{ $s->SupplierID }}" {{ old('supplier') == $s->SupplierID ? 'selected' : '' }}>{{ $s->CompanyName }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label>No Nota</label>
                    <select name="nonota" class="form-control select2" id="notas" onchange="details()" required disabled>
                        <option selected disabled>Pilih Nota</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label>Jumlah Bayar</label>
                    <input type="number" name="jumlahbayar" id="bayar" class="form-control" min="0">
                </div>
                <div class="col-md-2">
                    <label>Jumlah Tagihan</label>
                    <input type="text" class="form-control" id="GTotal" disabled>
                </div>
            </div>
            <div class="row">
                <div id="detailnota"></div>
            </div>
            <div class="row mt-3">
                <div class="col-md-12">
                    <button type="reset" class="btn btn-danger btn-sm" style="float:right; margin-left:12px" onclick="batal()">
                        <i class="fa fa-remove"></i> Batal</button>
                    <button type="submit" id="saveButton" class="btn btn-info btn-sm" style="float:right">
                        <i class="fa fa-save"></i> Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow mb-4" id="updates" hidden>
    <div class="card-body">
        <p>
            <strong>
                Edit pembayaran nota pembelian
            </strong>
        </p>
        <div class="divider"></div>
        <form action="/master-customer/update" method="post">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <label>Supplier</label>
                    <select type="text" name="supplier" class="form-control select2" id="supplier" required>
                        <option selected disabled></option>
                        @foreach ($Supplier as $s)
                        <option value="{{ $s->SupplierID }}" {{ old('supplier') == $s->SupplierID ? 'selected' : '' }}>{{ $s->CompanyName }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label>No Nota</label>
                    <input type="hidden" name="id" id="id">
                    <select name="nonota" id="nonota" class="form-control select2" required>
                        <option selected disabled>Pilih Nota</option>
                        <option value="0">Nota 1</option>
                        <option value="1">Nota 2</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <label>Jumlah Bayar</label>
                    <input type="text" name="jumlahbayar" id="jumlahbayar" class="form-control">
                </div>
                <div class="col-md-4">
                    <label>Tanggal</label>
                    <input type="date" name="tanngal" id="tanggal" class="form-control" value="{{ \Carbon\Carbon::now('Asia/Jakarta')->format('Y-m-d') }}">
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-md-8">
                    <button type="submit" class="btn btn-info btn-sm"><i class="fa fa-save"></i>
                        Simpan</button>
                    <button type="reset" class="btn btn-danger btn-sm" onclick="select()"><i class="fa fa-remove"></i>
                        Batal</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    var tagihan = 0;

    $('#bayar').on('keyup', function() {
        if ($(this).val() > tagihan) {
            alert("Pembayaran melebihi tagihan.");
            $('#saveButton').attr('disabled', true);
        } else {
            $('#saveButton').attr('disabled', false);
        }
    });

    function adds() {
        $('#inserts').attr('hidden', false);
        $('#updates').attr('hidden', true);
        $('#views').attr('hidden', true);
    }

    function adds1() {
        $('#inserts').attr('hidden', true);
        $('#updates').attr('hidden', true);
        $('#show').attr('hidden', false);
        $('#views').attr('hidden', true);
    }

    function nota() {

        $('#notas').attr('disabled', false);

        $.ajax({
            type: "get"
            , url: "/pembayaranbeli-nota"
            , data: {
                'id': $('#supp').val()
            }
            , success: function(response) {
                var html = "<option selected disabled>Pilih Nota</option>";

                console.log(response)

                for (i in response) {
                    html += '<option value="' + response[i].Order_ID + '">' + response[i].No_Nota + '</option>';
                }

                $('#notas').html(html);
            }
        });
    };

    function details() {
        $.ajax({
            type: "get"
            , url: "/pembayaranbeli-detail"
            , data: {
                id: $('#notas').val()
            }
            , success: function(data) {

                total = 0;

                html = '<table class="table table-striped"><thead><tr><th>No</th><th>Nama Barang</th><th>Jumlah</th><th>Qty Return</th><th>Harga</th><th>Sub Total</th></tr></thead><tbody>';
                for (i in data.nota) {
                    html += '<tr>';
                    html += '<td>' + i + 1 + '</td>';
                    html += '<td>' + data.nota[i].Product_Name + '</td>';
                    html += '<td>' + data.nota[i].Order_Qty + '</td>';
                    html += '<td>' + data.nota[i].Qty_Return + '</td>';
                    html += '<td>' + data.nota[i].Price_Order.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '</td>';
                    html += '<td>' + ((data.nota[i].Price_Order * data.nota[i].Order_Qty) - data.nota[i].SubTotalNominalReturn).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '</td>';
                    html += '</tr>';

                    total += data.nota[i].Price_Order * data.nota[i].Order_QTY;
                }
                html += '</tbody></table>';
                total = total - data.total;
                tagihan = parseInt(data.nota[0].Tagihan);
                $('#detailnota').html(html);
                $('#GTotal').val('Rp.' + (data.nota[0].Tagihan).toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."));
                $("input").attr({
                    "max": total
                    , "min": 0
                });
            }
        });
    }

    function batal() {
        $('#views').attr('hidden', false);
        $('#inserts').attr('hidden', true);
        $('#updates').attr('hidden', true);
        $('#show').attr('hidden', true);
    }

    function pay(supp, nota){
        adds();
        $('#supp' ).val(supp).trigger('change');
        setTimeout(function() {
            $('#notas').val(nota).trigger('change');
        }, 2000);
    }
</script>
@endsection
