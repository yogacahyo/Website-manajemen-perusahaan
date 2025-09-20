@extends('layout.master')
@section('title', 'Master Supplier')
@section('content')

    <div class="card shadow mb-4" id="selects">
        <div class="card-body">
            <strong>
                <p>Master Supplier</p>
            </strong>
            <div class="divider"></div>
            <a class="btn-primary btn-sm shadow mb-4" onclick="insert()"><i class="fa fa-plus"></i> Supplier</a>
            <br><br>
            <table class="table table-striped dt-responsive" id="datatable" style="width:100%">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Perusahaan</th>
                        <th>Nama Kontak</th>
                        <th>Jabatan</th>
                        <th>Alamat</th>
                        <th>Kota</th>
                        <th>Telepon</th>
                        <th>Fax</th>
                        <th>Website</th>
                        <th>Opsi</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <td></td>
                        <th>Nama Perusahaan</th>
                        <th>Nama Kontak</th>
                        <th>Jabatan</th>
                        <th>Alamat</th>
                        <th>Kota</th>
                        <th>Telepon</th>
                        <th>Fax</th>
                        <th>Website</th>
                        <td></td>
                    </tr>
                </tfoot>
                <tbody>
                    @foreach ($Supplier as $s)
                        <!-- Data Untuk Edit -->
                        <div hidden>
                            <p id="id{{ $s->SupplierID }}">{{ $s->SupplierID }}</p>
                            <p id="company{{ $s->SupplierID }}">{{ $s->CompanyName }}</p>
                            <p id="name{{ $s->SupplierID }}">{{ $s->ContactName }}</p>
                            <p id="title{{ $s->SupplierID }}">{{ $s->ContactTitle }}</p>
                            <p id="address{{ $s->SupplierID }}">{{ $s->Address }}</p>
                            <p id="city{{ $s->SupplierID }}">{{ $s->City }}</p>
                            <p id="phone{{ $s->SupplierID }}">{{ $s->Phone }}</p>
                            <p id="fax{{ $s->SupplierID }}">{{ $s->Fax }}</p>
                            <p id="web{{ $s->SupplierID }}">{{ $s->HomePage }}</p>
                        </div>
                        <!-- End Data Untuk Edit -->
                        <tr>
                            <td>{{ $loop->index + 1 }}</td>
                            <td>{{ $s->CompanyName }}</td>
                            <td>{{ $s->ContactName }}</td>
                            <td>{{ $s->ContactTitle }}</td>
                            <td>{{ $s->Address }}</td>
                            <td>{{ $s->City }}</td>
                            <td>{{ $s->Phone }}</td>
                            <td>{{ $s->Fax }}</td>
                            <td>{{ $s->HomePage }}</td>
                            <td>
                                <a class="btn-sm shadow" data-toggle="tooltip" data-placement="top" title="Edit" onclick="update({{ $s->SupplierID }})"><i
                                        class="fa fa-edit text-success"></i></a>
                                {{-- <a href="/master-produk/visible/{{ $s->SupplierID }}" class="btn-sm shadow" data-toggle="tooltip" data-placement="top" title="Status Produk"><i
                                        class="fa fa-eye text-info"></i></a> --}}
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
                <p>Tambah Supplier</p>
            </strong>
            <div class="divider"></div>
            <form action="/master-supplier/store" method="POST">
                @csrf
                <div class="row mb-2">
                    <div class="col-md-4">
                        <label>Nama Perusahaan</label>
                        <input type="text" class="form-control rounded shadow" name="company" id="">
                    </div>
                    <div class="col-md-4">
                        <label>Nama Kontak</label>
                        <input type="text" class="form-control rounded shadow" name="name" id="">
                    </div>
                    <div class="col-md-4">
                        <label>Jabatan</label>
                        <input type="text" class="form-control rounded shadow" name="title" id="">
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-4">
                        <label>Alamat</label>
                        <input type="text" class="form-control rounded shadow" name="address" id="">
                    </div>
                    <div class="col-md-4">
                        <label>Kota</label>
                        <input type="text" class="form-control rounded shadow" name="city" id="">
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-4">
                        <label>Telepon</label>
                        <input type="text" class="form-control rounded shadow" name="phone" id="">
                    </div>
                    <div class="col-md-4">
                        <label>Fax</label>
                        <input type="text" class="form-control rounded shadow" name="fax" id="">
                    </div>
                    <div class="col-md-4">
                        <label>Website</label>
                        <input type="text" class="form-control rounded shadow" name="web" id="">
                    </div>
                </div>
                <br><br>
                <button type="submit" class="btn btn-info btn-sm"><i class="fa fa-save"></i> Simpan</button>
                <button type="reset" class="btn btn-danger btn-sm" onclick="select()"><i class="fa fa-remove"></i>
                    Batal</button>
            </form>
        </div>
    </div>


    <div class="card shadow mb-4" id="updates" hidden>
        <div class="card-body">
            <strong>
                <p>Sunting Supplier</p>
            </strong>
            <div class="divider"></div>
            <form action="/master-supplier/update" method="POST">
                @csrf
                <div class="row mb-2">
                    <div class="col-md-4">
                        <input type="hidden" name="id" id="id">
                        <label>Nama Perusahaan</label>
                        <input type="text" class="form-control rounded shadow" name="company" id="company">
                    </div>
                    <div class="col-md-4">
                        <label>Nama Kontak</label>
                        <input type="text" class="form-control rounded shadow" name="name" id="name">
                    </div>
                    <div class="col-md-4">
                        <label>Jabatan</label>
                        <input type="text" class="form-control rounded shadow" name="title" id="title">
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-9">
                        <label>Alamat</label>
                        <input type="text" class="form-control rounded shadow" name="address" id="address">
                    </div>
                    <div class="col-md-3">
                        <label>Kota</label>
                        <input type="text" class="form-control rounded shadow" name="city" id="city">
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-4">
                        <label>Telepon</label>
                        <input type="text" class="form-control rounded shadow" name="phone" id="phone">
                    </div>
                    <div class="col-md-4">
                        <label>Fax</label>
                        <input type="text" class="form-control rounded shadow" name="fax" id="fax">
                    </div>
                    <div class="col-md-4">
                        <label>Website</label>
                        <input type="text" class="form-control rounded shadow" name="web" id="web">
                    </div>
                </div>
                <br><br>
                <button type="submit" class="btn btn-info btn-sm"><i class="fa fa-save"></i> Simpan</button>
                <button type="reset" class="btn btn-danger btn-sm" onclick="select()"><i class="fa fa-remove"></i>
                    Batal</button>
            </form>
        </div>
    </div>


    <script>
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
            $('#company').val($('#company' + i).text());
            $('#name').val($('#name' + i).text());
            $('#title').val($('#title' + i).text());
            $('#address').val($('#address' + i).text());
            $('#city').val($('#city' + i).text());
            $('#phone').val($('#phone' + i).text());
            $('#fax').val($('#fax' + i).text());
            $('#web').val($('#web' + i).text());

        }

        @if (\Session::has('error') && \Session::get('error') == 'Supplier gagal diperbarui, mohon periksa ulang data yang anda ubah.')
            document.getElementById('updates').hidden = false;
            document.getElementById('inserts').hidden = true;
            document.getElementById('selects').hidden = true;
        @elseif (\Session::has('error') && \Session::get('error') == 'Supplier gagal ditambahkan, mohon periksa ulang data yang anda tambahkan.')
            document.getElementById('inserts').hidden = false;
            document.getElementById('updates').hidden = true;
            document.getElementById('selects').hidden = true;
        @endif
    </script>

@endsection
