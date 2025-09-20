@extends('layout.master')
@section('title', 'Transaksi lain-lain')
@section('content')

    <div class="card shadow mb-4 mt-4" id="inserts" hidden>
        <div class="card-body">
            <strong>
                <p>Tambah Data Transaksi</p>
            </strong>
            <div class="divider"></div>
            <form action="" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-3">
                        <label>Tanggal</label>
                        <input type="date" class="form-control" name="tanggalTransaksi"
                            value="{{ old('tanggalTransaksi') }}">
                    </div>
                    <div class="col-md-3">
                        <label>Transaksi</label>
                        <input type="text" class="form-control" name="transaksi" value="{{ old('transaksi') }}">
                    </div>
                    <div class="col-md-3">
                        <label>Jumlah</label>
                        <input type="text" class="form-control" name="jumlah" value="{{ old('jumlah') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="text-white">Save Button</label>
                        <button type="submit" class="btn btn-info btn-sm"><i class="fa fa-save"></i> Simpan</button>
                        <button type="reset" class="btn btn-danger btn-sm" onclick="view()"><i class="fa fa-remove"></i>
                            Batal</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4 mt-4" id="updates" hidden>
        <div class="card-body">
            <strong>
                <p>Edit Data Transaksi</p>
            </strong>
            <div class="divider"></div>
            <form action="" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-3">
                        <label>Tanggal</label>
                        <input type="date" class="form-control" name="tanggalTransaksi"
                            value="{{ old('tanggalTransaksi') }}" id="tanggalTransaksi">
                    </div>
                    <div class="col-md-3">
                        <label>Transaksi</label>
                        <input type="text" class="form-control" name="transaksi" value="{{ old('transaksi') }}"
                            id="transaksi">
                    </div>
                    <div class="col-md-3">
                        <label>Jumlah</label>
                        <input type="text" class="form-control" name="jumlah" value="{{ old('jumlah') }}" id="jumlah">
                    </div>
                    <div class="col-md-2">
                        <label class="text-white">Save Button</label>
                        <button type="submit" class="btn btn-info btn-sm"><i class="fa fa-save"></i> Simpan</button>
                        <button type="reset" class="btn btn-danger btn-sm" onclick="view()"><i class="fa fa-remove"></i>
                            Batal</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4 mt-4" id="selects">
        <div class="card-body">
            <strong>
                <p>Transaksi lain-lain</p>
            </strong>
            <div class="divider"></div>
            <button class="btn btn-primary mb-4 shadow btn-sm" onclick="add()"><i class="fa fa-plus"></i> Transaksi</button>
            <table class="table table-striped dt-responsive" id="datatable">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Transaksi</th>
                        <th>Jumlah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>11-1-1991</td>
                        <td>Transaksi Apa</td>
                        <td>Rp.1000.000</td>
                        <td>
                            <a class="btn-sm shadow"><i class="fa fa-edit text-success"></i></a>
                            <a class="btn-sm shadow"><i class="fa fa-trash text-danger"></i></a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function add(){
            $('#selects').attr('hidden', true);
            $('#inserts').attr('hidden', false);
            $('#updates').attr('hidden', true);
        }

        function view(){
            $('#selects').attr('hidden', false);
            $('#inserts').attr('hidden', true);
            $('#updates').attr('hidden', true);
        }

        function edit(i){
            $('#selects').attr('hidden', true);
            $('#inserts').attr('hidden', true);
            $('#updates').attr('hidden', false);
        }
    </script>
@endsection
