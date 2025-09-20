@extends('layout.master')
@section('title', 'Laporan Pembelian')
@section('content')

<div class="card border-0 shadow mb-4">
    <div class="card-body">
        <p><strong>Laporan Pembelian / Order</strong></p>
        <div class="divider"></div>
        <div class="row">
            <div class="col-md-3">
                <label>Supplier</label>
            </div>
            <div class="col-md-2">
                <label>Tanggal Awal:</label>
            </div>
            <div class="col-md-2">
                <label>Tanggal Akhir:</label>
            </div>
            <div class="col-md-2">
                <label class="text-white">Pencarian ...</label>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3">
                <select class="form-control select2" id="sales" onchange="$('.d').attr('disabled', false)">
                    <option selected disabled>Pilih Supplier</option>
                    <option value="Semua">Semua</option>
                    @foreach ($supplier as $s)
                        <option value="{{ $s->SupplierID }}">{{ $s->CompanyName }}</option>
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
                    <h5>Laporan Pembelian</h5>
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
                                <th>Aksi</th>
                                <th>Tanggal</th>
                                <th>No. Invoice</th>
                                <th>Supplier</th>
                                <th>Order Price</th>
                                <th>Diskon</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <td></td>
                                <td></td>
                                <th>Tanggal</th>
                                <th>No. Invoice</th>
                                <th>Supplier</th>
                                <th>Order Price</th>
                                <th>Diskon</th>
                                <th>Total</th>
                            </tr>
                        </tfoot>
                        <tbody id="lap"></tbody>
                    </table>
                </div>
                <div class="divider"></div>
                <div class="row" id="summary">
                    <div class="col-md-10">
                        <p style="text-align:right">Total :</p>
                    </div>
                    <div class="col-md-2">
                        <p id="total" style="text-align: right"></p>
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
            url: "/pembukuan-order/query",
            data: {
                'sales' : $('#sales'    ).val(),
                'start' : $('#startdate').val(),
                'end'   : $('#enddate'  ).val(),
            },
            success: function (data) {
                $('#table').DataTable().clear().destroy();

                $('#salesman').text('Salesman : ' + $('#sales :selected').text());

                $('#periode' ).text('Periode : '  + $('#start').val() + ' - ' + $('#end').val());

                var html = '';
                var total = 0;
                var gpt = 0;
                var tgt = 0;

                var c = 1;
                for (i in data){
                    var totalS = data[i].GrandTotalOrder /* + data[i].Ongkir */;

                    html += '<tr>';
                    html += '<td>'+ parseInt(c)+'</td>';
                    html += '<td><a target="_blank" href="/order-invoice?id='+data[i].Order_ID+'" class="btn btn-sm rounded shadow btn-detail"><i class="fa fa-newspaper-o"></i></a></td>';
                    html += '<td>'+data[i].OrderDate.toString().substring(0,10)+'</td>';
                    html += '<td>'+data[i].No_Nota+'</td>';
                    html += '<td>'+data[i].CompanyName+'</td>';
                    html += '<td class="text-right">'+data[i].SubTotal.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")+'</td>';
                    html += '<td class="text-right">'+data[i].DiskonOrder.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")+'</td>';
                    html += '<td class="text-right">'+data[i].GrandTotalOrder.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")+'</td>';
                    html += '</tr>';

                    total += parseInt(totalS);


                    c++;
                }
                $('#lap').html(html);
                $('#summary').attr('hidden', false);
                $('#total').text(total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."));
                $('.d').attr('disabled', true);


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
