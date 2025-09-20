@extends('layout.master')
@section('title', 'Master Pegawai')
@section('content')

{{-- @include('popper::assets') --}}

    <div class="card shadow mb-4" id="selects">
        <div class="card-body">
            <strong>
                <p>Master Pegawai</p>
            </strong>
            <div class="divider"></div>
            <a class="btn-primary btn-sm shadow mb-4" onclick="insert()"><i class="fa fa-plus"></i> Pegawai</a>
            <br><br>
            <table class="table table-striped dt-responsive" id="datatable">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Akun</th>
                        <th>Nama Pegawai</th>
                        <th>Nomor Telp Pegawai</th>
                        <th>Tanggal Lahir </th>
                        <th>Tanggal Masuk</th>
                        <th>Alamat</th>
                        <th>Jabatan</th>
                        <th>Komisi (%)</th>
                        <th>Gambar</th>
                        <th>Opsi</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <td></td>
                        <th>Akun</th>
                        <th>Nama Pegawai</th>
                        <th>Nomor Telp Pegawai</th>
                        <th>Tanggal Lahir </th>
                        <th>Tanggal Masuk</th>
                        <th>Alamat</th>
                        <th>Jabatan</th>
                        <th>Komisi (%)</th>
                        <th>Gambar</th>
                        <td></td>
                    </tr>
                </tfoot>
                <tbody>
                    @foreach ($pegawai as $w)
                        <!-- Data Untuk Edit -->
                        <div hidden>
                            <p id="id{{ $w->EmployeeID }}">{{ $w->EmployeeID }}</p>
                            <p id="user{{ $w->EmployeeID }}">{{ $w->User }}</p>
                            <p id="namaPegawai{{ $w->EmployeeID }}">{{ $w->EmployeeName }}</p>
                            <p id="nomorPegawai{{ $w->EmployeeID }}">{{ $w->EmployeePhone }}</p>
                            <p id="tanggalLahir{{ $w->EmployeeID }}">{{ $w->BirthDate }}</p>
                            <p id="tanggalMasuk{{ $w->EmployeeID }}">{{ $w->HireDate }}</p>
                            <p id="alamat{{ $w->EmployeeID }}">{{ $w->Address }}</p>
                            <p id="jabatan{{ $w->EmployeeID }}">{{ $w->Title }}</p>
                            <p id="gambar{{ $w->Product_ID }}">{{ $w->Picture }}</p>
                            <p id="komisi{{ $w->EmployeeID }}">{{ $w->Komisi }}</p>
                        </div>
                        <!-- End Data Untuk Edit -->
                        <tr>
                            <td>{{ $loop->index + 1 }}</td>
                            <td>{{ $w->User }}</td>
                            <td>{{ $w->EmployeeName }}</td>
                            <td>{{ $w->EmployeePhone }}</td>
                            <td>{{ $w->BirthDate }}</td>
                            <td>{{ $w->HireDate }}</td>
                            <td>{{ $w->Address }}</td>
                            <td>{{ $w->Title }}</td>
                            <td>{{ $w->Komisi }}</td>
                            <td><img src="{{ url('storage/' . $w->Picture) }}" alt="Foto Produk"
                                class="img img-fluid zoom" style="max-width:25px"></td>
                            <td>
                                <a class="btn-sm shadow" tabindex="0" data-toggle="tooltip" title="Reset Password" href="/password-reset/{{ $w->EmployeeID }}"><i
                                        class="fa fa-key text-warning"></i></a>
                                <a class="btn-sm shadow" data-toggle="tooltip" data-placement="top" title="Edit" onclick="update({{ $w->EmployeeID }})"><i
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
                <p>Tambah Data Pegawai</p>
            </strong>
            <div class="divider"></div>
            <form action="/master-pegawai/store" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row mt-2">
                    <div class="col-md-4">
                        <label>User</label>
                        <input type="text" class="form-control" name="user" value="{{ old('nama') }}">
                    </div>
                    <div class="col-md-4">
                        <label>Nama Pegawai</label>
                        <input type="text" class="form-control" name="namaPegawai" value="{{ old('namaPegawai') }}">
                    </div>
                    <div class="col-md-4">
                        <label>Nomor Telp Pegawai</label>
                        <input type="text" class="form-control" name="nomorPegawai" value="{{ old('nomorPegawai') }}">
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-4">
                        <label>Tanggal Lahir</label>
                        <input type="date" class="form-control" name="tanggalLahir" value="{{ old('tanggalLahir') }}">
                    </div>
                    <div class="col-md-8">
                        <label>Alamat</label>
                        <input type="text" name="alamat" class="form-control" min="0"
                            value="{{ old('alamat') }}">
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-4">
                        <label>Tanggal Masuk</label>
                        <input type="date" class="form-control" name="tanggalMasuk" value="{{ old('tanggalMasuk') }}">
                    </div>
                    <div class="col-md-4">
                        <label>Jabatan</label>
                        <select type="text" name="jabatan" class="form-control select2" required>
                            <option value="0" selected disabled>Pilih Jabatan</option>
                            <option>Owner</option>
                            <option>Sales</option>
                            <option>Admin</option>
                            <option>Operasional</option>
                            <option>Gudang</option>
                            <option>Pengiriman</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label>Gambar</label>
                        <input type="file" accept="image/png, image/jpg, image/jpeg, image/heic" class="form-control mb-3"
                            name="gambar">
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-2">
                        <label>Komisi (%)</label>
                        <input type="text" class="form-control" name="komisi" value="{{ old('komisi') }}">
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-12">
                        <button type="reset" style="float: right ; margin-left:10px" class="btn btn-danger btn-sm"  onclick="select()"><i class="fa fa-remove"></i> Batal</button>
                        <button type="submit" style="float: right" class="btn btn-info btn-sm"><i class="fa fa-save"></i> Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4" id="updates" hidden>
        <div class="card-body">
            <strong>
                <p>Edit Data Pegawai</p>
            </strong>
            <div class="divider"></div>
            <form action="/master-pegawai/update" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row mb-2">
                    <div class="col-md-4">
                        <label>User</label>
                        <input type="hidden" name="id" id="id">
                        <input type="text" class="form-control" name="user" id="user" value="{{ old('nama') }}">
                    </div>
                    <div class="col-md-4">
                        <label>Nama Pegawai</label>
                        <input type="text" class="form-control" name="namaPegawai" id="namaPegawai" value="{{ old('namaPegawai') }}">
                    </div>
                    <div class="col-md-4">
                        <label>Nomor Telp Pegawai</label>
                        <input type="text" class="form-control" name="nomorPegawai" id="nomorPegawai" value="{{ old('nomorPegawai') }}">
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-4">
                        <label>Tanggal Lahir</label>
                        <input type="date" class="form-control" name="tanggalLahir" id= "tanggalLahir" value="{{ old('tanggalLahir') }}">
                    </div>
                    <div class="col-md-8">
                        <label>Alamat</label>
                        <input type="text" name="alamat" id="alamat" class="form-control" min="0"
                            value="{{ old('alamat') }}">
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-4">
                        <label>Tanggal Masuk</label>
                        <input type="date" class="form-control" name="tanggalMasuk" id="tanggalMasuk" value="{{ old('tanggalMasuk') }}">
                    </div>
                    <div class="col-md-4">
                        <label>Jabatan</label>
                        <select name="jabatan" id="jabatan" class="form-control select2" value="{{ old('jabatan') }}">
                            <option value="0" selected disabled>Pilih Jabatan</option>
                            <option>Owner</option>
                            <option>Sales</option>
                            <option>Admin</option>
                            <option>Operasional</option>
                            <option>Gudang</option>
                            <option>Pengiriman</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label>Gambar</label>
                            <input type="file" accept="image/png, image/jpg, image/jpeg, image/heic" class="form-control mb-3"
                                name="gambar" id="gambar">
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-2">
                        <label>Komisi (%)</label>
                        <input type="text" class="form-control" name="komisi" id="komisi" value="{{ old('komisi') }}">
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-info btn-sm"><i class="fa fa-save"></i> Simpan</button>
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
            $('#id').val($('#id' + i).text());
            $('#user').val($('#user' + i).text());
            $('#namaPegawai').val($('#namaPegawai' + i).text());
            $('#nomorPegawai').val($('#nomorPegawai' + i).text());
            $('#tanggalLahir').val($('#tanggalLahir' + i).text());
            $('#tanggalMasuk').val($('#tanggalMasuk' + i).text());
            $('#alamat').val($('#alamat' + i).text());
            $('#jabatan').val($('#jabatan' + i).text()).select2().trigger('change');
            $('#komisi').val($('#komisi' + i).text());


            //Isian Data Untuk Edit (Perlakuan Khusus Inputan Select2)
        }

        @if (\Session::has('error') && \Session::get('error') == 'Data Pegawai gagal diperbarui, mohon periksa ulang data yang anda ubah.')
            document.getElementById('updates').hidden = false;
            document.getElementById('inserts').hidden =  true;
            document.getElementById('selects').hidden =  true;
        @elseif (\Session::has('error') && \Session::get('error') == 'Data pegawai gagal ditambahkan, mohon periksa ulang data yang anda tambahkan.')
            document.getElementById('inserts').hidden = false;
            document.getElementById('updates').hidden =  true;
            document.getElementById('selects').hidden =  true;
        @endif
    </script>

@endsection
