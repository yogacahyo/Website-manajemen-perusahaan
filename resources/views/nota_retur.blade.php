@extends('layout.master')
@section('title', 'Nota Retur')
@section('content')

<div class="container-fluid mt-3">
    <div class="card border-0 shadow mb-4" id="views">
        <div class="card-body mt-3" id="printArea">
            <div class="row">
                <div class="col-md-1">
                    <img src="../../assets/img/brand/logo.jpg" class="img" alt="Volt Logo">
                </div>
                <div class="col-md-3">
                    CV> Bigtool Sukses Sejahtera
                    <br>
                    SURABAYA
                    <br>
                    Telp 08123127841
                </div>
                <div class="col-md-8">
                    <h4 class="text-end">FAKTUR RETUR PEMBELIAN</h4>
                    <h6 class="text-end">{{ $data[0]->No_Nota }}</h6>
                </div>
                <div class="divider"></div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    Dari :
                    <br>
                    {{ $supp->CompanyName }}
                    <br>
                    {{ $supp->Address }}
                </div>
            </div>
            <div class="row">
                <table class="table table-striped shadow">
                    <thead>
                        <tr>
                            <td>No.</td>
                            <td>KODE</td>
                            <td>URAIAN</td>
                            <td>JUMLAH</td>
                            <td>HRG SAT</td>
                            <td>DISC/ SAT</td>
                            <td>SUBTOTAL</td>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $d)
                        <tr>
                            <td style="padding: 0px 0px 0px 0px;" class="text-center">{{ $loop->index + 1 }}</td>
                            <td style="padding: 0px 0px 0px 0px;">{{ $d->Product_Code }}</td>
                            <td style="padding: 0px 0px 0px 0px;">{{ $d->Product_Name }}</td>
                            <td style="padding: 0px 0px 0px 0px;">{{ $d->Quantity . ' ' . $d->UOM_Code}}</td>
                            <td style="padding: 0px 0px 0px 0px;">{{ number_format($d->OrderPrice, 0, '', '.') }}</td>
                            <td style="padding: 0px 0px 0px 0px;">{{ number_format($d->Diskon, 0, '', '.') }}</td>
                            <td style="padding: 0px 0px 0px 0px;">{{ number_format(($d->OrderPrice- $d->Diskon) * $d->Quantity, 0, '', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="row">
                <div class="col-sm-6">
                
                </div>
                <div class="col-sm-6">
                    <p class="mt-3 text-right">Total : Rp. {{ number_format($data->sum('Total'), 0, '', '.') }}</p>
                    <div class="divider"></div>
                    <p class="mt-0 text-right" style="margin-top:0px">Terbilang <span id="terbilang"></span> rupiah</p>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-2 text-center">
                    <br>
                    ADMIN
                    <br>
                    <br>
                    <br>
                    <br>
                    <div class="divider"></div>
                </div>
                <div class="col-sm-2 text-center">
                    <br>
                    GUDANG
                    <br>
                    <br>
                    <br>
                    <br>
                    <div class="divider"></div>
                </div>
                <div class="col-sm-2 text-center">
                    <br>
                    DRIVER
                    <br>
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
