@extends('layout.master')
@section('title', 'Pricelist')
@section('content')

<div class="card border-0 shadow mb-4">
    <div class="card-body">
        <p>
            <strong>
                Filter Harga
            </strong>
        </p>
        <div class="divider"></div>
        <label style="margin-left:12px"><input type="checkbox" class="form-check-inpu" id="harga1"> Harga 1</label>
        <label style="margin-left:12px"><input type="checkbox" class="form-check-inpu" id="harga2"> Harga 2</label>
        <label style="margin-left:12px"><input type="checkbox" class="form-check-inpu" id="harga3"> Harga 3</label>
    </div>
</div>


<div class="card border-0 shadow mb-4">
    <div id="printArea">
        <div class="card-body">
            <p>
                <strong>
                    Daftar Harga Barang - Jatim Hardware
                </strong>
            </p>
            <div class="divider"></div>
            <table class="table table-striped shadow dt-responsive" id="datatable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Stock</th>
                        <th class="satu" hidden>Harga</th>
                        <th class="dua"  hidden>Harga</th>
                        <th class="tiga" hidden>Harga</th>
                    </tr>
                </thead>
                <tfoot>
                    <td></td>
                    <th>Nama Produk</th>
                    <th>Stock</th>
                    <th class="satu" hidden>Harga</th>
                    <th class="dua"  hidden>Harga</th>
                    <th class="tiga" hidden>Harga</th>
                </tfoot>
                <tbody>
                    @foreach ($data as $d)
                        <tr>
                            <td>{{ $loop->index + 1 }}</td>
                            <td>{{ $d->Product_name }}</td>
                            <td>{{ $d->Stock }}</td>
                            <td class="satu" hidden>Rp. {{ number_format($d->Sales_Price1, 0, '', '.') }}</td>
                            <td class="dua"  hidden>Rp. {{ number_format($d->Sales_Price2, 0, '', '.') }}</td>
                            <td class="tiga" hidden>Rp. {{ number_format($d->Sales_Price3, 0, '', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="row mt-3">
        <div class="col">
            <button type="button" class="btn" onclick="printDiv('printArea')" style="float:left">
                <i class="fa fa-print"></i> Print
            </button>
        </div>
        <div class="col"></div>
    </div>
</div>

<script>
$('#harga1').click(function () {
    if (this.checked){
        $('.satu').attr('hidden', false);
    } else {
        $('.satu').attr('hidden', true);
    }
});

$('#harga2').click(function () {
    if (this.checked){
        $('.dua').attr('hidden', false);
    } else {
        $('.dua').attr('hidden', true);
    }
});

$('#harga3').click(function () {
    if (this.checked){
        $('.tiga').attr('hidden', false);
    } else {
        $('.tiga').attr('hidden', true);
    }
});
</script>

@endsection
