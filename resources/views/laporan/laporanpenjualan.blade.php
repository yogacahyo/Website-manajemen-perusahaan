@extends('layout.master')
@section('title', 'Laporan Penjualan')
@section('content')

<div class="card border-0 shadow mb-4">
    <div class="card-body">
        <p><strong>Laporan Penjualan</strong></p>
        <div class="divider"></div>
        <div class="row">
            <div class="col-md-2">
                <label>Sales</label>
            </div>
            <div class="col-md-2">
                <label>Customer</label>
            </div>
            <div class="col-md-2">
                <label>Tanggal Awal:</label>
            </div>
            <div class="col-md-2">
                <label>Tanggal Akhir:</label>
            </div>
            <div class="col-md-2">
                <label>Kota:</label>
            </div>
            <div class="col-md-2">
                <label class="text-white">Pencarian ...</label>
            </div>
        </div>
        <div class="row">
            <div class="col-md-2">
                <select class="form-control select2" id="sales" onchange="$('.d').attr('disabled', false)">
                    <option selected disabled>Pilih Sales</option>
                    <option value="Semua">Semua</option>
                    @foreach ($salesman as $s)
                        <option value="{{ $s->EmployeeID }}">{{ $s->EmployeeName }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-control select2 d" id="customer">
                    <option selected disabled>Pilih Customer</option>
                    <option value="Semua">Semua</option>
                    @foreach ($customer as $c)
                        <option value="{{ $c->CustomerID }}">{{ $c->CustomerStore }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" class="form-control d" id="startdate" disabled>
            </div>
            <div class="col-md-2">
                <input type="date" class="form-control d" id="enddate" disabled>
            </div>
            <div class="col-md-2">
                <input type="text" class="form-control d" id="city" disabled>
            </div>
            <div class="col-md-2">
                <button class="btn btn-info shadow d" onclick="laporan()" disabled><i class="fa fa-search"></i> Cari</button>
            </div>
        </div>

    </div>
</div>

<div class="mt-3">
    <div class="card border-0 shadow mb-4" id="views">
        <div class="card-body mt-3" id="printArea">
            <div class="row">
                <div class="col-sm-4">
                </div>
                <div class="col-sm-4 text-center">
                    <h3>CV. Bigtool Sukses Sejahtera</h3>
                    <h5>Laporan Penjualan</h5>
                </div>
                <div class="col-sm-4"></div>
            </div>
            <div class="divider"></div>
            <div class="row">
                <div class="col">
                    <p id="salesman"></p>
                </div>
                <div class="col">
                    <p style="text-align:right" id="periode"></p>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped shadow" id="table">
                        <thead>
                            <tr>
                                <th class="text-center">No.</th>
                                <th>Tanggal</th>
                                <th>No. Invoice</th>
                                <th>Customer</th>
                                <th>Produk</th>
                                <th>Harga Pokok</th>
                                <th>Harga Jual</th>
                                <th>Diskon</th>
                                <th>Jumlah</th>
                                <th>Jumlah Retur</th>
                                <th>Nominal Return</th>
                                <th>Sub Total</th>
                                <th>Profit</th>
                                <th>Komisi</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <td></td>
                                <th>Tanggal</th>
                                <th>No. Invoice</th>
                                <th>Customer</th>
                                <th>Produk</th>
                                <th>Harga Pokok</th>
                                <th>Harga Jual</th>
                                <th>Diskon</th>
                                <th>Jumlah</th>
                                <th>Jumlah Retur</th>
                                <th>Nominal Return</th>
                                <th>Sub Total</th>
                                <th>Profit</th>
                                <th>Komisi</th>
                            </tr>
                        </tfoot>
                        <tbody id="lap"></tbody>
                    </table>
                </div>
                <div class="divider"></div>
                <div class="row" id="summary">
                    <div class="col-md-10">
                        <p style="text-align:right">Total Penjualan :</p>
                        <p style="text-align:right;" class="mt-0">Total Return :</p>
                        <p style="text-align:right;" class="mt-0">Grand Total :</p>
                        <p style="text-align:right;" class="mt-0">Komisi  <span id="pct"></span>% :</p>
                    </div>
                    <div class="col-md-2">
                        <p id="totalsale"   style="text-align: right"></p>
                        <p id="totalreturn" style="text-align: right"></p>
                        <p id="totalall"    style="text-align: right"></p>
                        <p id="totalkom"    style="text-align: right"></p>

                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col">
                <button type="button" class="btn" style="float:left" onclick='printDiv("printArea")'>
                    <i class="fa fa-print"></i> Print
                </button>
            </div>
            <div class="col"></div>
        </div>
    </div>
</div>

<script>
    function laporan() {
        $.ajax({
            type: "GET",
            url: "/pembukuan-sales/query",
            data: {
                'sales'    : $('#sales'    ).val(),
                'customer' : $('#customer').val(),
                'start'    : $('#startdate').val(),
                'end'      : $('#enddate'  ).val(),
                'city'     : $('#city'     ).val(),
            },
            success: function (data) {
            console.table(data);
                $('#table').DataTable().clear().destroy();

                $('#salesman').text('Salesman : ' + $('#sales :selected').text());

                $('#periode' ).text('Periode : '  + $('#startdate').val() + ' - ' + $('#enddate').val());

                table  = ``;
                total  = 0;
                totalr = 0;
                pct    = parseFloat(data[0].Komisi);

                for (i in data){
                    profit = parseFloat(data[i].totalsale) - parseFloat(data[i].totalreturn);
                    komisi = parseFloat(data[i].totalsale) * parseFloat(data[i].Komisi / 100);
                    total  = parseFloat(total ) + parseFloat(data[i].totalsale);
                    totalr = parseFloat(totalr) + parseFloat(data[i].totalreturn);
                    totalp = parseFloat(total ) - parseFloat(totalr);

                    table += `
                                <tr>
                                    <th class="text-center">${parseInt(i) + parseInt(1)}</th>
                                    <th>${ data[i].salesdate                }</th>
                                    <th>${ data[i].salesinvoice             }</th>
                                    <th>${ data[i].CustomerStore            }</th>
                                    <th>${ data[i].Product_Name             }</th>
                                    <th>${ numberFormat(data[i].orderprice) }</th>
                                    <th>${ numberFormat(data[i].salesprice) }</th>
                                    <th>${ data[i].diskon                   }</th>
                                    <th>${ data[i].salesquantity            }</th>
                                    <th>${ data[i].returnquantity           }</th>
                                    <th>${ numberFormat(data[i].totalreturn)}</th>
                                    <th>${ numberFormat(data[i].totalsale)  }</th>
                                    <th>${ numberFormat(profit)             }</th>
                                    <th>${ numberFormat(komisi)             }</th>
                                </tr>
                    `;
                }

                $('#lap'        ).html(table);
                $('#pct'        ).html(pct);
                $('#totalsale'  ).text(numberFormat(total));
                $('#totalreturn').text(numberFormat(totalr));
                $('#totalall'   ).text(numberFormat(total - totalr));
                $('#totalkom'   ).text(numberFormat((total - totalr) * pct / 100));

                /* var html = '';
                var total = 0;
                var gpt = 0;
                var tgt = 0;

                var c = 1;
                for (i in data){
                    var totalS = data[i].GrandTotalSale - data[i].Biaya_Pengiriman;
                    var gp     = data[i].TGP;
                    var tg     = data[i].Komisi_TGP;

                    html += '<tr>';
                    html += '<td>'+ parseInt(c)+'</td>';
                    html += '<td>'+data[i].Sales_Date.toString().substring(0,10)+'</td>';
                    html += '<td>'+data[i].No_Nota_Sales+'</td>';
                    html += '<td>'+data[i].CustomerStore+'</td>';
                    html += '<td class="text-right">'+data[i].SubDasarTotal.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")+'</td>';
                    html += '<td class="text-right">'+data[i].SubTotal.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")+'</td>';
                    html += '<td class="text-right">'+data[i].DiskonTransaksi.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")+'</td>';
                    html += '<td class="text-right">'+totalS.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")+'</td>';
                    html += '<td class="text-right">'+data[i].TGP.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")+'</td>';
                    html += '</tr>';

                    total += parseInt(totalS);
                    gpt   += parseInt(gp);
                    tgt   += parseInt(tg);

                    persentase = tgt / gpt * 100;

                    c++;
                }
                $('#lap').html(html);
                $('#summary').attr('hidden', false);
                $('#total').text(total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."));
                $('#pct').text(persentase + '%');
                $('#gpt').text(gpt.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."));
                $('.d').attr('disabled', true);

                if ($('#sales').val() != 'Semua'){
                    $('#tgt').text(tgt.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."));
                } */

                // DataTable
                var table = $('#table').DataTable({
                    dom: 'Bfrtip'
                    , buttons: [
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
                });

                $('#table tfoot th').each(function() {
                    var title = $(this).text();
                    $(this).html('<input type="text" class="form-control shadow" placeholder="search" />');
                });
            }
        });
    }
</script>

@endsection
