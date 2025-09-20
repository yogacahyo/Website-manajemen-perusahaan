@extends('layout.master')
@section('title', 'Master Produk')
@section('content')

<div class="card border-0 shadow mb-4" id="fsView" hidden>
    <form action="/master-produk/firststock" method="POST">
        <div class="card-body">
            <p>
                <strong>
                    Stock Awal
                </strong>
            </p>
            <div class="divider"></div>
            <div class="row">
                <div class="col-md-12">
                    <h4 class="text-center">Daftar Produk</h4>
                    <div class="divider"></div>
                    @csrf
                    <div class="row">
                        <div class="col-md-1">No.</div>
                        <div class="col-md-2">Kode Produk</div>
                        <div class="col-md-3">Nama Produk</div>
                        <div class="col-md-2">Kategori</div>
                        <div class="col-md-2">Harga</div>
                        <div class="col-md-2">Stock Awal</div>
                    </div>
                    @forelse ($sAwal as $s)
                    <div class="row">
                        <div class="col-md-1">
                            {{$loop->index + 1}}
                            <input type="hidden" name="id[]" value="{{$s->Product_id}}">
                        </div>
                        <div class="col-md-2">
                            {{ $s->Product_Code}}
                        </div>
                        <div class="col-md-3">
                            {{ $s->Product_name }}
                        </div>
                        <div class="col-md-2">{{ $s->Category_name }}</div>
                        <div class="col-md-2">
                            <input type="number" class="form-control form-control-sm" name="hpp[]" min="0" value="{{ $s->Order_Price ? $s->Order_Price : '0' }}" required>
                            {{-- Rp. {{ number_format($s->Order_Price, 0, '', '.') }} --}}
                        </div>
                        <div class="col-md-2">
                            <input type="number" class="form-control form-control-sm" name="jumlah[]" min="0" value="{{ $s->First_Stock ? $s->First_Stock : '0' }}" required>
                        </div>
                    </div>
                    @empty
                    <p class="text-center">Semua stock awal sudah terisi.</p>
                    @endforelse
                    <div class="mt-3 mb-3">
                        <button type="button" class="btn btn-sm btn-danger" style="float:right" onclick="select()">
                            <i class="fa fa-remove"></i> Batal
                        </button>
                        <button type="submmit" class="btn btn-sm btn-primary" style="float:right; margin-right:6px">
                            <i class="fa fa-save"></i> Simpan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<div class="card shadow mb-4" id="selects">
    <div class="card-body">
        <strong>
            <p>Master Produk</p>
        </strong>
        <div class="divider"></div>
        <a class="btn-primary btn-sm shadow mb-4" onclick="insert()"><i class="fa fa-plus"></i> Produk</a>
        <a class="btn-primary btn-sm shadow mb-4" href="/master-kategori"><i class="fa fa-tags"></i> Kategori</a>
        <a class="btn-primary btn-sm shadow mb-4" href="/master-satuan"><i class="fa fa-sort-amount-asc"></i> Satuan</a>
        <a class="btn-primary btn-sm shadow mb-4" href="/master-supplier"><i class="fa fa-user"></i> Supplier</a>
        <a class="btn-primary btn-sm shadow mb-4" onclick="firstStock()"><i class="fa fa-cubes"></i> Stock Awal</a>
        <br><br>
        <div class="table-responsive">
            <table class="table table-striped table-product" style="width:100%">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Opsi</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Stock</th>
                        <th>Supplier</th>
                        <th>Kategori</th>
                        <th>Satuan</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th>Foto</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <td></td>
                        <td></td>
                        <th class="th">Kode</th>
                        <th class="th">Nama</th>
                        <th class="th">Stock</th>
                        <th class="th">Supplier</th>
                        <th class="th">Kategori</th>
                        <th class="th">Satuan</th>
                        <th class="th">Harga Beli</th>
                        <th class="th">Harga Jual</th>
                        <td></td>
                        <td></td>
                    </tr>
                </tfoot>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<div class="card shadow mb-4" id="inserts" hidden>
    <div class="card-body">
        <strong>
            <p>Tambah Produk</p>
        </strong>
        <div class="divider"></div>
        <form action="/master-produk/store" method="POST" enctype="multipart/form-data">
            @csrf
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
                    <select type="text" name="supplier" class="form-control select2" required>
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
                    <select name="kategori" class="select2 form-control" style="width:100%">
                        <option selected disabled></option>
                        @foreach ($kategori as $k)
                        <option value="{{ $k->Category_ID }}" {{ old('kategori') == $k->Category_ID ? 'selected' : '' }}>{{ $k->Category_Name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Satuan</label>
                    <select name="satuan" class="select2 form-control" style="width:100%">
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
                    <button type="submit" class="btn btn-info btn-sm"><i class="fa fa-save"></i> Simpan</button>
                    <button type="reset" class="btn btn-danger btn-sm" onclick="select()"><i class="fa fa-remove"></i>
                        Batal</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card shadow mb-4" id="updates" hidden>
    <div class="card-body">
        <strong>
            <p>Sunting Produk</p>
        </strong>
        <div class="divider"></div>
        <form action="/master-produk/update" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row mb-2">
                <div class="col-md-3">
                    <label>Kode Produk</label>
                    <input type="text" class="form-control" name="kode" id="kode" value="{{ old('kode') }}">
                </div>
                <div class="col-md-6">
                    <label>Nama Produk</label>
                    <input type="text" class="form-control" name="nama" id="nama" value="{{ old('nama') }}">
                </div>
                <div class="col-md-3">
                    <label>Supllier</label>
                    <select type="text" name="supplier" class="form-control select2" id="supplier" required>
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
                    <label>Harga Awal</label>
                    <input type="text" class="form-control" name="hargaAwal" id="hargaAwal" value="{{ old('hargaAwal') }}" readonly>
                </div>
                <div class="col-md-4">
                    <label>Harga Beli</label>
                    <input type="text" class="form-control" name="hargaBeli" id="hargaBeli" value="{{ old('hargaBeli') }}" readonly>
                </div>
                <div class="col-md-4">
                    <label>Harga Jual</label>
                    <input type="text" class="form-control" name="hargaJual" id="hargaJual" value="{{ old('hargaJual') }}">
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-md-3">
                    <label>Kategori</label>
                    <select name="kategori" class="select2 form-control" id="kategori" style="width:100%" required>
                        <option selected disabled></option>
                        @foreach ($kategori as $k)
                        <option value="{{ $k->Category_ID }}" {{ old('kategori') == $k->Category_ID ? 'selected' : '' }}>{{ $k->Category_Name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Satuan</label>
                    <select name="satuan" class="select2 form-control" id="satuan" style="width: 100%" required>
                        <option selected disabled></option>
                        @foreach ($satuan as $s)
                        <option value="{{ $s->UOM_ID }}" {{ old('satuan') == $s->UOM_ID ? 'selected' : '' }}>
                            {{ $s->UOM_Name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label>Stok Miminum</label>
                    <input type="number" name="stokMinimum" class="form-control" min="0" id="stokMinimum" value="{{ old('stokMinimum') }}">
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-md-6">
                    <label>Description</label>
                    <textarea name="deskripsi" rows="6" class="form-control" id="deskripsi" placeholder="{{ old('deskripsi') }}"></textarea>
                </div>
                <div class="col-md-6">
                    <label>Gambar</label>
                    <input type="file" accept="image/png, image/jpg, image/jpeg, image/heic" class="form-control mb-3" name="gambar" id="gambar">
                    <div class="row">
                        <div class="col-md-6">
                            <label>ID Produk</label>
                            <input type="text" name="id" id="id" class="form-control" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="text-white">Ini adalah label untuk tombol</label>
                            <button type="submit" class="btn btn-info btn-sm"><i class="fa fa-save"></i>
                                Simpan</button>
                            <button type="reset" class="btn btn-danger btn-sm" onclick="select()"><i class="fa fa-remove"></i>
                                Batal</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>

    $(document).ready(function () {
        $(function () {
            var table = $('.table-product').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ], initComplete: function() {
                    this.api()
                        .columns()
                        .every(function() {
                        var that = this;

                            $('input', this.footer()).on('keyup change clear', function() {
                                if (that.search() !== this.value) {
                                    that.search(this.value).draw();
                                }
                            });

                        });
                },
                processing: true,
                serverSide: true,
                ajax: '/master-produk',
                columns: [
                    {data: 'DT_RowIndex'  },
                    {data: 'action'       },
                    {data: 'Product_Code' },
                    {data: 'Product_Name' },
                    {data: 'stock'        },
                    {data: 'CompanyName'  },
                    {data: 'Category_Name'},
                    {data: 'UOM_Code'     },
                    {data: 'Order_Price'  },
                    {data: 'Sales_Price'  },
                    {data: 'image'        },
                    {data: 'Discontinued' },
                ]
            });
            $('.table-product tfoot th').each(function() {
                var title = $(this).text();
                $(this).html('<input type="text" class="form-control shadow" placeholder="search" />');
            });
        });

        @if(\Session::has('kodeproduk'))
            swal.fire({
                icon: 'error',
                title: 'Kode Produk Sama',
                text: "{{ \Session::get('kodeproduk') }}"
            });
        @elseif(\Session::has('error') && \Session::get('error') == 'Produk gagal diperbarui, mohon periksa ulang data yang anda ubah.')
            document.getElementById('updates').hidden = false;
            document.getElementById('inserts').hidden = true;
            document.getElementById('selects').hidden = true;
            document.getElementById('fsView').hidden = true;
        @elseif(\Session::has('error') && \Session::get('error') == 'Produk gagal ditambahkan, mohon periksa ulang data yang anda tambahkan.')
            document.getElementById('inserts').hidden = false;
            document.getElementById('updates').hidden = true;
            document.getElementById('selects').hidden = true;
            document.getElementById('fsView').hidden = true;
        @endif
    });

    function insert() {
        $('#inserts').attr('hidden', false);
        $('#selects').attr('hidden', true);
        $('#updates').attr('hidden', true);
        $('#fsView').attr('hidden', true);
    }

    function firstStock() {
        $('#inserts').attr('hidden', true);
        $('#selects').attr('hidden', true);
        $('#updates').attr('hidden', true);
        $('#fsView').attr('hidden', false);
    }

    function select() {
        $('#selects').attr('hidden', false);
        $('#inserts').attr('hidden', true);
        $('#updates').attr('hidden', true);
        $('#fsView').attr('hidden', true);
    }

    function update(i) {
        $('#updates').attr('hidden', false);
        $('#inserts').attr('hidden', true);
        $('#selects').attr('hidden', true);
        $('#fsView').attr('hidden', true);

        $.ajax({
            type: "get",
            url: "/master-produk/edit",
            data: {id : i},
            success: function (response) {
                //Isian Data Untuk Edit
                //$('#stock'       ).val (response.);
                $('#id'          ).val (i);
                $('#kode'        ).val (response.Product_Code);
                $('#nama'        ).val (response.Product_Name);
                $('#hargaAwal'   ).val (response.First_Price );
                $('#hargaBeli'   ).val (response.Order_Price );
                $('#hargaJual'   ).val (response.Sales_Price );
                $('#stokMinimum' ).val (response.Stock_Min   );
                $('#deskripsi'   ).html(response.Description );
                $('#satuan'      ).val (response.UOM_ID      ).select2().trigger('change');
                $('#kategori'    ).val (response.Category_ID ).select2().trigger('change');
                $('#supplier'    ).val (response.SupplierID  ).select2().trigger('change');
            }
        });
    }
</script>

@endsection
