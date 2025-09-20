@extends('layout.master')
@section('title', 'Neraca')
@section('content')

<div class="card border-0 shadow mb-4">
    <div class="card-body">
        <p><strong>Neraca</strong></p>
        <div class="divider"></div>
        <div class="row">
            <div class="col-md-2">
                <label>Periode Jurnal:</label>
                <input type="date" class="form-control" id="tanggal" onchange="dataGet()">
            </div>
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
        <h4 class="text-center">Neraca</h4>
        <p class="text-center">Periode <span id="periode"></span></p>

        <div class="divider"></div>
        <div class="row">
            <div class="col-md-12">
                <table class="table" style="border:1px solid black">
                    <tbody>
                        <tr>
                            <td style="border:1px solid black">
                                <h5>AKTIVA</h5>
                                <div id="A"></div>
                            </td>
                            <td style="border:1px solid black">
                                <h6>&nbsp;</h6>
                                <div id="B" style="text-align: right"></div>
                            </td>
                            <td style="border:1px solid black">
                                <h5>PASIVA</h5>
                                <div id="C"></div>
                            </td>
                            <td style="border:1px solid black">
                                <h6>&nbsp;</h6>
                                <div id="D" style="text-align: right"></div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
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
        val = $('#tanggal').val();
        $('#Dataview').attr('hidden', false);
        $('#periode').text(val);

        $.ajax({
            type: "get",
            url : "/pembukuan-neraca/query",
            data: {
                'val': val
            }
            , success: function(data) {
                var a = '';
                var b = '';
                var c = '';
                var d = '';
                var totalA = 0;
                var totalP = 0;

                for (i in data.aktiva){
                    a += '<p style="margin-bottom:3px">'+data.aktiva[i].No_Perkiraan + ' ' + data.aktiva[i].Nama_Perkiraan +'</p>';
                    b += '<p style="margin-bottom:3px">'+data.aktiva[i].Nominal.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")+'</p>';
                    totalA += parseInt(data.aktiva[i].Nominal);
                }
                for (i in data.pasiva){
                    if(data.pasiva[i].Nominal > 0){
                        c += '<p style="margin-bottom:3px">'+data.pasiva[i].No_Perkiraan + ' ' + data.pasiva[i].Nama_Perkiraan +'</p>';
                        d += '<p style="margin-bottom:3px">'+data.pasiva[i].Nominal.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")+'</p>';
                        totalP += parseInt(data.pasiva[i].Nominal);
                    }
                }
                for (i in data.labaru){
                    c += '<p style="margin-bottom:3px">'+data.labaru[i].No_Perkiraan + ' ' + data.labaru[i].Nama_Perkiraan +'</p>';
                    d += '<p style="margin-bottom:3px">'+data.labaru[i].Nominal.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")+'</p>';
                    totalP += parseInt(data.labaru[i].Nominal);
                }

                a += '<div class="divider"></div><p><strong>Total</strong></p>';
                b += '<div class="divider"></div><p><strong>'+totalA.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")+'</strong></p>';
                c += '<div class="divider"></div><p><strong>Total</strong></p>';
                d += '<div class="divider"></div><p><strong>'+totalP.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")+'</strong></p>';

                $('#A').html(a);
                $('#B').html(b);
                $('#C').html(c);
                $('#D').html(d);
            }
        });
    };

</script>

@endsection
