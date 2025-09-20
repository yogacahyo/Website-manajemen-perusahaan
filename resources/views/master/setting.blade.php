@extends('layout.master')
@section('title', 'Master Pegawai')
@section('content')

    <div class="card shadow mb-4" id="updates">
        <div class="card-body">
            <strong>
                <p>Edit Data Akun</p>
            </strong>
            <div class="divider"></div>
            <form action="/master-setting/update" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row mb-2">
                    <div class="col-md-4">
                        <label>Nama Perusahaan</label>
                        <input type="hidden" name="id" id="id">
                        <input type="text" class="form-control" name="nper" id="nper" value="{{ old('nper') }}">
                    </div>
                    <div class="col-md-4">
                        <label>Nama Pemiik</label>
                        <input type="text" class="form-control" name="npem" id="npem" value="{{ old('npem') }}">
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-4">
                        <label>Alamat</label>
                        <input type="text" class="form-control" name="alamat" id="alamat" value="{{ old('alamat') }}">
                    </div>
                    <div class="col-md-4">
                        <label>No Telepon</label>
                        <input type="text" class="form-control" name="alamat" id="alamat" value="{{ old('alamat') }}">
                    </div>
                    <div class="col-md-4">
                        <label>Fax</label>
                        <input type="text" class="form-control" name="fax" id="fax" value="{{ old('fax') }}">
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-4">
                        <label>Nama Rekening</label>
                        <input type="text" class="form-control" name="namar" id="namar" value="{{ old('namar') }}">
                    </div>
                    <div class="col-md-4">
                        <label>No Rekening</label>
                        <input type="text" class="form-control" name="norek" id="norek" value="{{ old('norek') }}">
                    </div>
                    <div class="col-md-4">
                        <label>Bank</label>
                        <input type="text" name="bank" id="bank" class="form-control" value="{{ old('bank') }}">
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-4">
                        <label>Logo</label>
                            <input type="file" accept="image/png, image/jpg, image/jpeg, image/heic" class="form-control mb-3"
                            name="gambar" id="gambar">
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
        function update(i) {


            //Isian Data Untuk Edit (Perlakuan Khusus Inputan Select2)
        }

    </script>


@endsection
