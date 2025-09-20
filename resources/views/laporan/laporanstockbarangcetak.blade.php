@extends('layout.master')
@section('title', 'Laporan Stock Barang')
@section('content')

<div class="container-fluid mt-3">
    <div class="card border-0 shadow rounded mb-3">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <label>Tampilkan Stock Kosong:</label>
                    <select id="option" class="form-select shadow">
                        <option value="Y">Y</option>
                        <option value="N" {{ isset($val) ? 'selected' : '' }}>N</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid mt-3">
    <div class="card border-0 shadow mb-4" id="views">
        <div class="card-body mt-3" id="printArea">
            <div class="row">
                <div class="col-sm-12 text-center h3">
                    <h3> LAPORAN STOK BARANG</h3>
                    BIGTOOL SUKSES SEJAHTERA
                    <p class="h5">SURABAYA | Telepon: 081-234-23985</p>
                    <h6>{{ \Carbon\Carbon::now('Asia/Jakarta')->format('d-m-Y') }}</h6>
                </div>
            </div>
            <div class="divider"></div>
                <table class="shadow table" id="">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Stok</th>
                            <th>Satuan</th>
                            <th>HPP</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <?php $totals = 0; ?>
                    @foreach ($stock as $s)
                    <?php $totals = $totals + ($s->Order_Price * $s->Stock); ?>
                    <tr class="tablerow" data-stock="{{ $s->Stock }}">
                        <td>{{ $loop->index + 1 }}</td>
                        <td>{{ $s->Product_Code }}</td>
                        <td>{{ $s->Product_name }}</td>
                        <td>{{ number_format($s->Stock, 0, '','.') }}</td>
                        <td>{{ $s->UOM_Code }}</td>
                        <td class="text-end">{{ number_format($s->Order_Price, 0, '', '.') }}</td>
                        <td class="text-end">{{ number_format($s->Order_Price * $s->Stock, 0, '', '.') }}</td>
                    </tr>
                    @endforeach
                    <tr>
                        <td class="text-end" colspan="6"><strong>Grand Total :</strong></td>
                        <td><strong>{{ number_format($totals, 0, '', '.') }}</strong></td>
                    </tr>
                </table>
        </div>
    </div>
</div>

<div class="container-fluid mt-3 shadow rounded bg-white mb-3">
    <div class="row">
        <div class="col">
            <button type="button" class="btn" onclick="printDiv('printArea')" style="float:left">
                <i class="fa fa-print"></i> Print / PDF
            </button>
        </div>
    </div>
</div>

<script>
    $('#option').on('change', function () {
        if ($(this).val() == 'Y'){
            window.location.href = '/laporanstokbarangcetak';
        } else {
            window.location.href = '/laporanstokbarangcetak?val=N';
        }
    });
</script>


@endsection
