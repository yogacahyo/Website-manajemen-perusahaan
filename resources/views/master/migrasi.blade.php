@extends('layout.master')
@section('title', 'Migrasi Produk')
@section('content')

<form action="/migrasi-store" method="GET">
    @csrf
    <div class="card border-0 shadow mb-4" id="inserts" hidden>
        <div class="card-body">
            <p><strong>Migrasi Produk</strong></p>
            <div class="divider"></div>
            <div class="row">
                <div class="col-md-3">
                    <label>Produk</label>
                    <select type="text" class="form-control select2" name="produk" id="produk" onchange="stockCheck()">
                        <option selected disabled>Pilih Produk</option>
                        @foreach ($prod as $p)
                            <option value="{{ $p->Product_ID }}">{{ $p->Product_Name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label>Gudang Tujuan</label>
                    <select type="text" name="gudang" onchange="stockCheck()" class="form-control select2" id="gudang" required>
                        <option value="Gudang Utama">Gudang 2</option>
                        <option value="Gudang ke-2">Gudang 1</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label>Asal</label>
                    <input type="text" class="form-control bg-white" id="stockA" readonly>
                </div>
                <div class="col-md-2">
                    <label>Kuantitas</label>
                    <input type="number" class="form-control" name="qty" id="qty" min="0" value="0">
                </div>
                <div class="col-md-2">
                    <label>Petugas</label>
                    <select type="text" class="form-control select2" name="kurir">
                        @foreach ($emps as $e)
                            <option value="{{$e->EmployeeID}}">{{$e->EmployeeName}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-1">
                    <label>Pindah</label>
                    <button type="submit" class="btn btn-info btn-sm form-control"><i class="fa fa-truck"></i></button>
                    <div><br></div>
                     <button type="reset" class="btn btn-danger btn-sm" onclick="select()"><i class="fa fa-remove"></i>Batal</button>
                </div>
            </div>
        </div>
    </div>
</form>

    <div class="card border-0 shadow mb-4" id="selects">
        <div class="card-body">
            <p>
                <strong>
                    Riwayat Migrasi Produk
                </strong>
            </p>
            <div class="divider"></div>
            <button class="btn btn-sm shadow btn-primary mb-4" onclick="insert()"><i class="fa fa-plus"></i> Migrasi</button>
            <table class="table table-striped dt-responsive" id="datatable">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal & Jam</th>
                        <th>Produk</th>
                        <th>Gudang Asal</th>
                        <th>Gudang Tujuan</th>
                        <th>Kuantitas</th>
                        <th>Nama Kurir</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <td></td>
                        <th class="th">Tanngal & Jam</th>
                        <th class="th">Produk</th>
                        <th class="th">Gudang Asal</th>
                        <th class="th">Gudang Tujuan</th>
                        <th class="th">Kuantitas</th>
                        <th class="th">Nama Kurir</th>
                    </tr>
                </tfoot>
                <tbody>
                    @foreach ($migs as $m)
                        <tr>
                            <td>{{$loop->index + 1}}</td>
                            <td>{{$m->created_at}}</td>
                            <td>{{$m->Product_Name}}</td>
                            <td>{{$m->OriginWH}}</td>
                            <td>{{$m->DestinationWH}}</td>
                            <td>{{$m->Quantity}}</td>
                            <td>{{$m->EmployeeName}}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

<script>
    $(document).ready(function () {
        console.clear();
    });

    function insert() {
            $('#inserts').attr('hidden', false);
            $('#selects').attr('hidden', true);
        }

    function stockCheck(){
        $.ajax({
            type: "GET",
            url: "/migrasi-stock",
            data: {
                'Barang' : $('#produk').val(),
                'Gudang' : $('#gudang').val()
            },
            success: function (data) {
                $('#stockA').val(data.GudangStock);
                $('#qty'  ).attr('max', data.GudangStock);
            }
        });
    }
</script>
@endsection
