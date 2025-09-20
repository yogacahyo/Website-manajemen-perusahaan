@extends('layout.master')
@section('title', 'Customer')
@section('content')

<div class="card border-0 shadow mb-4">
    <div class="card-body">
        <p>
            <strong>
                Manajemen Password
            </strong>
        </p>
        <div class="divider"></div>
        <!--Buat Desain-->
        <form action="/password-update" method="POST">
            @csrf
            <div class="row mb-5 mt-5">
                <div class="col-md-4"></div>
                <div class="col-md-4 border">
                    <h4 class="mt-3 text-center">Update Password</h4>
                    <label>Password Lama</label>
                    <input type="password" class="form-control" name="passLama">
                    <label>Password Baru</label>
                    <input type="password" class="form-control" name="passBaru">
                    <label>Konfirmasi Password Baru</label>
                    <input type="password" class="form-control" name="passKonf">
                    <button class="btn btn-sm btn-info mt-2 mb-3" style="float: right" type="submit"><i class="fa fa-save"> Simpan</i></button>
                </div>
                <div class="col-md-4"></div>
            </div>
        </form>
    </div>
</div>


@endsection
