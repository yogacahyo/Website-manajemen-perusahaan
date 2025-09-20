@extends('layout.master')
@section('title', 'Pos Pendapatan Usaha')
@section('content')

    <div class="card border-0 shadow mb-4" id="selects">
        <div class="card-body">
            <p>
                <strong>
                    Pos Pendapatan Usaha
                </strong>
            </p>
            <div class="divider"></div>
            <button class="btn btn-sm shadow btn-primary mb-4" onclick="insert()"><i class="fa fa-plus"></i> Pendapatan Lain</button>
            <table class="table table-striped shadow dt-responsive" id="datatable">
                <thead>
                    <tr>
                        <th>Nomor Pos</th>
                        <th>Nama Pendapatan Usaha</th>
                        <th>Opsi</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th class="th">Nomor Pos</th>
                        <th class="th">Nama Pendapatan Usaha</th>
                        <td></td>
                    </tr>
                </tfoot>
                <tbody>
                    @foreach ($pos as $p)
                    <div hidden>
                        <?php $id = str_replace("7001.", "", $p->kode_pendapatan); ?>
                        <p id="id{{  $id}}">{{ $p->kode_pendapatan}}</p>
                        <p id="kode{{$id}}">{{ $id}}</p>
                        <p id="nama{{$id}}">{{ $p->nama_pendapatan}}</p>
                    </div>
                        <tr>
                            <td>{{ $p->kode_pendapatan }}</td>
                            <td>{{ $p->nama_pendapatan }}</td>
                            <td>
                                <a class="btn-sm shadow" data-toggle="tooltip" data-placement="top" title="Edit" onclick="update({{ json_encode($id) }})"><i
                                    class="fa fa-edit text-success"></i></a>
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
                    Tambah Pos Pendapatan Usaha
                </strong>
            </p>
            <div class="divider"></div>
            <form action="/master-pospendapatan/store" method="post">
                @csrf
                <div class="row">
                    <div class="col-md-2">
                        <label>Akun</label>
                        <input type="text" class="form-control" value="7001" readonly>
                    </div>
                    <div class="col-md-5">
                        <label class="control-label">Sub Akun</label>
                        <input type="text" name="kode" class="form-control">
                    </div>
                    <div class="col-md-5">
                        <label>Nama Pendapatan Usaha</label>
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
                    Edit Biaya Lain
                </strong>
            </p>
            <div class="divider"></div>
            <form action="/master-pospendapatan/update" method="post">
                @csrf
                <div class="row">
                    <div class="col-md-2">
                        <label>Akun</label>
                        <input type="text" class="form-control" value="7001" readonly>
                    </div>
                    <div class="col-md-5">
                        <label>Nomor Pos</label>
                        <input type="text" name="kode" id="kode" class="form-control">
                        <input type="hidden" name="id" id="id">
                    </div>
                    <div class="col-md-5">
                        <label>Nama Pendapatan Usaha</label>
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

            $('#nama').val('');
            $('#id'  ).val('');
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
            $('#kode').val($('#kode' + i).text());
            $('#nama').val($('#nama' + i).text());
            $('#id'  ).val($('#id'   + i).text());
        }
    </script>

@endsection
