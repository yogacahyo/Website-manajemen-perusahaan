@extends('layout.master')
@section('title', 'Master Ekspedisi')
@section('content')

    <div class="card border-0 shadow mb-4" id="selects">
        <div class="card-body">
            <p>
                <strong>
                    Ekspedisi
                </strong>
            </p>
            <div class="divider"></div>
            <button class="btn btn-sm shadow btn-primary mb-4" onclick="insert()"><i class="fa fa-plus"></i> Ekspedisi</button>
            <table class="table table-striped shadow dt-responsive" id="datatable">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Ekspedisi</th>
                        <th>Alamat Ekspedisi</th>
                        <th>Jurusan</th>
                        <th>Opsi</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <td></td>
                        <th>Nama Ekspedisi</th>
                        <th>Alamat Ekspedisi</th>
                        <th>Jurusan</th>
                        <td></td>
                    </tr>
                </tfoot>
                <tbody>
                    @foreach ($ekspedisi as $e)
                    <div hidden>
                        <p id="id{{ $e->EkspedisiId }}">{{ $e->EkspedisiId }}</p>
                        <p id="namaEks{{ $e->EkspedisiId }}">{{ $e->EkspedisiNama }}</p>
                        <p id="kodeEks{{ $e->EkspedisiId }}">{{ $e->EKspedisiKode }}</p>
                        <p id="jurEks{{ $e->EkspedisiId }}">{{ $e->Jurusan }}</p>
                    </div>
                        <tr>
                            <td>{{ $loop->index + 1 }}</td>
                            <td>{{ $e->EkspedisiNama }}</td>
                            <td>{{ $e->EKspedisiKode }}</td>
                            <td>{{ $e->Jurusan }}</td>
                            <td>
                                <button type="button" class="btn btn-sm shadow" data-toggle="tooltip" data-placement="top" title="Edit" onclick="update({{$e->EkspedisiId}})"><i class="fa fa-edit text-success"></i></button>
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
                    Tambah Ekspedisi
                </strong>
            </p>
            <div class="divider"></div>
            <form action="/master-ekspedisi/store" method="post">
                @csrf
                <div class="row">
                    <div class="col-md-4">
                        <label>Nama Ekspedisi</label>
                        <input type="text" name="namaEks" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label>Alamat Ekspedisi</label>
                        <input type="text" name="kodeEks" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label>Jurusan</label>
                        <input type="text" name="jurEks" class="form-control">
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

    <div class="card border-0 shadow mb-4" id="updates" hidden>
        <div class="card-body">
            <p>
                <strong>
                    Edit Ekspedisi
                </strong>
            </p>
            <div class="divider"></div>
            <form action="/master-ekspedisi/update" method="post">
                @csrf
                <div class="row">
                    <div class="col-md-4">
                        <label>Nama Ekspedisi</label>
                        <input type="hidden" name="id" id="id">
                        <input type="text" name="namaEks" id="namaEks" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label>Alamat Ekspedisi</label>
                        <input type="text" name="kodeEks" id="kodeEks" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label>Jurusan</label>
                        <input type="text" name="jurEks" id="jurEks" class="form-control">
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
        $(function () {
            $('[data-toggle="tooltip"]').tooltip()
        })

        function select() {
            $('#selects').attr('hidden', false);
            $('#inserts').attr('hidden', true);
            $('#updates').attr('hidden', true);
        }

        function insert() {
            $('#inserts').attr('hidden', false);
            $('#selects').attr('hidden', true);
            $('#updates').attr('hidden', true);
        }

        function update(i) {
            $('#updates').attr('hidden', false);
            $('#inserts').attr('hidden', true);
            $('#selects').attr('hidden', true);

            //Isian Data Untuk Edit
            $('#id'       ).val($('#id'        + i).text());
            $('#namaEks'     ).val($('#namaEks'      + i).text());
            $('#kodeEks'     ).val($('#kodeEks'      + i).text());
            $('#jurEks'     ).val($('#jurEks'      + i).text());
        }
    </script>

@endsection
