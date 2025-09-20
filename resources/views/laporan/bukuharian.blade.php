@extends('layout.master')
@section('title', 'Buku Harian')
@section('content')

    <p class="text-center h1">
        <strong>
            JATIM HARDWARE
        </strong>
    </p>

    <div class="card border-0 shadow mb-4" id="selects">
        <div class="card-body">
            <p class="text-center h2">
                <strong>
                    BUKU BESAR HARIAN
                </strong>
            </p>
            <p class="text-center">10.30</p>
            <p>KELOMPOK</p>
            <p>GOLONGAN</p>
            <p>PERKIRAAN <b>1030 PIUTANG ANGGOTA</b></p>

            <div class="table-responsive">
                <table class="table table-striped shadow table" >
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th>Ref</th>
                            <th>Mutasi Debet</th>
                            <th>Mutasi Kredit</th>
                            <th>Saldo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <p><b>2013</b></p>
                                <br>
                                <p>Saldo Awal</p>
                                <p><b>01/02/2013</b></p>
                                <p>01/02/2013</p>
                                <p>01/02/2013</p>
                                <p>01/02/2013</p>
                            </td>
                            <td>
                                <br><br><br><br><br><br><br>
                                <p>Piutang Penjualan Oleh 0123 Karim</p>
                                <p>Piutang Penjualan Oleh 0123 Karim</p>
                                <p>Piutang Penjualan Oleh 0123 Karim</p>
                            </td>
                            <td>
                                <br><br><br><br><br><br><br>
                                <p>10-11-13 12:12:12</p>
                                <p>10-11-13 12:12:12</p>
                                <p>10-11-13 12:12:12</p>
                            </td>
                            <td>
                                <br><br><br><br><br><br><br>
                                <p>100.000</p>
                                <p>100.000</p>
                                <p>100.000</p>
                                <p>200.000</p>
                            </td>
                            <td>
                                <br><br><br><br><br><br><br><br><br><br><br><br><br>
                                <p>10</p>
                            </td>
                            <td>
                                <br><br><br>
                                <p>100.000</p>
                                <p>100.000</p>
                                <p>100.000</p>
                                <p>100.000</p>
                                <p>100.000</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
