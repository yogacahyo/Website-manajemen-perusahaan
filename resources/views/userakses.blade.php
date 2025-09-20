@extends('layout.master')
@section('title', 'User Akses')
@section('content')

@if(session('title') != 'Owner')
<script>
    window.location.href = '/';
    alert('Anda Tidak Memiliki Akses!');
</script>
@endif

<div class="card border-0 shadow mb-4">
    <div class="card-body">
        <p>
            <strong>
                Pengaturan Hak Akses
            </strong>
        </p>
        <div class="divider"></div>
        <form action="/user-store" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-3">
                    <label>Pegawai</label>
                    <select id="emp" name="emp" class="form-control select2" onchange="akses()">
                        <option selected disabled>Pilih Pegawai</option>
                        @foreach ($emp as $e)
                            <option value="{{ $e->EmployeeID }}">{{ $e->EmployeeName }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-4">
                    <h4>Perusahaan</h4>
                        <label><input type="checkbox" name="pegawai" class="perusahaan form-check-input"> Pegawai</label><br>
                        <label><input type="checkbox" name="supplier" class="perusahaan form-check-input"> Supplier</label><br>
                        <label><input type="checkbox" name="ekspedisi" class="perusahaan form-check-input"> Ekspedisi</label><br>
                        <label><input type="checkbox" name="customer" class="perusahaan form-check-input"> Customer</label><br>
                        <br>
                </div>
                <div class="col-md-4">
                <h4>Barang</h4>
                    <label><input type="checkbox" name="kategori_produk" class="Barang form-check-input"> Kategori Produk</label><br>
                    <label><input type="checkbox" name="satuan" class="Barang form-check-input"> Satuan</label><br>
                    <label><input type="checkbox" name="produk" class="Barang form-check-input"> Produk</label><br>
                    <br>
                </div>
                <div class="col-md-4">
                <h4>Stock</h4>
                    <label><input type="checkbox" name="migrasi" class="stock form-check-input"> Migrasi</label><br>
                    <label><input type="checkbox" name="penyesuaian_stock" class="stock form-check-input"> Penyesuaian Stock</label><br>
                    <label><input type="checkbox" name="pricelist" class="stock form-check-input"> Price List</label><br>
                    <br>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <h4>Pembelian</h4>
                        <label><input type="checkbox" name="beli" class="pembelian form-check-input"> Beli</label><br>
                        <label><input type="checkbox" name="pembayaran_beli" class="pembelian form-check-input"> Pembayaran</label><br>
                        <label><input type="checkbox" name="retur" class="pembelian form-check-input"> Retur</label><br>
                        <br>
                </div>
                <div class="col-md-4">
                <h4>Penjualan</h4>
                    <label><input type="checkbox" name="jual" class="penjualan form-check-input"> Jual</label><br>
                    <label><input type="checkbox" name="pembayaran_jual" class="penjualan form-check-input"> Pembayaran</label><br>
                    <label><input type="checkbox" name="retur" class="penjualan form-check-input"> Retur</label><br>
                    <br>
                </div>
                <div class="col-md-4">
                <h4>Laporan</h4>
                    <label><input type="checkbox" name="neraca" class="laporan form-check-input"> Neraca</label><br>
                    <label><input type="checkbox" name="buku_besar" class="laporan form-check-input"> Buku Besar</label><br>
                    <label><input type="checkbox" name="buku_besar_pembantu" class="laporan form-check-input"> Buku Besar Pembantu</label><br>
                    <label><input type="checkbox" name="laba/rugi_usaha" class="laporan form-check-input"> Laba/Rugi Usaha</label><br>
                    <label><input type="checkbox" name="laporan_penjualan" class="laporan form-check-input"> Penjualan</label><br>
                    <label><input type="checkbox" name="stock_barang" class="laporan form-check-input"> Stock Barang</label><br>
                    <br>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <h4>Beban Usaha</h4>
                        <label><input type="checkbox" name="pos_beban_usaha" class="bebanusaha form-check-input"> Pos Beban Usaha</label><br>
                        <label><input type="checkbox" name="beban_usaha" class="bebanusaha form-check-input"> Beban Usaha</label><br>
                        <br>
                </div>
                <div class="col-md-4">
                <h4>Pendapatan Usaha</h4>
                    <label><input type="checkbox" name="pos_pendapatan" class="pendapatanusaha form-check-input"> Pos Pendapatan</label><br>
                    <label><input type="checkbox" name="pendapatan_usaha" class="pendapatanusaha form-check-input"> Pendapatan Usaha</label><br>
                    <br>
                </div>
            </div>
            <button class="btn btn-sm shadow btn-primary" type="submit"><i class="fa fa-save"></i> Simpan</button>
        </form>
    </div>
</div>

<script>
    $(document).ready(function () {
        $('.form-check-input').attr('disabled', true);
        console.clear();
    });

    function akses(){
        $('.form-check-input').attr('disabled', false);
        $('.form-check-input').attr('checked', false);

        $.ajax({
            type: "get",
            url: "/user-akses",
            data: {'data' : $('#emp').val()},
            success: function (data) {
                console.clear();
                console.log(data);
                for (i in data){
                    $('input[name="'+data[i].Modul_Name+'"]').attr('checked', true);
                }
            }
        });
    }

</script>
@endsection
