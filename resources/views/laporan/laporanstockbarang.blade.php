@extends('layout.master')
@section('title', 'Laporan Stock Barang')
@section('content')

<div class="container-fluid mt-3">
    <div class="card border-0 shadow mb-4" id="views">
        <div class="card-body mt-3" id="printArea">
            <div class="row">
                <div class="col-sm-12 text-center h3">
                    BIGTOOL SUKSES SEJAHTERA
                    <p class="h5">SURABAYA</p>
                    <p class="h5">Telepon: 081-234-23985</p>
                </div>
            </div>
            <div class="divider"></div>
            <div class="row">
                <div class="col-sm-12 text-center h5">
                    LAPORAN STOK BARANG
                    <br>
                    {{ \Carbon\Carbon::now('Asia/Jakarta')->format('d-m-Y') }}
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-striped shadow" id="datatable2">
                    <thead>
                        <tr>
                            <th class=" text-center">No</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Stok</th>
                            <th>Satuan</th>
                            <th>Harga Pokok</th>
                            <th>Nilai Total</th>
                            {{-- <th>Stok Gudang A</th>
                            <th>Stok Gudang B</th> --}}
                        </tr>
                    </thead>
                    <!--<tfoot>
                        <tr>
                            <td></td>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Stok</th>
                            <th>Satuan</th>
                            <th>Harga Pokok</th>
                            <th>Nilai Total</th>
                            {{-- <th>Stok Gudang A</th>
                            <th>Stok Gudang B</th> --}}
                        </tr>
                    </tfoot>-->
                    <?php $totals = 0; ?>
                    @foreach ($stock as $s)
                    <?php $totals = $totals + ($s->Order_Price * $s->Stock); ?>
                    <tr>
                        <td class=" text-center">{{ $loop->index + 1 }}</td>
                        <td>{{ $s->Product_Code }}</td>
                        <td>{{ $s->Product_name }}</td>
                        <td>{{ number_format($s->Stock, 0, '','.') }}</td>
                        <td>{{ $s->UOM_Code }}</td>
                        <td>Rp. {{ number_format($s->Order_Price, 0, '', '.') }}</td>
                        <td>Rp. {{ number_format($s->Order_Price * $s->Stock, 0, '', '.') }}</td>
                        {{-- <td>{{ $s->Stock_Gudang_1 }}</td>
                        <td>{{ $s->Stock_Gudang_2 }}</td> --}}
                    </tr>
                    @endforeach
                </table>
                <table>
                    <tbody>
                        <tr>
                            <td class="text-end" colspan="6">Total :</td>
                            <td>Rp. {{ number_format($totals, 0, '', '.') }}</td>
                        </tr>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>

<div class="container-fluid mt-3">
    <div class="card border-0 ">
        <div class="card-body rounded shadow">
            <div class="row">
                <div class="col-md-12">
                    <a href="/laporanstokbarangcetak" class="btn" style="float:left">
                        <i class="fa fa-print"></i> Print / PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>



@endsection
