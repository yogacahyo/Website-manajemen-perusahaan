@extends('layout.master')
@section('title', 'Buku Besar')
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
        <h3 class="text-center">Buku Besar</h3>
        <table>
            <tbody>
                <tr>
                    <td>
                        <p style="font-weight:bold">KELOMPOK&nbsp;&nbsp;<br>GOLONGAN&nbsp;&nbsp;<br>PERKIRAAN&nbsp;&nbsp;</p>
                    </td>
                    <td id="akunnya"></td>
                </tr>
            </tbody>
        </table>
        <div id="buku">
        </div>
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
            , url: "/pembukuan-besar/query"
            , data: {
                'no': val
            }
            , success: function(data) {
                var html = '';

                var node = '<p>';

                var akun = '<p>';
                    //'</p></p>'
                for (i in data.node) {
                    node += data.node[i].No_Perkiraan + ' - ' + data.node[i].nama_perkiraan + '</br>';
                }

                for (i in data.node) {
                    akun += data.node[i].No_Perkiraan + ' ' + data.node[i].nama_perkiraan + '</br>';
                }

                akun += '</p>';
                node += '</p>';

                var total = 0;
                for (i in data.data) {
                    var Total = total + parseInt(data.data[i].Saldo);
                    if (i == 0) {
                        html += '<table class="table">';

                        html += '<thead>';
                        html += '<tr>';
                        html += '<th>Tanggal</th>';
                        html += '<th>Mutasi Debet</th>';
                        html += '<th class="table-bordered">Mutasi Kredit</th>';
                        html += '<th class="table-bordered">Total</th>';
                        html += '<th class="table-bordered">Saldo</th>';
                        html += ' </tr>';
                        html += ' </thead>';
                    }

                    html += '<tbody>';
                    html += '<tr>';

                    html += '<td>';
                    html += '<p>' + data.data[i].Periode + '</p>';
                    html += ' </td>';

                    html += '<td>' + data.data[i].Mutasi_Debet.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '</td>';
                    html += '<td>' + data.data[i].Mutasi_Kredit.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '</td>';
                    html += '<td>' + data.data[i].Saldo.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '</td>';
                    html += '<td>' + Total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '</td>';
                    html += '</tr>';

                    total += parseInt(data.data[i].Saldo);

                    if (i == data.data.length) {
                        html += ' </tbody>';
                        html += ' </table>';
                    }
                }

                $('#akunnya').html(akun);
                $('#node'   ).html(node);
                $('#buku'   ).html(html);
            }
        });
    };

</script>
@endsection
