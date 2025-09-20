@extends('layout.master')
@section('title', 'Nota Retur')
@section('content')

<div class="container-fluid mt-3">
    <div class="card border-0 shadow mb-4" id="views">
        <div class="card-body mt-3" id="printArea">
            <div class="row">
                {{-- <div class="col-md-1">
                    <img src="../../assets/img/brand/logo.jpg" class="img" alt="Volt Logo">
                </div> --}}
                <div class="col-md-4">
                    CV. Bigtool Sukses Sejahtera
                    <br>
                    SURABAYA
                    <br>
                    Telp 08123127841
                </div>
                <div class="col-md-8">
                    <h4 class="text-end">FAKTUR RETUR PENJUALAN</h4>
                    <h6 class="text-end">{{ $data[0]->No_Nota_Sales }}</h6>
                </div>
                <div class="divider"></div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    Kepada Yth :
                    <br>
                    {{ $cust->CustomerStore }}
                    <br>
                    {{ $cust->Address }}
                </div>
            </div>

            <div class="row">
                <table class="table table-striped shadow">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>KODE</th>
                            <th>URAIAN</th>
                            <th>JUMLAH</th>
                            <th>HRG SAT</th>
                            <th>DISC/ SAT</th>
                            <th>SUBTOTAL</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $d)
                        <tr>
                            <td style="padding: 0px 0px 0px 0px;">{{ $loop->index + 1 }}</td>
                            <td style="padding: 0px 0px 0px 0px;">{{ $d->Product_Code }}</td>
                            <td style="padding: 0px 0px 0px 0px;">{{ $d->Product_Name }}</td>
                            <td style="padding: 0px 0px 0px 0px;">{{ $d->Quantity . ' ' . $d->UOM_Code}}</td>
                            <td style="padding: 0px 0px 0px 0px;">{{ number_format($d->SalePrice, 0, '','.') }}</td>
                            <td style="padding: 0px 0px 0px 0px;">{{ number_format($d->Diskon, 0, '','.') }}</td>
                            <td style="padding: 0px 0px 0px 0px;">{{ number_format($d->Total, 0, '','.') }}</td>
                            <td style="padding: 0px 0px 0px 0px;">{{ $d->Status_Barang }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="row">
                <div class="col-sm-6">
                    <br>
                    1. KOMPLAIN BARANG SALAH MAX 7 HARI DARI TANGGAL NOTA
                    <br>
                    2. PEMBAYARAN MOHON TRANSFER KE BCA A/C 0361-2470-00
                    <br>
                    3. a/n Bigtool Sukses Sejahtera
                    <br>
                    4. Selain itu dianggap tidak sah.
                </div>
                <div class="col-sm-6">
                    <p class="mt-3 text-right">Total : Rp. {{ number_format($data->sum('Total'), 0, '', '.') }}</p>
                    <div class="divider"></div>
                    <p class="mt-0 text-right" style="margin-top:0px">Terbilang <span id="terbilang"></span> rupiah</p>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-sm-2 text-center">
                    ADMIN
                    <br>
                    <br>
                    <br>
                    <div class="divider"></div>
                </div>
                <div class="col-sm-2 text-center">
                    GUDANG
                    <br>
                    <br>
                    <br>
                    <div class="divider"></div>
                </div>
                <div class="col-sm-2 text-center">
                    DRIVER
                    <br>
                    <br>
                    <br>
                    <div class="divider"></div>
                </div>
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
</div>

<script>
        var terbilang = intToEnglish({{ $data->sum('Total') }});
        $('#terbilang').text(terbilang);
</script>

 @endsection
