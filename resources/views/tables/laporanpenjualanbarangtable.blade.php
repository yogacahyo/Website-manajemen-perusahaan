<table class="table table-striped mt-3">
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Nota</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Diskon</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $d)
            <tr>
                <td>{{ $loop->index + 1  }}</td>
                <td>{{ $d->ETD           }}</td>
                <td>{{ $d->No_Nota_Sales }}</td>
                <td>{{ number_format($d->Sales_Qty, 0, '', '.')     }}</td>
                <td>{{ number_format($d->Sales_Price, 0, '', '.')   }}</td>
                <td>{{ number_format($d->Diskon, 0, '', '.')        }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<script>
    $('.table').DataTable({
        dom: 'Bfrtip',
        buttons: [
            'copy', 'excel', 'csv', 'pdf', 'print'
        ]
    });
</script>