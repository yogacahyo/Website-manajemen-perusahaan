@extends('layout.master')
@section('title', 'In Out Barang')
@section('content')

<div class="card border-0 shadow mb-4" id="selects">
    <div class="card-body">

        <p class="text-center h2">
            <strong>
                Alur Keluar Masuk Barang
            </strong>
        </p>

        <div class="row">
            <div class="col-md-12">
                <label>Produk</label>
                <select type="text" class="form-control select2" name="produk" id="produk">
                    <option selected disabled>Pilih Produk</option>
                    @foreach ($product as $p)
                    <option value="{{ $p->Product_ID }}">{{ $p->Product_Name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-3">
                <label>Tanggal Awal</label>
            </div>
            <div class="col-md-3">
                <label>Tanggal Akhir</label>
            </div>
            <div class="col-md-3">
                <label>Customer</label>
            </div>
        </div>

        <div class="row">
            <div class="col-md-3">
                <input type="date" id="awal" class="form-control">
            </div>
            <div class="col-md-3">
                <input type="date" id="akhir" class="form-control">
            </div>
            <div class="col-md-3">
                <select name="customer" class="form-control select2" id='customer'>
                    <option selected disabled value="0">Pilih Customer</option>
                    @foreach ($cust as $c)
                        <option value="{{ $c->CustomerID }}">{{ $c->CustomerID . ' | ' . $c->CustomerStore . ' | ' . $c->CustomerName . ' | ' . $c->Address}}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="button" class="btn btn-detail btn-info btn-sm"><i class="fa fa-search"></i> Tampilkan</button>
            </div>
        </div>

        <div class="divider mt-3"></div>

        <div class="row mt-3">
            <div class="col-md-12">
                <h5 class="text-center">Tabel History Barang</h5>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Invoice</th>
                                <th>Transaksi</th>
                                <th>Customer/Supplier</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Jumlah Akhir</th>
                            </tr>
                        </thead>
                        <tbody id="tablehist"></tbody>
                    </table>
                </div>
            </div>
            {{-- <div class="col-md-6">
                <h5 class="text-center">Timeline History Barang</h5>
                <div class="container mb-5">
                    <div class="row">
                        <div class="col-md-6 offset-md-3">
                            <ul class="timeline">
                                <li>
                                    <a target="_blank" href="https://www.totoprayogo.com/#">New Web Design</a>
                                    <a href="#" class="float-right">21 March, 2014</a>
                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque scelerisque diam non nisi semper, et elementum lorem ornare. Maecenas placerat facilisis mollis. Duis sagittis ligula in sodales vehicula....</p>
                                </li>
                                <li>
                                    <a href="#">21 000 Job Seekers</a>
                                    <a href="#" class="float-right">4 March, 2014</a>
                                    <p>Curabitur purus sem, malesuada eu luctus eget, suscipit sed turpis. Nam pellentesque felis vitae justo accumsan, sed semper nisi sollicitudin...</p>
                                </li>
                                <li>
                                    <a href="#">Awesome Employers</a>
                                    <a href="#" class="float-right">1 April, 2014</a>
                                    <p>Fusce ullamcorper ligula sit amet quam accumsan aliquet. Sed nulla odio, tincidunt vitae nunc vitae, mollis pharetra velit. Sed nec tempor nibh...</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div> --}}
        </div>
    </div>
</div>

<script>
    $('.btn-detail').on('click', function () {
        produk   = $('#produk'  ).val();
        awal     = $('#awal'    ).val();
        akhir    = $('#akhir'   ).val();
        customer = $('#customer').val();

        $("body").addClass("loading");

        $.ajax({
            type: "get",
            url: "/inoutbarang-detail",
            data: {
                produk   : produk,
                awal     : awal,
                akhir    : akhir,
                customer : customer
            },
            success: function (response) {
                //console.log(response);
                html = ``;
                c = 1;
                for (i in response){
                    //console.log(i);
                    price = numberFormat(response[i].SalesPrice);

                    if (response[i].Keterangan != 'First Stock' && response[i].Keterangan != 'Sales'){
                        price = numberFormat(response[i].OrderPrice);
                    }

                    html += `
                    <tr>
                        <td>`+ c +`</td>
                        <td>`+ response[i].xDate.toString().substring(0,10) +`</td>
                        <td>`+ response[i].idx +`</td>
                        <td>`+ response[i].Keterangan +`</td>
                        <td>`+ response[i].NAME +`</td>
                        <td>`+ price +`</td>
                        <td>`+ response[i].xCode + '' +response[i].Qty +`</td>
                        <td>`+ response[i].Stock +`</td>
                    </tr>
                        `;
                        c++;
                    }

                //console.log(html);

                $('#tablehist').html(html);

                $("body").removeClass("loading");
            }
        });
    });
</script>

@endsection
