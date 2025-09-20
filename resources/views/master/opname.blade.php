@extends('layout.master')
@section('title', 'Penyesuaian Stock')
@section('content')

    <div class="card border-0 shadow mb-4" id="views">
        <div class="card-body">
            <p>
                <strong>
                    Penyesuaian Stock Barang
                </strong>
            </p>
            <div class="divider"></div>
            <button class="btn btn-sm btn-primary" onclick="insert()">
                <i class="fa fa-plus"></i> Penyesuaian
            </button>
            <br>
            <br>
            <table class="table dt-responsive table-striped" id="datatable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Petugas</th>
                        <th>Status</th>
                        <th>Tanggal Approval</th>
                        <th>Detail</th>
                        <th>Opsi</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <td></td>
                        <th class="th">Tanggal</th>
                        <th class="th">Petugas</th>
                        <th class="th">Status</th>
                        <th class="th">Tanggal Approval</th>
                        <td></td>
                        <td></td>
                    </tr>
                </tfoot>
                <tbody>
                    @foreach ($data as $d)
                    <p hidden id="sts{{ $d->Opname_ID }}">{{ $d->Approval_Status }}</p>
                        <tr>
                            <td>{{ $loop->index + 1 }}</td>
                            <td>{{ $d->Opname_Date }}</td>
                            <td>{{ $d->Name }}</td>
                            <td>{{ $d->Approval_Status == 1 ? 'Approved' : 'Pending' }}</td>
                            <td>{{ $d->Approval_Date ? $d->Approval_Date : '-' }}</td>
                            <td>
                                <button class="btn btn-sm shadow" onclick="det({{json_encode($d->Opname_Date)}}, {{ $d->Opname_ID }})">
                                    <i class="fa fa-list text-warning"></i>
                                </button>
                            </td>
                            <td>
                                <button class="btn btn-sm shadow"
                                {{ $d->Approval_Status == 1 ? 'disabled' : '' }}>
                                <i class="fa fa-edit text-info"></i></button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <form action="/opname-store" method="POST">
        @csrf
        <div class="card border-0 shadow mb-4" id="inserts" hidden>
            <div class="card-body">
                <p>
                    <strong>
                        Penyesuaian Stock Barang
                    </strong>
                </p>
                <div class="divider"></div>
                <div class="row">
                    <div class="col-md-3">
                        <label>Tanggal</label>
                        <input type="datetime-local" class="form-control" name="tanggal"
                            value="{{ \Carbon\Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s') }}" readonly>
                    </div>
                </div>

                <div class="divider"></div>

                <div class="table-responsive mt-3">
                    <table class="table table-striped" id="datatable2">
                        <thead>
                            <tr>
                                <th>Save</th>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Jumlah System</th>
                                <th>Jumlah Real</th>
                                <th>Selisih</th>
                                <th>HPP</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($prod as $p)
                                <tr>
                                    <td>
                                        <button class="btn btn-sm shadow btn-info sticky-top" style="float:right; margin-right:6px">
                                            <i class="fa fa-save"></i> Save
                                        </button>
                                    </td>
                                    <td>
                                        <input class="form-control" type="hidden" name="product[]" value="{{ $p->Product_id }}">
                                        {{ $p->Product_Code }}
                                    </td>
                                    <td>
                                        {{ $p->Product_name }}
                                    </td>
                                    <td>
                                        <input type="number" class="form-control" name="qtyS[]" id="qtyS{{ $p->Product_id }}"
                                            value="{{ $p->Stock }}" readonly>
                                    </td>
                                    <td>
                                        <input type="number" class="form-control" name="qtyR[]" id="qtyR{{ $p->Product_id }}"
                                            value="0" onchange="selisih({{ $p->Product_id }})">
                                    </td>
                                    <td>
                                        <input type="number" class="form-control" name="qtyD[]" id="qtyD{{ $p->Product_id }}"
                                            value="{{ $p->Stock * -1 }}" readonly>
                                    </td>
                                    <td>
                                        <input type="text" name="order[]" class="form-control"
                                            value="{{ number_format($p->Order_Price, 0, '', '.') }}" readonly>
                                    </td>
                                    <td>
                                        <textarea class="form-control" name="keterangan[]" id="ket{{ $p->Product_id }}" rows="1" readonly>-</textarea>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Jumlah System</th>
                                <th>Jumlah Real</th>
                                <th>Selisih</th>
                                <th>HPP</th>
                                <th>Keterangan</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="divider"></div>
                <button type="button" class="btn btn-sm shadow btn-danger" onclick="batal()" style="float:right; margin-right:6px">
                    <i class="fa fa-remove"></i> Cancel
                </button>
            </div>
        </div>
    </form>

    <form action="/opname-approve" method="POST">
        @csrf
        <div class="card border-0 shadow mb-4" id="details" hidden>
            <div class="card-body">
                <p>
                    <strong>
                        Detail Penyesuaian Stock Barang
                    </strong>
                </p>
                <div class="divider"></div>
                <div class="row">
                    <div class="col-md-3">
                        <label>Tanggal</label>
                        <input type="datetime-local" class="form-control" id="time" readonly>
                    </div>
                </div>

                <div class="divider"></div>
                <div class="divider"></div>

                <div class="table-responsive">
                    <table class="table table-striped" id="datatable3">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>System</th>
                                <th>Real</th>
                                <th>Selisih</th>
                                <th>HPP</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody id="tBody">
    
                        </tbody>
                    </table>
                </div>

                <div class="divider"></div>
                <button type="button" class="btn btn-sm shadow btn-danger" onclick="batal()" style="float:right; margin-right:6px">
                    <i class="fa fa-remove"></i> Cancel
                </button>
                @if(session('title') == 'Owner')
                    <button class="btn btn-sm shadow btn-info" style="float:right; margin-right:6px" id="stj">
                        <i class="fa fa-check"></i> Approve
                </button>
                @endif
            </div>
        </div>
    </form>

    <script>
        function insert() {
            $('#inserts').attr('hidden', false);
            $('#details').attr('hidden', true );
            $('#views'  ).attr('hidden', true );
        }

        function selisih(i) {
            var SS = $('#qtyS' + i).val();
            var SR = $('#qtyR' + i).val();
            var SD = SR - SS;

            $('#qtyD' + i).val(SD);

            if (SD != 0) {
                $('#ket' + i).attr('readonly', false);
                $('#ket' + i).text('');
            } else {
                $('#ket' + i).text('-');
                $('#ket' + i).attr('readonly', true);
            }
        }

        function batal(){
            $('#inserts').attr('hidden', true );
            $('#details').attr('hidden', true );
            $('#views'  ).attr('hidden', false);
        }

        function det(i, x){
            $('#inserts').attr('hidden', true );
            $('#details').attr('hidden', false);
            $('#views'  ).attr('hidden', true );

            $('#time').val(i);

            if($('#sts' + x).text() == 1){
                $('#stj').attr('hidden', true);
            } else {
                $('#stj').attr('hidden', false);
            }

            $.ajax({
                type: "GET",
                url: "/opname-list",
                data: {'tgl' : i},
                success: function (data) {
                    console.log(data);
                    var html = '';

                    for (i in data){
                        var diff = data[i].Stock_Real - data[i].Stock_System;
                        html += '<input type="hidden" name="id[]" value="'+ data[i].Opname_ID +'">';
                        html += '<tr>';
                        html += '<td>'+ data[i].Product_Code +'</td>';
                        html += '<td>'+ data[i].Product_Name +'</td>';
                        html += '<td>'+ data[i].Stock_System +'</td>';
                        html += '<td>'+ data[i].Stock_Real +'</td>';
                        html += '<td>'+ diff +'</td>';
                        html += '<td>'+ data[i].Order_Price +'</td>';
                        html += '<td>'+ data[i].Keterangan +'</td>';
                        html += '</td>';
                    }

                    $('#tBody').html(html);
                }
            });
        }
    </script>


@endsection
