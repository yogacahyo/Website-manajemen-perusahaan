@extends('layout.master')
@section('title', 'Buku Besar Pembantu')
@section('content')

<div class="card border-0 shadow mb-4">
    <div class="card-body">
        <p><strong>Buku Besar</strong></p>
        <div class="divider"></div>
        <div class="row">
            <div class="col-md-4">
                <label>Kode Perkiraan</label>
                <select name="kode" id="kode" class="form-control select2" onchange="dataGet()">
                    <option selected disabled>Pilih Kode Perkiraan</option>
                    @foreach ($kode as $k)
                    <option value="{{ $k->No_Perkiraan }}">{{ $k->No_Perkiraan . '-' . $k->Nama_Perkiraan }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-8" id="node"></div>
        </div>
    </div>
</div>

<div class="card border-0 shadow mb-4" id="Dataview" hidden>
    <div class="card-body" id="printArea">
        <h2 class="text-center">
            <strong>
                Jatim Hardware
            </strong>
        </h2>
        <p class="text-center">
            Surabaya, Ploso timur VIIA 153Z, Ploso, Kec. Tambaksari, Kota SBY, Jawa Timur 60133
        </p>
        <div class="divider"></div>
        <div class="divider"></div>
        <h3 class="text-center">Buku Besar Pembantu</h3>
        <table>
            <tbody>
                <tr>
                    <td>
                        <p style="font-weight:bold">KELOMPOK&nbsp;&nbsp;<br>GOLONGAN&nbsp;&nbsp;<br>NO BUKU BESAR&nbsp;&nbsp;<br>NAMA BUKU BESAR&nbsp;&nbsp;</p>
                    </td>
                    <td id="akunnya"></td>
                </tr>
            </tbody>
        </table>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Periode</th>
                    <th>Kode</th>
                    <th>Nama Perkiraan</th>
                    <th>Debet</th>
                    <th>Kredit</th>
                    <th>Saldo</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody id="buku">
            </tbody>
        </table>
    </div>
    <div class="row">
        <div class="col">
            <button type="button" class="btn" onclick="printDiv('printArea')" style="float:left">
                <i class="fa fa-print"></i> Print
            </button>
        </div>
        <div class="col"></div>
    </div>
</div>

<script>
    function dataGet() {
        $('#Dataview').attr('hidden', false);
        val = $('#kode').val();

        $.ajax({
            type: "get"
            , url: "/pembukuan-bukubantu/query"
            , data: {
                'no': val
            }
            , success: function(data) {
                var node = '<p>';
                var akun = '<p>';
                    //'</p></p>'

                for (i in data.node) {
                    node += data.node[i].No_Perkiraan + ' - ' + data.node[i].nama_perkiraan + '</br>';
                }

                for (i in data.node) {
                    if (i == 2){
                        akun += data.node[i].No_Perkiraan + '<br>' + data.node[i].nama_perkiraan + '</br>';
                    } else {
                        akun += data.node[i].No_Perkiraan + ' ' + data.node[i].nama_perkiraan + '</br>';
                    }
                }

                node += '</p>';
                akun += '</p>';


                var html = '';

                var total = 0;

                for (i in data.data) {
                    total += parseInt(data.data[i].Saldo);
                    html += '<tr>';
                    html += '<td>'     + data.data[i].Periode + '</td>';
                    html += '<td>'     + data.data[i].No_Perkiraan + '</td>';
                    html += '<td>'     + data.data[i].Nama_Perkiraan + '</td>';
                    html += '<td>Rp. ' + parseInt(data.data[i].Mutasi_Debet ).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '</td>';
                    html += '<td>Rp. ' + parseInt(data.data[i].Mutasi_Kredit).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '</td>';
                    html += '<td>Rp. ' + parseInt(data.data[i].Saldo        ).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '</td>';
                    html += '<td>Rp. ' + parseInt(total                     ).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '</td>';
                    html += '</tr>';
                }

                $('#node'   ).html(node);
                $('#akunnya').html(akun);
                $('#buku'   ).html(html);
            }
        });
    };

</script>

@endsection
