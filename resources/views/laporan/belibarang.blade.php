@extends('layout.master')
@section('title', 'Laporan Pembelian')
@section('content')

<div class="card border-0 shadow mb-4">
    <div class="card-body">
        <p><strong>Laporan Pembelian Barang</strong></p>
        <div class="divider"></div>
        <div class="row">
            <div class="col-md-3">
                <label>Produk</label>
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
                <select class="form-control select2" id="product" onchange="$('.d').attr('disabled', false)">
                    <option selected disabled>Pilih Produk</option>
                    @foreach ($Product as $p)
                        <option value="{{ $p->Product_id }}">{{ $p->Product_name }}</option>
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
                    <h5>Laporan Pembelian Barang</h5>
                </div>
                <div class="col-sm-4"></div>
            </div>
            <div class="divider"></div>
            <div class="row">
                <div class="table-responsive">
                    <table class="table table-striped shadow" id="table">
                        <thead>
                            <tr>
                                <th class="text-center">No.</th>
                                <th>Tanggal</th>
                                <th>No. Invoice</th>
                                <th>Supplier</th>
                                <th>Jumlah</th>
                                <th>Order Price</th>
                                <th>Diskon</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <td></td>
                                <th>Tanggal</th>
                                <th>No. Invoice</th>
                                <th>Supplier</th>
                                <th>Jumlah</th>
                                <th>Order Price</th>
                                <th>Diskon</th>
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
            url: "/lap-pembelian-produk-query",
            data: {
                'produk': $('#product'  ).val(),
                'start' : $('#startdate').val(),
                'end'   : $('#enddate'  ).val(),
            },
            success: function (data) {
                $('#table').DataTable().clear().destroy();

                var html = '';
                var total = 0;
                var gpt = 0;
                var tgt = 0;

                var c = 1;
                for (i in data){
                    var totalS = data[i].GrandTotalOrder /* + data[i].Ongkir */;

                    html += '<tr>';
                    html += '<td>'+ parseInt(c)+'</td>';
                    html += '<td>'+data[i].OrderDate.toString().substring(0,10)+'</td>';
                    html += '<td>'+data[i].No_Nota+'</td>';
                    html += '<td>'+data[i].CompanyName+'</td>';
                    html += '<td class="text-right">'+data[i].Order_Qty.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")+'</td>';
                    html += '<td class="text-right">'+data[i].Price_Order.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")+'</td>';
                    html += '<td class="text-right">'+data[i].Diskon.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")+'</td>';
                    html += '</tr>';

                    c++;
                }
                $('#lap').html(html);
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
