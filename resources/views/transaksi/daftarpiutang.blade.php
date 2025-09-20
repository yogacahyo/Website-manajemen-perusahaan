@extends('layout.master')
@section('title', 'Daftar Piutang')
@section('content')

<div class="card">
    <div class="card-body">
        <h6>Daftar Piutang</h6>
        <div class="row">
            <div class="col-md-2">Salesman</div>
            <div class="col-md-2">Customer</div>
            <div class="col-md-2">Kota</div>
            <div class="col-md-2">Tanggal Awal</div>
            <div class="col-md-2">Tanggal Akhir</div>
            <div class="col-md-2"></div>
        </div>

        <form action="post" id="form_piutang">
            <div class="row">
                @csrf
                <div class="col-md-2">
                    <select class="form-select select2 rounded" id="salesman" name="salesman">
                        <option>Semua</option>
                        @foreach($salesman as $s)
                            <option value="{{ $s->EmployeeID }}">{{ $s->EmployeeName }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select class="form-select select2 rounded" id="customer" name="customer">
                        <option>Semua</option>
                        @foreach($customer as $c)
                            <option value="{{ $c->CustomerID }}">{{ $c->CustomerStore }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="input" class="form-control rounded" name="kota" id="kota">
                </div>
                <div class="col-md-2">
                    <input type="date" class="form-control rounded" name="tanggalawal" id="tanggalawal">
                </div>
                <div class="col-md-2">
                    <input type="date" class="form-control rounded" name="tanggalakhir" id="tanggalakhir">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-primary rounded btn-search"><i class="bi bi-search"></i> Cek Piutang</button>
                </div>
            </div>
        </form>

        <hr>

        <table class="table table-striped shadow mt-3" id="tabelpiutang">
            <thead>
                <th>No</th>
                <th>Tanggal</th>
                <th>No Invoice</th>
                <th>Salesman</th>
                <th>Customer</th>
                <th>Grand Total</th>
                <th>Terbayar</th>
                <th>Tagihan</th>
            </thead>
            <tfoot>
                <td></td>
                <th>Tanggal</th>
                <th>No Invoice</th>
                <th>Salesman</th>
                <th>Customer</th>
                <th>Grand Total</th>
                <th>Terbayar</th>
                <th>Tagihan</th>
            </tfoot>
            <tbody class="tbody">

            </tbody>
        </table>

        <h3 class="text-end mt-3">Grand Total Piutang : <span id="gtp"></span></h3>

    </div>
</div>

<script>
$('.btn-search').on('click', function () {
    $.ajax({
        type: "post",
        url: "/piutang-search",
        data: $('#form_piutang').serialize(),
        success: function (response) {
            html = '';

            c = 1;
            total = 0;

            for(i in response){
                total += parseFloat(response[i].Tagihan);
                html += `
                    <tr>
                        <th>` + c                                                                                + `</th>
                        <th>` + response[i].Sales_Date                                                           + `</th>
                        <th>` + response[i].No_Nota_Sales                                                        + `</th>
                        <th>` + response[i].SalesmanName                                                         + `</th>
                        <th>` + response[i].CustomerStore                                                        + `</th>
                        <th>` + numberFormat(response[i].GrandTotalSale)                                         + `</th>
                        <th>` + numberFormat((parseFloat(response[i].Terbayar) + parseFloat(response[i].Tunai))) + `</th>
                        <th>` + numberFormat(parseFloat(response[i].Tagihan))                                    + `</th>
                    </tr>
                `;
                c++;
            }

            $('#tabelpiutang').DataTable().destroy();
            $('.tbody').html(html);

            $('#tabelpiutang tfoot th').each(function() {
                var title = $(this).text();
                $(this).html('<input type="text" class="form-control shadow" placeholder="search" />');
            });

            $('#tabelpiutang').DataTable({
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

            $('#gtp').html(numberFormat(total));
        }
    });
});
</script>

@endsection
