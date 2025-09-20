@extends('layout.master')
@section('title', 'Beban Usaha')
@section('content')

    <div class="card shadow mb-4" id="selects">
        <div class="card-body">
            <strong>
                <p>Beban Perusahaan</p>
            </strong>
            <div class="divider"></div>
            <a class="btn-primary btn-sm shadow mb-4" onclick="insert()"><i class="fa fa-plus"></i> Tambah Beban Usaha</a>
            <br><br>
            <table class="table table-striped dt-responsive" id="datatable">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>No Perkiraan</th>
                        <th>Nominal</th>
                        <th>Note</th>
                        <th>Bukti</th>
                        <th>Opsi</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <td></td>
                        <th class="th">Tanggal</th>
                        <th class="th">Jam</th>
                        <th class="th">No Perkiraan</th>
                        <th class="th">Nominal</th>
                        <th class="th">Note</th>
                        <td></td>
                        <td></td>
                    </tr>
                </tfoot>
                <tbody>
                    @foreach ($beban as $b)
                    <div hidden>
                        <p id="id{{ $b->Beban_Usaha_ID	}}">{{ $b->Beban_Usaha_ID }}</p>
                        <p id="tanggal{{ $b->Beban_Usaha_ID	}}">{{ $b->Tanggal        }}</p>
                        <p id="jam{{ $b->Beban_Usaha_ID	}}">{{ $b->Jam            }}</p>
                        <p id="noperkiraan{{ $b->Beban_Usaha_ID	}}">{{ $b->No_Perkiraan   }}</p>
                        <p id="nominal{{ $b->Beban_Usaha_ID	}}">{{ $b->Nominal        }}</p>
                        <p id="note{{ $b->Beban_Usaha_ID	}}">{{ $b->Note	          }}</p>
                    </div>
                        <tr>
                            <td>{{ $loop->index + 1 }}</td>
                            <td>{{ $b->Tanggal }}</td>
                            <td>{{ $b->Jam }}</td>
                            <td>{{ $b->No_Perkiraan }}</td>
                            <td>{{ $b->Nominal }}</td>
                            <td>{{ $b->Note }}</td>
                            <td><img src="{{ asset('storage/' . $b->Picture) }}" alt="Foto Bukti"
                                class="img img-fluid" style="max-width:25px"></td>
                            <td>
                                <a class="btn-sm shadow" data-toggle="tooltip" data-placement="top" title="Edit" onclick="update({{ $b->Beban_Usaha_ID }})"><i
                                    class="fa fa-edit text-success"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card shadow mb-4" id="inserts" hidden>
        <div class="card-body">
            <strong>
                <p>Tambah Beban Perusahaan</p>
            </strong>
            <div class="divider"></div>
            <form action="/master-beban/store" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row mt-2">
                    <div class="col-md-2"></div>
                    <div class="col-md-2">
                        <label>Tanggal</label>
                        <input type="date" class="form-control" name="tanggal" value="{{ old('tanggal') }}">
                    </div>
                    <div class="col-md-2">
                        <label>Jam</label>
                        <input type="time" class="form-control" name="jam" value="{{ old('jam') }}">
                    </div>
                    <div class="col-md-3">
                        <label>No Perkiraan</label>
                        <select class="form-control" name="noperkiraan" value="{{ old('noperkiraan') }}">
                            @foreach ($pos as $p)
                            <option value="{{ $p->kode_beban }}">
                                {{ $p->nama_beban }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 mt-5">
                        <a class="btn-primary btn-sm shadow" href="/master-posbebanusaha"><i class="fa fa-plus"></i> Pos</a>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-2"></div>
                    <div class="col-md-2">
                        <label>Nominal</label>
                        <input type="text" class="form-control" name="nominal" value="{{ old('nominal') }}">
                    </div>
                    <div class="col-md-4">
                        <label>Gambar</label>
                        <input type="file" accept="image/png, image/jpg, image/jpeg, image/heic" class="form-control mb-3"
                            name="picture">
                    </div>
                    <div class="col-md-4"></div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-2"></div>
                    <div class="col-md-4">
                        <label>Note</label>
                        <textarea name="note" rows="5" class="form-control" placeholder="" value="{{ old('note') }}"></textarea>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-2"></div>
                    <div class="col-md-8">
                        <button type="submit" class="btn btn-info btn-sm"><i class="fa fa-save"></i>
                            Simpan</button>
                        <button type="reset" class="btn btn-danger btn-sm" onclick="select()"><i class="fa fa-remove"></i>
                            Batal</button>
                    </div>
                    <div class="col-md-2"></div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4" id="updates" hidden>
        <div class="card-body">
            <strong>
                <p>Edit Beban Perusahaan</p>
            </strong>
            <div class="divider"></div>
            <form action="/master-beban/update" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row mt-2">
                    <div class="col-md-2"></div>
                    <div class="col-md-2">
                        <label>Tanggal</label>
                        <input type="hidden" id="id" name="id">
                        <input type="date" class="form-control" name="tanggal" id="tanggal" value="{{ old('tanggal') }}">
                    </div>
                    <div class="col-md-2">
                        <label>Jam</label>
                        <input type="time" class="form-control" name="jam" id="jam" value="{{ old('jam') }}">
                    </div>
                    <div class="col-md-3">
                        <label>No Perkiraan</label>
                        <select class="form-control" name="noperkiraan" id="noperkiraan" value="{{ old('noperkiraan') }}">
                            @foreach ($pos as $p)
                            <option value="{{ $p->kode_beban }}">
                                {{ $p->nama_beban }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-2"></div>
                    <div class="col-md-2">
                        <label>Nominal</label>
                        <input type="text" class="form-control" name="nominal" id="nominal" value="{{ old('nominal') }}">
                    </div>
                    <div class="col-md-3">
                        <label>Gambar</label>
                        <input type="file" accept="image/png, image/jpg, image/jpeg, image/heic" class="form-control mb-3"
                            name="picture" id="picture">
                    </div>

                </div>
                <div class="row mt-2">
                    <div class="col-md-2"></div>
                    <div class="col-md-4">
                        <label>Note</label>
                        <textarea name="note" id="note" rows="5" class="form-control" placeholder="" value="{{ old('note') }}"></textarea>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-2"></div>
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
        $(function() {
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
            $('#id').val($('#id' + i).text());
            $('#tanggal').val($('#tanggal' + i).text());
            $('#jam').val($('#jam' + i).text());
            $('#noperkiraan').val($('#noperkiraan' + i).text());
            $('#nominal').val($('#nominal' + i).text());
            $('#note').val($('#note' + i).text());
            //Isian Data Untuk Edit (Perlakuan Khusus Inputan Select2)
        }

        @if (\Session::has('error') && \Session::get('error') == 'Data Beban Usaha diperbarui, mohon periksa ulang data yang anda ubah.')
            document.getElementById('updates').hidden = false;
            document.getElementById('inserts').hidden =  true;
            document.getElementById('selects').hidden =  true;
        @elseif (\Session::has('error') && \Session::get('error') == 'Data Beban Usaha gagal ditambahkan, mohon periksa ulang data yang anda tambahkan.')
            document.getElementById('inserts').hidden = false;
            document.getElementById('updates').hidden =  true;
            document.getElementById('selects').hidden =  true;
        @endif
    </script>

@endsection
