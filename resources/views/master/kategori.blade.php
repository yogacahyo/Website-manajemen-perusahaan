@extends('layout.master')
@section('title', 'Kategori Produk')
@section('content')

    <div class="card border-0 shadow mb-4" id="selects">
        <div class="card-body">
            <p>
                <strong>
                    Master Kategori
                </strong>
            </p>
            <div class="divider"></div>
            <button class="btn btn-sm shadow btn-primary mb-4" onclick="insert()"><i class="fa fa-plus"></i> Kategori</button>
            <table class="table table-striped shadow dt-responsive" id="datatable">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Opsi</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <td></td>
                        <th class="th">Nama Kategori</th>
                        <th class="th">Deskripsi</th>
                        <td></td>
                    </tr>
                </tfoot>
                <tbody>
                    @foreach ($kategori as $k)
                    <div hidden>
                        <p id="id{{ $k->Category_ID }}">{{ $k->Category_ID }}</p>
                        <p id="nama{{ $k->Category_ID }}">{{ $k->Category_Name }}</p>
                        <p id="deskripsi{{ $k->Category_ID }}">{{ $k->Description }}</p>
                    </div>
                        <tr>
                            <td>{{ $loop->index + 1 }}</td>
                            <td>{{ $k->Category_Name }}</td>
                            <td>{{ $k->Description ? $k->Description : '-' }}</td>
                            <td>
                                <a class="btn-sm shadow" data-toggle="tooltip" data-placement="top" title="Edit" onclick="update({{ $k->Category_ID }})"><i
                                    class="fa fa-edit text-success"></i></a>
                                {{-- <a href="/master-produk/visible/{{ $k->Category_ID }}" class="btn-sm shadow" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fa fa-eye text-info"></i></a> --}}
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
            <form action="/master-kategori/store" method="post">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <label>Nama Kategori</label>
                        <input type="text" name="nama" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label>Deskripsi</label>
                        <input type="text" name="deskripsi" class="form-control">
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
                    Edit Kategori
                </strong>
            </p>
            <div class="divider"></div>
            <form action="/master-kategori/update" method="post">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <label>Nama Kategori</label>
                        <input type="hidden" name="id" id="id">
                        <input type="text" name="nama" id="nama" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label>Deskripsi</label>
                        <input type="text" name="deskripsi" id="deskripsi" class="form-control">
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
            $('#id'       ).val($('#id'        + i).text());
            $('#nama'     ).val($('#nama'      + i).text());
            $('#deskripsi').val($('#deskripsi' + i).text());
        }
    </script>

@endsection
