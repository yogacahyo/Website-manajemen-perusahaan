@extends('layout.master')
@section('title', 'Faktur Penjualan')
@section('content')

<input type="hidden" id="id" value="{{$data[0]->Sales_ID}}">

<div class="container-fluid mt-3" style="width:950px; font-family:Arial, Helvetica, sans-serif; letter-spacing:1px">
    <div class="card border-0 shadow" id="printArea">
        @for($i = 0; $i < 3; $i++)
        <div class="card-body" style="
        @if($i == 0)
        background-image  : url('/assets/img/asli.png');
        @elseif($i == 1)
        background-image  : url('/assets/img/copy.png');
        @else
        background-image  : url('/assets/img/gudang.png');
        @endif
        background-repeat : no-repeat;
        background-size   : 100% 100%;
        background-color: rgba(255,255,255,0.7);
        background-blend-mode: lighten;
        ">
            <table style="width:100%" class="table table-borderless mb-0">
                <tbody>
                    <tr>
                        <td style="padding:0 0 0 0">
                            <h5><b>CV.Bigtool Sukses Sejahtera</b></h5>
                            <b>Surabaya | Telp. 081-234-23985</b>
                        </td>
                        <td class="text-end" style="padding:0 0 0 0">
                            <b class="mb-0">
                                <i>
                                @if($i == 0)
                                Asli
                                @elseif($i == 1)
                                Copy
                                @else
                                Gudang
                                @endif
                            </i>
                            </b>
                            <h5 class="mt-0">Faktur Penjualan</h5>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="thinline mt-0"></div>


            <table style="width:100%;" class="">
                <tbody style="font-size:10px">
                    <tr>
                        <td style="padding: 0px 0px 0px 0px;">Kpd Yth.</td>
                        <td style="padding: 0px 0px 0px 0px;"></td>
                        <td style="padding: 0px 0px 0px 0px;" class="text-end">Sales</td>
                        <td style="padding: 0px 0px 0px 0px;" class="text-end">{{ $sales }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0px 0px 0px 0px;">Nama</td>
                        <td style="padding: 0px 0px 0px 0px;">{{ $data[0]->CustomerStore }}</td>
                        <td style="padding: 0px 0px 0px 0px;" class="text-end">No. Invoice</td>
                        <td style="padding: 0px 0px 0px 0px;" class="text-end">{{ $data[0]->No_Nota_Sales }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0px 0px 0px 0px;">No. Telp.</td>
                        <td style="padding: 0px 0px 0px 0px;">{{ $data[0]->CustomerPhone }}</td>
                        <td style="padding: 0px 0px 0px 0px;" class="text-end">Tanggal</td>
                        <td style="padding: 0px 0px 0px 0px;" class="text-end">{{ \Carbon\Carbon::createFromFormat('Y-m-d', $data[0]->ETD)->format('d-M-Y') }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0px 0px 0px 0px; vertical-align: top; text-align: left;">Alamat</td>
                        <td style="padding: 0px 0px 0px 0px; width:50%">{{ $data[0]->Address}}</td>
                        <td style="padding: 0px 0px 0px 0px; vertical-align: top; text-align: left;" class="text-end">Pembayaran</td>
                        <td style="padding: 0px 0px 0px 0px; vertical-align: top; text-align: left;" class="text-end">{{ $data[0]->GrandTotalSale > $data[0]->Tunai ? 'Hutang' : 'Tunai' }}</td>
                    </tr>
                </tbody>
            </table>

            <div class="row">
                <table class="table table-bordered mb-1" style="">
                    <tbody>
                        <tr>
                            <td style="padding: 0px 0px 0px 0px; font-size:12px" class="text-center">No.</td>
                            <td style="padding: 0px 0px 0px 0px; font-size:12px" class="text-center">Nama Barang</td>
                            <td style="padding: 0px 0px 0px 0px; font-size:12px" class="text-center">Qty</td>
                            <td style="padding: 0px 0px 0px 0px; font-size:12px" class="text-center">Satuan</td>
                            <td style="padding: 0px 0px 0px 0px; font-size:12px" class="text-center">Harga Satuan</td>
                            <td style="padding: 0px 0px 0px 0px; font-size:12px" class="text-center">Diskon</td>
                            <td style="padding: 0px 0px 0px 0px; font-size:12px" class="text-center">Total</td>
                        </tr>
                        @for($x = 0; $x < 1; $x++)
                        @foreach($data as $d)
                        <tr>
                            <td style="padding: 0px 0px 0px 0px; font-size:12px" class="text-center">{{ $loop->index + 1 }}</td>
                            <td style="padding: 0px 0px 0px 0px; font-size:12px">{{ $d->Product_Name }}</td>
                            <td style="padding: 0px 0px 0px 0px; font-size:12px" class="text-center">{{ $d->Sales_Qty }}</td>
                            <td style="padding: 0px 0px 0px 0px; font-size:12px" class="text-center">{{ $d->UOM_Name }}</td>
                            <td style="padding: 0px 0px 0px 0px; font-size:12px" class="text-end">{{ number_format($d->Sales_Price, 0, '', '.') }}</td>
                            <td style="padding: 0px 0px 0px 0px; font-size:12px" class="text-end">{{ number_format($d->Diskon / $d->Sales_Price * 100, 0, '', '.') }}%</td>
                            <td style="padding: 0px 0px 0px 0px; font-size:12px" class="text-end">{{ number_format(($d->Sales_Price- $d->Diskon) * $d->Sales_Qty, 0, '', '.') }}</td>
                        </tr>
                        @endforeach
                        @endfor
                    </tbody>
                </table>
            </div>

            <table class="table table-borderless mt-0 mb-0">
                <tbody>
                    <tr>
                        <td class="p-0">
                            <p style="font-size:12px; padding: 0 0 0 0;" class="mb-0">Ekspedisi : {{ $data[0]->Kurir == 0 ? '-' : $data[0]->EkspedisiNama }}</p>
                            <ul>
                                <li style="font-size:10px">PEMBAYARAN DENGAN BG, CEK, TRANSFER</li>
                                <li style="font-size:14px">HANYA MELALUI REKENING <strong>BCA. 0361247000</strong></li>
                                <li style="font-size:10px">a/n BIGTOOL SUKSES SEJAHTERA</li>
                                <li style="font-size:10px">SELAIN ITU DIANGGAP TIDAK SAH.</li>
                            </ul>
                        </td>
                        <td class="p-0">
                            <div style="word-break: break-all;white-space: normal;">
                                <p style="font-size:10px; padding: 0 0 0 0;" class="mb-0">Catatan : </p>
                                <p style="font-size:10px" class="text-danger">{{ $data[0]->Catatan ? $data[0]->Catatan : '-'  }}.</p>
                            </div>
                        </td>
                        <td class="p-0">
                            <p style="font-size: 10px; padding:0">
                                Subtotal <br>
                                PPN 11% (inc) <br>
                                Ongkos Kirim <br>
                                Grand Total <br>
                                Uang Muka <br>
                                Sisa Dibayar
                            </p>
                        </td>
                        <td class="p-0">
                            <p style="font-size: 10px; padding:0">
                                : <br>
                                : <br>
                                : <br>
                                : <br>
                                : <br>
                                :
                            </p>
                        </td>
                        <td class="p-0">
                            <p style="font-size: 10px; padding:0">
                                Rp. {{ number_format($data[0]->SubTotal - $data[0]->DiskonTransaksi, 2, ',', '.') }} <br>
                                Rp. {{ number_format(($data[0]->SubTotal - $data[0]->DiskonTransaksi) / 111 * 11, 2, ',', '.') }} <br>
                                Rp. {{ number_format($data[0]->Biaya_Pengiriman, 2, ',', '.') }} <br>
                                Rp. {{ number_format($data[0]->GrandTotalSale, 2, ',', '.') }} <br>
                                Rp. {{ number_format($data[0]->Tunai, 2, ',', '.') }} <br>
                                Rp. {{ number_format($data[0]->GrandTotalSale - $data[0]->Tunai, 2, ',', '.') }}
                            </p>
                        </td>
                    </tr>
                </tbody>
            </table>
            <table class="table table-borderless mt-0 mb-0">
                <tbody>
                    <tr>
                        <td class="p-0">
                            <p style="font-size:14px" class="text-center">PENERIMA / PEMBELI</p>
                            <br>
                            <p class="text-center text-white">&nbsp;</p>
                            <div class="divider"></div>
                        </td>
                        <td class="p-0">
                            <p style="font-size:14px" class="text-center">BIGTOOL SUKSES SEJAHTERA</p>
                            <br>
                            <p class="text-center">{{ $data[0]->EmployeeName }}</p>
                            <div class="divider"></div>
                        </td>
                        <td class="p-0"></td>
                    </tr>
                </tbody>
            </table>


            <p class="text-end p-0 mb-0" style="font-size: 10px">{{ \Carbon\Carbon::now('Asia/Jakarta')->format('d-M-Y H:i:s') }}</p>
        </div>
        <div class="dashline"></div>
        @endfor
    </div>
</div>



<div class="container">
    <div class="row shadow mt-5 mb-3 rounded bg-white">
        <div class="col">
            <button type="button" class="btn" id="print_btn" style="float:left">
                <i class="fa fa-print"></i> Print
            </button>
        </div>
    </div>
</div>

<script>
    $('#print_btn').on('click', function() {
        $.ajax({
            type: "get",
            url: "/sale-print",
            data: {
                id : $('#id').val()
            },
            success: function (response) {
                printDiv('printArea');
            }
        });
    });
</script>
@endsection
