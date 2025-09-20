@extends('layout.master')
@section('title', 'Laporan Stock Barang')
@section('content')

<div class="container-fluid mt-3">
    <div class="card border-0 shadow mb-4" id="views">
        <div class="card-body mt-3" id="printArea">
            <div class="row">
                <div class="col-sm-4"><img src="../../assets/img/brand/light.svg" height="70" width="50" alt="Volt Logo">
                </div>
                <div class="col-sm-4 text-center h3">
                    BIG TOOL SUKSES SEJAHTERA
                    <p class="h5">SURABAYA</p>
                    <p class="h5">Telepon: 034908913</p>
                </div>
                <div class="col-sm-4"></div>
            </div>
            <div class="divider"></div>
            <div class="row">
                <div class="col-sm-12 text-center h5">
                    LAPORAN RIWAYAT STOK BARANG
                    <br>
                    {{ \Carbon\Carbon::now('Asia/Jakarta')->format('d-m-Y') }}
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-striped shadow" id="datatable">
                    <thead>
                        <tr>
                            <th class=" text-center">NO</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>First Stock</th>
                            <th>Qty Pembelian</th>
                            <th>Qty Penjualan</th>
                            <th>Qty Return Pembelian</th>
                            <th>Qty Return Penjualan</th>
                            <th>Selisih Stock Opname</th>
                            <th>Stok Gudang A</th>
                            <th>Stok Gudang B</th>
                            <th>Stok</th>
                            <th>Satuan</th>
                            <th>Harga Pokok</th>
                            <th>Nilai Total</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <td></td>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>First Stock</th>
                            <th>Qty Pembelian</th>
                            <th>Qty Penjualan</th>
                            <th>Qty Return Pembelian</th>
                            <th>Qty Return Penjualan</th>
                            <th>Selisih Stock Opname</th>
                            <th>Stok Gudang A</th>
                            <th>Stok Gudang B</th>
                            <th>Stok</th>
                            <th>Satuan</th>
                            <th>Harga Pokok</th>
                            <th>Nilai Total</th>
                        </tr>
                    </tfoot>
                    <?php $totals = 0; ?>
                    @foreach ($stock as $s)
                    <?php $totals = $totals + ($s->Order_Price * $s->Stock); ?>
                    <tr>
                        <td class=" text-center">{{ $loop->index + 1 }}</td>
                        <td>{{ $s->Product_Code }}</td>
                        <td>{{ $s->Product_name }}</td>
                        <td>{{ $s->First_Stock }}</td>
                        <td>{{ $s->QtyOrder }}</td>
                        <td>{{ $s->QtySales }}</td>
                        <td>{{ $s->QtyOrderReturn }}</td>
                        <td>{{ $s->QtySalesReturn }}</td>
                        <td>{{ $s->Qty_Selisih_Stock_Opname }}</td>
                        <td>{{ $s->Stock_Gudang_1 }}</td>
                        <td>{{ $s->Stock_Gudang_2 }}</td>
                        <td>{{ number_format($s->Stock, 0, '','.') }}</td>
                        <td>{{ $s->UOM_Code }}</td>
                        <td>Rp. {{ number_format($s->Order_Price, 0, '', '.') }}</td>
                        <td>Rp. {{ number_format($s->Order_Price * $s->Stock, 0, '', '.') }}</td>
                    </tr>
                    @endforeach
                </table>

                <p class="text-end">Grand Total : Rp. {{ number_format($totals, 0, '', '.') }}</p>

            </div>
        </div>
    </div>
    <div class="row mt-3">
        <div class="col">
            <button type="button" class="btn" onclick="printDiv('printArea')" style="float:left">
                <i class="fa fa-print"></i> Print
            </button>
        </div>
    </div>
</div>
</div>


@endsection
