@extends('layout.master')
@section('title', 'Laba Rugi')
@section('content')

    <div class="card border-0 shadow mb-4">
        <div class="card-body">
            <p><strong>Laba Rugi</strong></p>
            <div class="divider"></div>
            <div class="row">
                <div class="col-md-4">
                    <label>Periode Jurnal:</label>
                    <input type="month" class="form-control" id="tanggal" onchange="dataGet()">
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
            <h4 class="text-center">Laporan Laba / Rugi Usaha</h4>
            <p class="text-center">Periode <span id="periode"></span></p>
            <div class="row">
            <div class="col-md-8">
                <div class="row mb-4">
                    <div class="col-md-8">
                        <strong>
                            TOTAL LABA / RUGI PERIODE LALU
                        </strong>
                    </div>
                    <div class="col-md-4 text-right">
                        <span id="oldLR" class="text-right"></span>
                    </div>
                </div>
                <div id="buku">
                </div>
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

            $.ajax({
                type: "get",
                url: "/pembukuan-labarugi/query",
                data: {
                    'periode': val
                },
                success: function(data) {
                    $('#periode').text(data.periode);

                    var html = '';
                    var y = val.substring(0, 4);
                    var m = val.substring(5, 7);

                    var totalS = 0;
                    var totalA = 0;
                    var total  = 0;
                    //console.clear();
                    console.log('m = ' + m);
                    console.log('y = ' + y);

                    for (i in data.lr){
                        console.log(data.lr[i]);

                        var x = parseInt(m.substring(3,5));
                        if(parseInt(data.lr[i].Tahun) < y){
                            total += parseInt(data.lr[i].Nominal)
                            totalA += parseInt(data.lr[i].Nominal)
                        }else if(parseInt(data.lr[i].Bulan) < m){
                            total += parseInt(data.lr[i].Nominal)
                            totalA += parseInt(data.lr[i].Nominal)
                        }else if(parseInt(data.lr[i].Bulan) > m && parseInt(data.lr[i].Tahun) >= y){
                            //
                        }
                        else {
                            totalS += parseInt(data.lr[i].Nominal);
                            totalA += parseInt(data.lr[i].Nominal)
                            html += '<div class="row">';
                            html += '<div class="col-md-6">';
                            html += data.lr[i].Nama_Perkiraan;
                            html += '</div>';
                            html += '<div class="col-md-4 text-right"> Rp. ';
                            html += data.lr[i].Nominal.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                            html += '</div>';
                            html += '</div>';
                        }
                    }

                    html += '<div class="divider"></div>';
                    html += '<div class="row">';
                    html += '<div class="col-md-8">';
                    html += 'TOTAL PERIODE ' + data.periode;
                    html += '</div>';
                    html += '<div class="col-md-4 text-right"> Rp. ';
                    html += totalS.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                    html += '</div>';
                    html += '</div>';

                    html += '<div class="divider"></div>';
                    html += '<div class="row">';
                    html += '<div class="col-md-8">';
                    html += 'TOTAL LABA RUGI';
                    html += '</div>';
                    html += '<div class="col-md-4 text-right"> Rp. ';
                    html += totalA.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                    html += '</div>';
                    html += '</div>';

                    $('#oldLR').text('Rp. ' + total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."));
                    $('#buku' ).html(html);
                }
            });
        };
    </script>
@endsection
