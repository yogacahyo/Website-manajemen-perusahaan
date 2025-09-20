@extends('layout.master')
@section('title', 'Satuan Produk')
@section('content')

    <div class="card border-0 shadow mb-4" id="selects">
        <div class="card-body">
            <p>
                <strong>
                    Master Satuan
                </strong>
            </p>
            <div class="divider"></div>
            <button class="btn btn-sm shadow btn-primary mb-4" onclick="insert()"><i class="fa fa-plus"></i> Satuan</button>
            <table class="table table-striped shadow dt-responsive" id="datatable">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Satuan</th>
                        <th>Opsi</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <td></td>
                        <th class="th">Nama Satuan</th>
                        <td class="th"></td>
                    </tr>
                </tfoot>
                <tbody>
                    @foreach ($satuan as $s)
                    <div hidden>
                        <p id="id{{   $s->UOM_ID }}">{{ $s->UOM_ID   }}</p>
                        <p id="nama{{ $s->UOM_ID }}">{{ $s->UOM_Name }}</p>
                    </div>
                        <tr>
                            <td>{{ $loop->index + 1 }}</td>
                            <td>{{ $s->UOM_Name }}</td>
                            <td>
                                <a class="btn-sm shadow" data-toggle="tooltip" data-placement="top" title="Edit" onclick="update({{ $s->UOM_ID }})"><i
                                    class="fa fa-edit text-success"></i></a>
                                {{-- <a href="/master-produk/visible/{{ $s->UOM_ID }}" class="btn-sm shadow"><i class="fa fa-eye text-info"></i></a> --}}
                            </td>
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
                    Tambah Kategori
                </strong>
            </p>
            <div class="divider"></div>
            <form action="/master-satuan/store" method="post">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <label>Nama Satuan</label>
                        <input type="text" name="nama" class="form-control">
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-info btn-sm"><i class="fa fa-save"></i>
                            Simpan</button>
                        <button type="reset" class="btn btn-danger btn-sm" onclick="select()"><i class="fa fa-remove"></i>
                            Batal</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow mb-4" id="updates" hidden>
        <div class="card-body">
            <p>
                <strong>
                    Edit Satuan
                </strong>
            </p>
            <div class="divider"></div>
            <form action="/master-satuan/update" method="post">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <label>Nama Satuan</label>
                        <input type="hidden" name="id" id="id">
                        <input type="text" name="nama" id="nama" class="form-control">
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-12">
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
        $(function () {
            $('[data-toggle="tooltip"]').tooltip()
        })

        function insert() {
            $('#inserts').attr('hidden', false);
            $('#selects').attr('hidden', true);
            $('#updates').attr('hidden', true);
        }

        function select() {
            $('#selects').attr('hidden', false);
            $('#inserts').attr('hidden', true);
            $('#updates').attr('hidden', true);
        }

        function update(i) {
            $('#updates').attr('hidden', false);
            $('#inserts').attr('hidden', true);
            $('#selects').attr('hidden', true);

            //Isian Data Untuk Edit
            $('#id'  ).val($('#id'   + i).text());
            $('#nama').val($('#nama' + i).text());
        }
    </script>

@endsection
