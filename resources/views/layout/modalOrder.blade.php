<div id="modalDiv">

    <div class="modal fade" id="modalSupplier" tabindex="-1" role="dialog" aria-labelledby="modal-default" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="h6 modal-title">
                        Tambah Supplier
                    </h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">

                        <div class="col-md-12">
                            <form method="POST" id="formSupplier">
                                
                                <div class="row mb-2">
                                    <div class="col-md-4">
                                        <label>Nama Perusahaan</label>
                                        <input type="text" class="form-control rounded shadow" name="company">
                                    </div>
                                    <div class="col-md-4">
                                        <label>Nama Kontak</label>
                                        <input type="text" class="form-control rounded shadow" name="name">
                                    </div>
                                    <div class="col-md-4">
                                        <label>Jabatan</label>
                                        <input type="text" class="form-control rounded shadow" name="title">
                                    </div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-md-4">
                                        <label>Alamat</label>
                                        <input type="text" class="form-control rounded shadow" name="address">
                                    </div>
                                    <div class="col-md-4">
                                        <label>Kota</label>
                                        <input type="text" class="form-control rounded shadow" name="city">
                                    </div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-md-4">
                                        <label>Telepon</label>
                                        <input type="text" class="form-control rounded shadow" name="phone">
                                    </div>
                                    <div class="col-md-4">
                                        <label>Fax</label>
                                        <input type="text" class="form-control rounded shadow" name="fax">
                                    </div>
                                    <div class="col-md-4">
                                        <label>Website</label>
                                        <input type="text" class="form-control rounded shadow" name="web">
                                    </div>
                                </div>
                                <br><br>
                                <button type="reset"  class="btn btn-danger btn-sm" data-bs-dismiss="modal" style="float: right; margin:4px"><i class="fa fa-remove"></i> Batal </button>
                                <button type="button" class="btn btn-info btn-sm btn-save-supplier"         style="float: right; margin:4px"><i class="fa fa-save"  ></i> Simpan</button>
                            </form>
                        </div>
                    
                    </div>
                </div>
            </div>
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
                            <form id="formEkspedisi" method="post">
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
                                    <div class="col-md-12">
                                        <button type="reset" class="btn btn-danger btn-sm" data-bs-dismiss="modal" style="float: right; margin: 4px"><i class="fa fa-remove"></i>
                                            Batal</button>
                                        <button type="button" class="btn btn-info btn-sm btn-save-ekspedisi" style="float: right; margin: 4px"><i class="fa fa-save"></i>
                                            Simpan</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalProduk" tabindex="-1" role="dialog" aria-labelledby="modal-default" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="h6 modal-title">
                        Tambah Product
                    </h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">

                        <div class="col-md-12">
                            <form method="POST" id="formProduct" enctype="multipart/form-data">
                                <div class="row mb-2">
                                    <div class="col-md-3">
                                        <label>Kode Produk</label>
                                        <input type="text" class="form-control" name="kode" value="{{ old('kode') }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label>Nama Produk</label>
                                        <input type="text" class="form-control" name="nama" value="{{ old('nama') }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Supllier</label>
                                        <select type="text" name="supplier" id="supplierProduct" class="form-select select2b" required>
                                            <option selected disabled></option>
                                            @foreach ($supplier as $s)
                                            <option value="{{ $s->SupplierID }}" {{ old('supplier') == $s->SupplierID ? 'selected' : '' }}>{{ $s->CompanyName }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                    
                                <div class="row mb-2">
                                    <div class="col-md-4">
                                        <label>Harga Jual</label>
                                        <input type="text" class="form-control" name="hargaJual" value="{{ old('hargaJual') }}">
                                    </div>
                                </div>
                    
                                <div class="row mb-2">
                                    <div class="col-md-3">
                                        <label>Kategori</label>
                                        <select name="kategori" class="select2b form-select" style="width:100%">
                                            <option selected disabled></option>
                                            @foreach ($kategori as $k)
                                            <option value="{{ $k->Category_ID }}" {{ old('kategori') == $k->Category_ID ? 'selected' : '' }}>{{ $k->Category_Name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label>Satuan</label>
                                        <select name="satuan" class="select2b form-select" style="width:100%">
                                            <option selected disabled></option>
                                            @foreach ($satuan as $s)
                                            <option value="{{ $s->UOM_ID }}" {{ old('satuan') == $s->UOM_ID ? 'selected' : '' }}>
                                                {{ $s->UOM_Name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label>Stok Miminum</label>
                                        <input type="number" name="stokMinimum" class="form-control" min="0" value="{{ old('stokMinimum') }}">
                                    </div>
                                </div>
                    
                                <div class="row mb-2">
                                    <div class="col-md-6">
                                        <label>Description</label>
                                        <textarea name="deskripsi" rows="5" class="form-control" placeholder="{{ old('deskripsi') }}"></textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Gambar</label>
                                        <input type="file" accept="image/png, image/jpg, image/jpeg, image/heic" class="form-control mb-3" name="gambar">
                                        <button type="button" class="btn btn-info btn-sm btn-save-product"><i class="fa fa-save"></i> Simpan</button>
                                        <button type="reset"  class="btn btn-danger btn-sm" data-bs-dismiss="modal"><i class="fa fa-remove"></i>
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
        $('.btn-product').on('click', function () {
            $('.select2b').select2({
                theme: 'bootstrap-5',
                dropdownParent: $("#modalProduk") 
            });
        });

        $('.btn-products').on('click', function () {           
            var name  = [];
            var qty   = [];
            var dsc   = [];
            var harga = [];
            var total = [];

            var grandtotal = 0;
            
            $('.fname').each(function (){
                name.push($(this).attr('placeholder'));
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
                        <td>`+name[i]+`</td>
                        <td>`+qty[i]+`</td>
                        <td>`+numberFormat(harga[i])+`</td>
                        <td>`+numberFormat(dsc[i])+`</td>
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
    </script>

</div>