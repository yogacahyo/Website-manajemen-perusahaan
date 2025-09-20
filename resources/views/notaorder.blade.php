@extends('layout.master')
@section('title', 'Faktur Pembelian')
@section('content')

<div class="container mt-3 card" style="font-family:Arial, Helvetica, sans-serif; letter-spacing:1px">
    <div class="card-body" id="printArea">
        <div class="row">
            {{-- <div class="col-sm-1"><img src="../../assets/img/brand/logo.jpg" class="img" alt="Volt Logo">
            </div> --}}
            <div class="col-sm-4 h6">
                <strong>
                    CV Bigtool Sukses Sejahtera
                    <br>
                    SURABAYA
                    <br>
                    Telp 081-234-23985
                </strong>
            </div>
            <div class="col-sm-8 text-end h3">
                Faktur Pembelian
            </div>
            <div class="divider"></div>
        </div>
        <div class="row">
            <div class="col-sm-6">
                <table>
                    <tbody>
                        <tr>
                            <td style="font-size:14px" colspan="2">Kpd Yth.</td>
                        </tr>
                        <tr>
                            <td style="font-size:14px">Nama</td>
                            <td style="font-size:14px">&nbsp; : {{ $data[0]->CompanyName }}</td>
                        </tr>
                        <tr>
                            <td style="font-size:14px">Telp.</td>
                            <td style="font-size:14px">&nbsp; : {{ $data[0]->Phone }}</td>
                        </tr>
                        <tr>
                            <td style="font-size:14px">Alamat</td>
                            <td style="font-size:14px">&nbsp; : {{ $data[0]->Address }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="col-sm-6">
                <table style="float: right">
                    <tbody>
                        <tr>
                            <td style="font-size:14px">No Invoice</td>
                            <td style="font-size:14px">&nbsp; : {{ $data[0]->No_Nota}}</td>
                        </tr>
                        <tr>
                            <td style="font-size:14px">Tanggal</td>
                            <td style="font-size:14px">&nbsp; : {{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $data[0]->OrderDate)->format('d-M-Y') }}</td>
                        </tr>
                        <tr>
                            <td style="font-size:14px">Pembayaran</td>
                            <td style="font-size:14px">&nbsp; : {{ $data[0]->GrandTotalOrder > $data[0]->Tunai ? 'Hutang' : 'Tunai' }}</td>
                        </tr>
                        <tr>
                            <td style="font-size:14px">Tempo</td>
                            <td style="font-size:14px">&nbsp; : {{ \Carbon\Carbon::createFromFormat('Y-m-d', $data[0]->DueDatePayOrder)->format('d-M-Y') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="row">
            <table class="table mt-3 mb-3">
                <thead>
                    <tr>
                        <th style="padding: 0 0 0 0">No.</th>
                        <th style="padding: 0 0 0 0">Nama Barang</th>
                        <th style="padding: 0 0 0 0">Qty</th>
                        <th style="padding: 0 0 0 0">Satuan</th>
                        <th style="padding: 0 0 0 0">Harga Satuan</th>
                        <th style="padding: 0 0 0 0">Diskon</th>
                        <th style="padding: 0 0 0 0">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $d)
                    <tr>
                        <td style="padding: 0px 0px 0px 0px; font-size:18px">{{ $loop->index + 1 }}</td>
                        <td style="padding: 0px 0px 0px 0px; font-size:18px">{{ $d->Product_Name }}</td>
                        <td style="padding: 0px 0px 0px 0px; font-size:18px">{{ $d->Order_Qty }}</td>
                        <td style="padding: 0px 0px 0px 0px; font-size:18px">{{ $d->UOM_Code }}</td>
                        <td style="padding: 0px 0px 0px 0px; font-size:18px">Rp. {{ number_format($d->Price_Order, 0, '', '.') }}</td>
                        <td style="padding: 0px 0px 0px 0px; font-size:18px">Rp. {{ number_format($d->Diskon, 0, '', '.') }}</td>
                        <td style="padding: 0px 0px 0px 0px; font-size:18px">Rp. {{ number_format(($d->Price_Order- $d->Diskon) * $d->Order_Qty, 0, '', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="row">
            <div class="col-sm-2">
            <strong>Ekspedisi:</strong>
            <br>
            {{ $data[0]->EkspedisiNama }}<br>
            </div>
            <div class="col-sm-5">
                <label>Catatan:</label>
                <p class="p-2">{{ $data[0]->Catatan ? $data[0]->Catatan : '-'  }}
                </p>
            </div>
            <div class="col-sm-5">
                <table style="float:right">
                    <tbody>
                        <tr>
                            <td style="font-size:14px">Sub Total</td>
                            <td style="font-size:14px">&nbsp;:</td>
                            <td style="font-size:14px">&nbsp;Rp.</td>
                            <td style="font-size:14px" class="text-end">&nbsp;{{ number_format($data[0]->SubTotal,          0, '', '.') }}</td>
                        </tr>
                        <tr>
                            <td style="font-size:14px">PPN 11% (inc)</td>
                            <td style="font-size:14px">&nbsp;:</td>
                            <td style="font-size:14px">&nbsp;Rp.</td>
                            <td style="font-size:14px" class="text-end">&nbsp;{{ number_format($data[0]->SubTotal/111*11,   0, '', '.') }}</td>
                        </tr>
                        <tr>
                            <td style="font-size:14px">Ongkos Kirim</td>
                            <td style="font-size:14px">&nbsp;:</td>
                            <td style="font-size:14px">&nbsp;Rp.</td>
                            <td style="font-size:14px" class="text-end">&nbsp;{{ number_format($data[0]->Biaya_Pengiriman,  0, '', '.') }}</td>
                        </tr>
                        <tr>
                            <td style="font-size:14px">Grand Total</td>
                            <td style="font-size:14px">&nbsp;:</td>
                            <td style="font-size:14px">&nbsp;Rp.</td>
                            <td style="font-size:14px" class="text-end">&nbsp;{{ number_format($data[0]->GrandTotalOrder,   0, '', '.') }}</td>
                        </tr>
                        <tr>
                            <td style="font-size:14px">Uang Muka</td>
                            <td style="font-size:14px">&nbsp;:</td>
                            <td style="font-size:14px">&nbsp;Rp.</td>
                            <td style="font-size:14px" class="text-end">&nbsp;{{ number_format($data[0]->Tunai              , 0, '', '.') }}</td>
                        </tr>
                        <tr>
                            <td style="font-size:14px">Sisa Dibayar</td>
                            <td style="font-size:14px">&nbsp;:</td>
                            <td style="font-size:14px">&nbsp;Rp.</td>
                            <td style="font-size:14px" class="text-end">&nbsp;{{ number_format($data[0]->GrandTotalOrder - $data[0]->Tunai, 0, '', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-4 text-center">
                SUPPLIER
                <br>
                <br>
                <br>
                <div class="divider"></div>
            </div>
            <div class="col-sm-4 text-center">
                BIGTOOL SUKSES
                <br>
                <br>
                <br>
                {{ $data[0]->EmployeeName }}
                <div class="divider"></div>
            </div>
        </div>
    </div>
</div>

<div class="card mt-3 bg-white container rounded mb-3" style="width:1080px;">
    <button type="button" class="btn form-control" onclick="printDiv('printArea')">
        <i class="fa fa-print"></i> Print
    </button>
</div>


@endsection
