@extends('layout.master')
@section('title', 'Pembayaran')
@section('content')

    <div class="card border-0 shadow mb-4" id="views">
        <div class="card-body">
            <p>
                <strong>
                    Daftar Piutang Nota Penjualan
                </strong>
            </p>
            <div class="divider"></div>
            {{-- <button class="btn btn-sm btn-primary mb-3" onclick="adds()"><i class="fa fa-plus"></i> Bayar</button> --}}
            <button class="btn btn-sm btn-primary mb-3" onclick="adds1()"><i class="fa fa-history"></i> Riwayat</button>
            <div class="table-responsive">
                <table class="table table-striped shadow nowrap" id="datatable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Bayar</th>
                            <th>Salesman</th>
                            <th>Kota</th>
                            <th>Customer</th>
                            <th>No Nota</th>
                            <th>Tanggal</th>
                            <th>Tenggat</th>
                            <th>GrandTotal</th>
                            <th>Tunai</th>
                            <th>Terbayar</th>
                            <th>Sisa</th>
                            <th>Metode</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <td>Search</td>
                            <td></td>
                            <th>Salesman</th>
                            <th>Kota</th>
                            <th>Customer</th>
                            <th>No Nota</th>
                            <th>Tanggal</th>
                            <th>Tenggat</th>
                            <th>GrandTotal</th>
                            <th>Tunai</th>
                            <th>Terbayar</th>
                            <th>Sisa</th>
                            <th>Metode</th>
                            <th>Keterangan</th>
                        </tr>
                    </tfoot>
                    <tbody>
                        @foreach ($Debt as $d)
                            <tr>
                                <td>{{ $loop->index + 1 }}</td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-success rounded shadow"
                                        onclick="pay({{ $d->CustomerID }}, {{ $d->Sales_ID }}, '{{ $d->No_Nota_Sales }}')">
                                        <i class="fa fa-money text-white"></i>
                                    </button>
                                </td>
                                <td>{{ $d->SalesmanName }}</td>
                                <td>{{ $d->Kota }}</td>
                                <td>{{ $d->CustomerStore }}</td>
                                <td>{{ $d->No_Nota_Sales }}</td>
                                <td>{{ substr($d->Sales_Date, 0, 10) }}</td>
                                <td>{{ $d->ETP }}</td>
                                <td>Rp. {{ number_format($d->GrandTotalSale, 0, '', '.') }}</td>
                                <td>Rp. {{ number_format($d->Tunai, 0, '', '.') }}</td>
                                <td>Rp. {{ number_format($d->Terbayar, 0, '', '.') }}</td>
                                <td>Rp. {{ number_format($d->GrandTotalSale - $d->Tunai - $d->Terbayar, 0, '', '.') }}</td>
                                <td>{{ $d->metode_pembayaran }}</td>
                                <td>{{ $d->keterangan }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow mb-4" id="show" hidden>
        <div class="card-body">
            <p>
                <strong>
                    Pembayaran Nota Penjualan
                </strong>
            </p>
            <div class="divider"></div>

            <table class="table table-striped shadow" id="datatable2">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Customer</th>
                        <th>No Nota</th>
                        <th>Tanggal</th>
                        <th>Metode</th>
                        <th>Jumlah Bayar</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($Payment as $p)
                        <tr>
                            <td>{{ $loop->index + 1 }}</td>
                            <td>{{ $p->CustomerStore }}</td>
                            <td>{{ $p->No_Nota_Sales }}</td>
                            <td>{{ $p->pay_date }}</td>
                            <td>{{ $p->metode_pembayaran }}</td>
                            <td>Rp. {{ number_format($p->pay_nominal, 0, '', '.') }}</td>
                            <td>{{ $p->keterangan }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="row mt-3">
                <div class="col-md-12">
                    <button type="reset" class="btn btn-danger btn-sm" style="float:right; margin-left:12px"
                        onclick="batal()">
                        <i class="fa fa-remove"></i> Kembali</button>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow mb-4" id="inserts" hidden>
        <div class="card-body">
            <p>
                <strong>
                    Pembayaran Nota Penjualan
                </strong>
            </p>
            <div class="divider"></div>
            <form action="/pembayaranjual/store" method="post">
                @csrf
                <div class="row">
                    <div class="col-md-2">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control"
                            value="{{ \Carbon\Carbon::now('Asia/Jakarta')->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-5">
                        <label>Customers</label>
                        <select type="text" name="customer" id="customers" class="form-control select2" required>
                            <option selected disabled>Pilih Customer</option>
                            @foreach ($Customer as $c)
                                <option value="{{ $c->CustomerID }}" {{ old('customer') == $c->CustomerID ? 'selected' : '' }}>
                                    {{ $c->CustomerStore }} - {{ $c->Kota ? $c->Kota : ''  }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label>No Nota</label>
                        {{-- <select name="nonota" class="form-control select2" id="notas" onchange="details()" required
                            disabled>
                            <option selected disabled>Pilih Nota</option>
                        </select> --}}
                        <input type="text" name="nonota" class="form-control" id="notas" onchange="details()" required hidden>
                        <input type="text" class="form-control" id="noinv">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-2">
                        <label>Metode Pembayaran</label>
                        <select type="text" name="metode" class="form-control select2" id="metode" required>
                            <option selected disabled>Pilih Metode</option>
                            <option>Transfer</option>
                            <option>Cash</option>
                            <option>Cek</option>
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
                    <div class="col-md-4">
                        <label>Keterangan</label>
                        <textarea name="ket" rows="6" class="form-control" placeholder="{{ old('ket') }}"></textarea>
                    </div>
                    <div class="col-md-8">
                        <div id="detailnota"></div>
                    </div>
                    <div class="divider mt-3 mb-3"></div>
                    <div class="col-md-12">
                        <p>History Pembayaran</p>
                        <div id="historypembayaran"></div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-12">
                        <button type="reset" class="btn btn-danger btn-sm" style="float:right; margin-left:12px"
                            onclick="batal()">
                            <i class="fa fa-remove"></i> Batal</button>
                        <button type="submit" id="saveButton" class="btn btn-info btn-sm" style="float:right">
                            <i class="fa fa-save"></i> Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <table class="table-striped">

    <div class="card border-0 shadow mb-4" id="updates" hidden>
        <div class="card-body">
            <p>
                <strong>
                    Edit pembayaran nota penjualan
                </strong>
            </p>
            <div class="divider"></div>
            <form action="/master-customer/update" method="post">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <label>Customers</label>
                        <select type="text" name="customer" class="form-control" id="customer" required>
                            <option selected disabled></option>
                            @foreach ($Customer as $c)
                                <option value="{{ $c->CustomerID }}" {{ old('customer') == $c->CustomerID ? 'selected' : '' }}>
                                    {{ $c->CustomerStore }} - {{ $c->Kota ? $c->Kota : ''  }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label>No Nota</label>
                        <input type="hidden" name="id" id="id">
                        <input type="text" name="nonota" id="nonota" class="form-control" required>
                        {{-- <select name="nonota" id="nonota" class="form-control select2" required>
                            <option selected disabled>Pilih Nota</option>
                            <option value="0">Nota 1</option>
                            <option value="1">Nota 2</option>
                        </select> --}}
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-2">
                        <label>Metode Pembayaran</label>
                        <select type="text" name="metode" class="form-control select2" id="metodes" required>
                            <option selected disabled>Pilih Metode</option>
                            <option>Transfer</option>
                            <option>Cash</option>
                            <option>Cek</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label>Jumlah Bayar</label>
                        <input type="text" name="jumlahbayar" id="jumlahbayar" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label>Tanggal</label>
                        <input type="date" name="tanngal" id="tanggal" class="form-control"
                            value="{{ \Carbon\Carbon::now('Asia/Jakarta')->format('Y-m-d') }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <label>Keterangan</label>
                        <textarea name="ket" rows="6" class="form-control" id="ket" placeholder="{{ old('ket') }}"></textarea>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-8">
                        <button type="submit" class="btn btn-info btn-sm"><i class="fa fa-save"></i>
                            Simpan</button>
                        <button type="reset" class="btn btn-danger btn-sm" onclick="select()"><i
                                class="fa fa-remove"></i>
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
            $('#views').attr('hidden', true);
            $('#show').attr('hidden', false);
        }

        function nota() {

            $('#notas').attr('disabled', false);

            $.ajax({
                type: "get",
                url: "/pembayaranjual-nota",
                data: {
                    'id': $('#customers').val()
                },
                success: function(response) {
                    console.log(response);
                    var html = "<option selected disabled>Pilih Nota</option>";

                    for (i in response) {
                        html += '<option value="' + response[i].Sales_ID + '">' + response[i].No_Nota_Sales +
                            '</option>';
                    }

                    $('#notas').html(html);
                }
            });
        };

        function details() {
            $.ajax({
                type: "get",
                url: "/pembayaranjual-detail",
                data: {
                    id: $('#notas').val()
                },
                success: function(data) {
                    console.log(data);

                    total = 0;
                    hist  = '';
                    html  = '<table class="table table-striped"><thead><tr><th>No</th><th>Nama Barang</th><th>Jumlah</th><th>Qty Return</th><th>Harga</th><th>Sub Total</th></tr></thead><tbody>';

                    for (i in data.nota) {
                        html += '<tr>';
                        html += '<td>' + i + 1 + '</td>';
                        html += '<td>' + data.nota[i].Product_Name + '</td>';
                        html += '<td>' + data.nota[i].Sales_Qty + '</td>';
                        html += '<td>' + data.nota[i].Qty_Return + '</td>';
                        html += '<td>' + data.nota[i].Sales_Price.toString().replace(/\B(?=(\d{3})+(?!\d))/g,
                            ".") + '</td>';
                        html += '<td>' + ((data.nota[i].Sales_Price * data.nota[i].Sales_Qty) - data.nota[i]
                                .SubTotalNominalReturn).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") +
                            '</td>';
                        html += '</tr>';

                        console.log()

                        total += data.nota[i].Sales_Price * data.nota[i].Sales_Qty;
                    }

                    html += '</tbody></table>';
                    total = total - data.total;
                    tagihan = parseInt(data.nota[0].Tagihan);

                    c = 1;
                    for (i in data.pembayaran){
                        hist += `
                        <tr>
                            <td>` + c                                    + `</td>
                            <td>` + data.pembayaran[i].pay_date          + `</td>
                            <td>` + data.pembayaran[i].pay_nominal       + `</td>
                            <td>` + data.pembayaran[i].metode_pembayaran + `</td>
                            <td>` + data.pembayaran[i].keterangan        + `</td>
                        </tr>
                        `;
                        c++;
                    }

                    hist = `
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Tanggal Pembayaran</th>
                                        <th>Jumlah</th>
                                        <th>Metode</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    `+hist+`
                                </tbody>
                            </table>
                    `;

                    $('#historypembayaran').html(hist);
                    $('#detailnota').html(html);
                    $('#GTotal').val('Rp.' + data.nota[0].Tagihan.toString().replace(/\B(?=(\d{3})+(?!\d))/g,
                        "."));
                    $("input").attr({
                        "max": total,
                        "min": 0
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

        function pay(cust, nota, invoice) {
            adds();
            $('#customers').val(cust   ).trigger('change');
            $('#notas'    ).val(nota   ).trigger('change');
            $('#noinv'    ).val(invoice).trigger('change');
        }
    </script>

@endsection
