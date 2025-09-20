@extends('layout.master')
@section('title', 'Penyesuaian Stock')
@section('content')

@if(\Session::has('info'))
    <script>
        alert("{{ \Session::get('info') }}");
    </script>
@endif

<div class="card">
    <div class="card-body border-0 shadow">
        <p><strong>Stock Opname Satuan</strong></p>

        <div class="divider"></div>

        <form action="/opname-satuan-store" method="post">
            @csrf
            <div class="row">
                <div class="col-md-3"></div>
                <div class="col">
                    <label>Produk</label>
                    <select name="product" id="product" class="form-select select2 mb-4" style="width:100%" onchange="changeproduct()">
                        <option selected disabled>-</option>
                        @foreach($product as $p)
                            <option value="{{ $p->Product_id }}" data-stock="{{ $p->Stock }}" data-hpp="{{ $p->Order_Price }}">{{ $p->Product_name }}</option>
                        @endforeach
                    </select>
                    <div class="row">
                        <div class="col-4">
                            <label>Stock System</label>
                            <input type="number" name="system" id="system" class="form-control" value="0" readonly>
                        </div>
                        <div class="col-4">
                            <label>Stock Real</label>
                            <input type="number" name="real" id="real" class="form-control" value="0">
                        </div>
                        <div class="col-4">
                            <label>Selisih Stock</label>
                            <input type="number" name="selisih" id="selisih" class="form-control" value="0" readonly>
                        </div>
                        <div class="col-6">
                            <label>HPP</label>
                            <input type="number" name="hpp" id="hpp" class="form-control" readonly>
                        </div>
                        <div class="col-6">
                            <label>Keterangan</label>
                            <textarea class="form-control" name="keterangan" id="keterangan"></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-save"></i> Simpan</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-3"></div>
            </div>
        </form>

    </div>
</div>

<script>
    $(document).ready(function () {
        console.log('Ready');
    });

    function changeproduct(){
        console.log('test');
        $('#hpp'   ).val($("#product").select2().find(":selected").data("hpp"));
        $('#system').val($("#product").select2().find(":selected").data("stock"));
        console.log($("#product").select2().find(":selected").data("hpp"));
    }

    $('.form-control').on('keyup', function(){
        $('#selisih').val(parseInt($('#real').val()) - parseInt($('#system').val()));
    });
</script>

@endsection
