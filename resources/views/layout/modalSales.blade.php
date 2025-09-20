<div id="modalDiv">

    <div class="modal fade" id="modalSalesman" tabindex="-1" role="dialog" aria-labelledby="modal-default" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="h6 modal-title">
                        Tambah Salesman
                    </h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formSalesman" method="POST">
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
                                <select type="text" name="jabatan" class="form-select select2salesman" required>
                                    <option>Sales</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label>Komisi (%)</label>
                                <input type="text" class="form-control" name="komisi" value="{{ old('komisi') }}">
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-12">
                                <button type="reset"  style="float: right ; margin-left:10px" class="btn btn-close-modal btn-danger btn-sm" data-bs-dismiss="modal"><i class="fa fa-remove"></i> Batal</button>
                                <button type="button" style="float: right" class="btn btn-info btn-save-salesman btn-sm"><i class="fa fa-save"></i> Simpan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        $('.btn-save-salesman').on('click', function () {
            //console.log($('#formSalesman').serialize());

            $.ajax({
                type: "post",
                url: "/sale-save-salesman",
                data: $('#formSalesman').serialize(),
                success: function (response) {

                    Swal.fire({
                        title : response.judul,
                        text  : response.keterangan
                    });

                    //console.log(response.data);

                    if (response.status == 'ok'){
                        html = '';

                        for (i in response.data){
                            html += '<option value="'+response.data[i].EmployeeID+'">'+response.data[i].EmployeeName+'</option>';
                        }

                        $('#salesman').html(html);
                    }


                    $('.btn-close-modal').click();

                }
            });
        });
    </script>

    <div class="modal fade" id="modalCustomer"  tabindex="-1" role="dialog" aria-labelledby="modal-default" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="h6 modal-title">
                        Tambah Customer
                    </h2>
                </div>
                <div class="modal-body">
                    <form id="formCustomer" method="post">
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
                                <select name="sales" class="form-select select2customer">
                                    <option selected disabled>Pilih Sales</option>
                                    @foreach ($salesman as $s )
                                        <option value="{{ $s->EmployeeID }}">{{ $s->EmployeeName }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label>Ekspedisi</label>
                                <select type="text" name="ekspedisi" id="ekspedisiinsert" class="form-control select2customer" required>
                                    <option selected disabled></option>
                                    @foreach ($exp as $c)
                                        <option value="{{ $c->EkspedisiId }}">{{ $c->EkspedisiNama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>Status Anggota</label>
                                <select type="text" name="status_anggota" class="form-control select2customer" required>
                                    <option selected disabled>Pilih Status Anggota</option>
                                    <option value="0">Non-Member</option>
                                    <option value="1">Member</option>
                                    <option value="2">Member Khusus</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-8">
                                <button type="button" class="btn btn-info btn-sm btn-save-customer"><i class="fa fa-save"></i>
                                    Simpan</button>
                                <button type="reset" class="btn btn-danger btn-sm btn-close-modal" data-bs-dismiss="modal"><i class="fa fa-remove"></i>
                                    Batal</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        $('.btn-save-customer').on('click', function () {
        //console.log($('#formCustomer').serialize());
        $.ajax({
            type: "post",
            url: "/sale-save-customer",
            data: $('#formCustomer').serialize(),
            success: function (response) {
                Swal.fire({
                    title:response.judul,
                    text: response.keterangan,
                });

                console.log(response.data)

                if (response.status == 'ok'){
                        html = '';

                        for (i in response.data){
                            html += '<option value="'+response.data[i].CustomerID+'">'+response.data[i].CustomerName+'</option>';
                        }
                        $('#kc').html(html);
                    }

                $('.btn-close-modal').click();
            }
        });
        });
    </script>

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
                    <form id="formEkspedisi" method="post">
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
                                <button type="button" class="btn btn-info btn-sm btn-save-ekspedisi"><i class="fa fa-save"></i>
                                    Simpan</button>
                                <button type="reset" class="btn btn-danger btn-sm btn-close-modal" data-bs-dismiss="modal"><i class="fa fa-remove"></i>
                                    Batal</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        $('.btn-save-ekspedisi').on('click', function () {
        //console.log($('#formCustomer').serialize());
        $.ajax({
            type: "post",
            url: "/sale-save-ekspedisi",
            data: $('#formEkspedisi').serialize(),
            success: function (response) {
                Swal.fire({
                    title:response.judul,
                    text: response.keterangan,
                });
                $('.btn-close-modal').click();
            }
        });
        });
    </script>

    <div class="modal fade" id="modalDaftar" tabindex="-1" role="dialog" aria-labelledby="modal-default" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="h6 modal-title">
                        Daftar Product
                    </h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>Harga</th>
                                <th>Dsc</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody id="daftarproduct">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        $('.btn-products').on('click', function () {
            //var form = $('#forms').serializeArray();


            var name  = [];
            var qty   = [];
            var dsc   = [];
            var harga = [];
            var total = [];
            var grandtotal = 0;

            $('.fname').each(function (){
                name.push($(this).val());
            });

            $('.fqty').each(function (){
                qty.push($(this).val());
            });

            $('.fdsc').each(function (){
                dsc.push($(this).val());
            });

            $('.fharga').each(function (){
                harga.push($(this).val());
            });

            $('.ftotal').each(function (){
                total.push($(this).val());
                grandtotal += parseInt($(this).val());
            });

            table = '';

            for (i = 0; i < qty.length; i++){
                table += `
                    <tr>
                        <td>`+name[i]              +`</td>
                        <td>`+qty[i]               +`</td>
                        <td>`+numberFormat(harga[i])+`</td>
                        <td>`+numberFormat(dsc[i])  +`</td>
                        <td>`+numberFormat(total[i])+`</td>
                    </tr>
                `;
            }

            table += `
                <tr>
                    <td colspan=4" class="text-right">Grand Total</td>
                    <td><strong>`+numberFormat(grandtotal)+`</strong></td>
                </tr>
            `;

            $('#daftarproduct').html(table);
        });

        $('.btn-salesman').on('click', function () {
            $('.select2salesman').select2({
                theme: 'bootstrap-5',
                dropdownParent: $("#modalSalesman")
            });
        });

        $('.btn-customer').on('click', function () {
            $('.select2customer').select2({
                theme: 'bootstrap-5',
                dropdownParent: $("#modalCustomer")
            });
        });
    </script>

    <div class="modal fade" id="modalPlafon" tabindex="-1" role="dialog" aria-labelledby="modal-default" aria-hidden="true">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="h6 modal-title">
                        Pengaturan Plafon
                    </h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h3 class="text-center">Customer : <strong id='namacustomer'></strong></h3>
                    <h5 class="text-center">Plafon Saat Ini : Rp. <strong id="plafoncustomer"></strong></h5>

                    <div class="row">
                        <div class="col-md-12">
                            <label>Plafon Baru</label>
                            <input type="text" class="form-control rounded shadow" id="plafonbaru">
                        </div>
                        <div class="col-md-12 mt-3">
                            <button type="button" class="btn btn-primary btn-sm btn-save-plafon" data-bs-dismiss="modal" style="float:right"><i class="fa fa-save"></i> Simpan</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $('.btn-plafon').on('click', function () {
            $('#namacustomer'  ).text($('#kc').select2().find(":selected").text());
            $('#plafoncustomer').text($('#plafonC').val().toString().replace('Rp. ', ''));
        });

        $('.btn-save-plafon').on('click', function () {
            id     = $('#kc').val();
            plafon = $('#plafonbaru').val();

            $.ajax({
                type: "POST",
                url: "/sale-update-plafon",
                data: {
                    _token : "{{ csrf_token() }}",
                    id     : id,
                    plafon : plafon
                },
                success: function (response) {
                    $('#plafonC').val('Rp. ' + numberFormat(plafon));
                }
            });

        });
    </script>

    <div class="modal fade" id="modalUnlock" tabindex="-1" role="dialog" aria-labelledby="modal-default" aria-hidden="true">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="h6 modal-title">
                        Unlock Sales
                    </h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="password" name="unlocksales" id="unlocksales" class="form-control" placeholder="Password">
                </div>
            </div>
        </div>
    </div>

    <script>
        $('#unlocksales').on('keyup', function () {
            if($(this).val() == 'Natalia123'){
                $('#pl'      ).attr('disabled', false);
                $('.btn-save').attr('disabled', false);
                $('#modalUnlock').modal('hide');
                swal.fire('Penjualan Untuk Customer Ini Telah Diapprove.');
            } else {
                $('#pl'      ).attr('disabled', true);
                $('.btn-save').attr('disabled', true);
            }
        });
    </script>

</div>
