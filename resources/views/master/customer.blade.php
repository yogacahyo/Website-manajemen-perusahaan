@extends('layout.master')
@section('title', 'Master Customer')
@section('content')

    <div class="card border-0 shadow mb-4" id="selects">
        <div class="card-body">
            <p>
                <strong>
                    Master Customer
                </strong>
            </p>
            <div class="divider"></div>
            <button class="btn btn-sm shadow btn-primary btn-insert mb-4"><i class="fa fa-plus"></i> Customer</button>
            <div class="table-responsive">
                <table class="table table-striped shadow dt-responsive" id="datatable">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Opsi</th>
                            <th>Nama Toko</th>
                            <th>Nama Kontak</th>
                            <th>Plafon</th>
                            <th>Termin (Hari)</th>
                            <th>Alamat</th>
                            <th>Kota</th>
                            <th>Telepon</th>
                            <th>Ekspedisi</th>
                            <th>Keterangan</th>
                            <th>Status Anggota</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <td></td>
                            <td></td>
                            <th>Nama Toko</th>
                            <th>Nama Kontak</th>
                            <th>Alamat</th>
                            <th>Plafon</th>
                            <th>Termin (Hari)</th>
                            <th>Kota</th>
                            <th>Telepon</th>
                            <th>Ekspedisi</th>
                            <th>Keterangan</th>
                            <th>Status Anggota</th>
                        </tr>
                    </tfoot>
                    <tbody>
                        @foreach ($customer as $c)
                        @switch($c->Status_Anggota)
                            @case(0)
                                <?php  $status = 'Non Member'; ?>
                                @break
                            @case(1)
                                <?php  $status = 'Member'; ?>
                                @break
                            @case(2)
                                <?php  $status = 'Member Khusus'; ?>
                                @break
    
                        @endswitch
                        <div hidden>
                            <p id="id{{ $c->CustomerID }}"      >{{ $c->CustomerID }}</p>
                            <p id="namatoko{{ $c->CustomerID }}">{{ $c->CustomerStore }}</p>
                            <p id="cp{{ $c->CustomerID }}"      >{{ $c->CustomerName }}</p>
                            <p id="alamat{{ $c->CustomerID }}"  >{{ $c->Address }}</p>
                            <p id="kota{{ $c->CustomerID }}"  >{{ $c->Kota }}</p>
                            <p id="telepon{{ $c->CustomerID }}" >{{ $c->CustomerPhone }}</p>
                            <p id="termin{{ $c->CustomerID }}">{{ $c->TermIn }}</p>
                            <p id="ekspedisi{{ $c->CustomerID }}">{{ $c->Ekspedisi }}</p>
                            <p id="plafon{{ $c->CustomerID }}">{{ $c->Plafon }}</p>
                            <p id="keterangan{{ $c->CustomerID }}">{{ $c->Keterangan }}</p>
                            <p id="status_anggota{{ $c->CustomerID }}">{{ $c->Status_Anggota }}</p>
                            <p id="sales{{ $c->CustomerID }}">{{ $c->SalesID }}</p>
                        </div>
                            <tr>
                                <td>{{ $loop->index + 1 }}</td>
                                <td>
                                    <a class="btn-sm shadow" data-toggle="tooltip" data-placement="top" title="Tooltip on top" onclick="update({{ $c->CustomerID }})"><i
                                        class="fa fa-edit text-success"></i></a>
                                    <a href="/master-produk/visible/{{ $c->CustomerID }}" class="btn-sm shadow" data-toggle="tooltip" data-placement="top" title="Tooltip on top"><i class="fa fa-eye text-info"></i></a>
                                </td>
                                <td>{{ $c->CustomerStore }}</td>
                                <td>{{ $c->CustomerName }}</td>
                                <td>{{ number_format($c->Plafon, 0, '', '.') }}</td>
                                <td>{{ $c->TermIn }}</td>
                                <td>{{ $c->Address }}</td>
                                <td>{{ $c->Kota }}</td>
                                <td>{{ $c->CustomerPhone }}</td>
                                <td>{{ $c->Ekspedisi }}</td>
                                <td>{{ $c->Keterangan }}</td>
                                <td>{{ $status }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow mb-4" id="inserts" hidden>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <p> <strong> Tambah Customer </strong> </p>
                </div>
                <div class="col-md-8">
                    <button type="button" class="btn btn-success text-white btn-sm rounded shadow btn-ekspedisi" data-bs-toggle="modal" data-bs-target="#modalEkspedisi" style="float:right;"><i class="fa fa-plus"></i> Ekspedisi</button></span>
                </div>
            </div>
            <div class="divider"></div>
            <form action="/master-customer/store" method="post">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <label>Nama Toko</label>
                        <input type="text" name="namatoko" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label>Nama Kontak</label>
                        <input type="text" name="cp" class="form-control">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-8">
                        <label>Alamat</label>
                        <input type="text" name="alamat" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label>Kota</label>
                        <input type="text" name="kota" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label>Telepon</label>
                        <input type="text" name="telepon" class="form-control">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <label>Plafon</label>
                        <input type="text" name="plafon" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label>Tenggat Pembayaran(Hari)</label>
                        <input type="number" name="termin" class="form-control" value="7" min="0">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-5">
                        <label>Keterangan</label>
                        <textarea name="keterangan" rows="5" class="form-control" placeholder=""></textarea>
                    </div>
                    <div class="col-md-2">
                        <label>Sales</label>
                        <select name="sales" class="form-select select2">
                            <option selected disabled>Pilih Sales</option>
                            @foreach ($sales as $s )
                                <option value="{{ $s->EmployeeID }}">{{ $s->EmployeeName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label>Ekspedisi</label>
                        <select type="text" name="ekspedisi" id="ekspedisiinsert" class="form-select select2" required>
                            <option selected disabled>Pilih Ekspedisi</option>
                            @foreach ($ekspedisi as $c)
                                <option value="{{ $c->EkspedisiId }}">{{ $c->EkspedisiNama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Status Anggota</label>
                        <select type="text" name="status_anggota" class="form-select select2" required>
                            <option selected disabled>Pilih Status Anggota</option>
                            <option value="0">Non-Member</option>
                            <option value="1">Member</option>
                            <option value="2">Member Khusus</option>
                        </select>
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
            <div class="row">
                <div class="col-md-4">
                    <p> <strong> Edit Customer </strong> </p>
                </div>
                <div class="col-md-8">
                    <button type="button" class="btn btn-success text-white btn-sm rounded shadow btn-ekspedisi" data-bs-toggle="modal" data-bs-target="#modalEkspedisi" style="float:right;"><i class="fa fa-plus"></i> Ekspedisi</button></span>
                </div>
            </div>
            <div class="divider"></div>
            <form action="/master-customer/update" method="post">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <label>Nama Toko</label>
                        <input type="hidden" name="id" id="id">
                        <input type="text" name="namatoko" id="namatoko" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label>Nama Kontak</label>
                        <input type="text" name="cp" id="cp" class="form-control">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-8">
                        <label>Alamat</label>
                        <input type="text" name="alamat" id="alamat" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label>Kota</label>
                        <input type="text" name="kota" id="kota" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label>Telepon</label>
                        <input type="text" name="telepon" id="telepon" class="form-control">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <label>Plafon</label>
                        <input type="text" name="plafon" id="plafon" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label>Tenggat Waktu Pembayaran</label>
                        <input type="number" name="termin" id="termin" class="form-control">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-5">
                        <label>Keterangan</label>
                        <textarea name="keterangan" id="keterangan" rows="5" class="form-control" id="keterangan" placeholder=""></textarea>
                    </div>
                    <div class="col-md-2">
                        <label>Sales</label>
                        <select name="sales" id="sales" class="form-select select2">
                            <option selected disabled>Pilih Sales</option>
                            @foreach ($sales as $s )
                                <option value="{{ $s->EmployeeID }}">{{ $s->EmployeeName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label>Ekspedisi</label>
                        <select name="ekspedisi" id="ekspedisi" class="form-select select2" required>
                            <option selected disabled></option>
                            @foreach ($ekspedisi as $c)
                                <option value="{{ $c->EkspedisiId }}">{{ $c->EkspedisiNama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Status Anggota</label>
                        <select name="status_anggota" id="status_anggota" class="form-select select2" required>
                            <option selected disabled></option>
                            <option value="0">Non-Member</option>
                            <option value="1">Member</option>
                            <option value="2">Member Khusus</option>
                        </select>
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

    <div class="modal fade" id="modalEkspedisi" tabindex="-1" role="dialog" aria-labelledby="modal-default" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="h6 modal-title">
                        Tambah Ekspedisi
                    </h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">

                        <div class="col-md-12">
                            <form action="/master-customer/ekspedisi" method="post" id="formEkspedisi">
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
                                        <button type="button" class="btn btn-info btn-sm btn-save"><i class="fa fa-save"></i>
                                            Simpan</button>
                                        <button type="reset" class="btn btn-danger btn-sm" data-bs-dismiss="modal"><i class="fa fa-remove"></i>
                                            Batal</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    
                    </div>
                </div>
            </div>
        </div>
    </div>

    <input type="hidden" id="_token" value="{{ csrf_token() }}">

    <script>
        $(function () {
            $('[data-toggle="tooltip"]').tooltip()
        })

        $('.btn-insert').on('click', function () {
            $('#inserts').attr('hidden', false);
            $('#selects').attr('hidden', true);
            $('#updates').attr('hidden', true);
        })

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
            $('#namatoko'     ).val($('#namatoko'      + i).text());
            $('#cp'     ).val($('#cp'      + i).text());
            $('#alamat').val($('#alamat' + i).text());
            $('#kota').val($('#kota' + i).text());
            $('#telepon').val($('#telepon' + i).text());
            $('#termin').val($('#termin' + i).text());
            $('#plafon').val($('#plafon' + i).text());
            $('#ekspedisi').val($('#ekspedisi' + i).text()).select2().trigger('change');
            $('#keterangan').val($('#keterangan' + i).text());
            $('#status_anggota').val($('#status_anggota' + i).text()).select2().trigger('change');
            $('#sales').val($('#sales' + i).text()).select2().trigger('change');
        }

        $('.btn-save').on('click', function () {
            $.ajax({
                type: "POST",
                url: "/order-ekspedisi?_token=" + $('#_token').val(),
                data: $('#formEkspedisi').serialize(),
                success: function (response) {
                    swal.fire(response.message);

                    html = '<option selected disabled>Pilih Ekspedisi</option>';

                    for (i in response.data){
                        html += '<option value="'+ response.data[i].EkspedisiId +'">'+ response.data[i].EkspedisiNama +'</option>';
                    }

                    $('#ekspedisiinsert').html(html);
                    $('#ekspedisiinsert').select2();
                    $('#ekspedisi').html(html);
                    $('#ekspedisi').select2();

                    $('#modalEkspedisi').modal('hide');
                }
            });
        });
    </script>

@endsection
