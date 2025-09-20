<?php
use App\Models\UserAkses;
use App\Models\Modules;

if (session('title') != 'Owner'){

    $akses = Modules::orderBy('Modul_ID', 'ASC')->get();

    foreach ($akses as $a){
        if(!\Session::has($a->Modul_Name) && Route::current()->getName() == $a->Modul_Name){
            echo "<script>";
            echo "window.location.href = '/';";
            echo "alert('Anda Tidak Memiliki Akses!');";
            echo "</script>";
        }
    }
}
?>

@if (\Session::has('info'))
<div class="alert mt-4 alert-success alert-dismissible" id="alert">
    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
    <strong>Sukses!</strong> {{ \Session::get('info') }}
</div>
@endif

@if (\Session::has('error'))
<div class="alert mt-4 alert-danger alert-dismissible" id="alert">
    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
    <strong>Gagal!</strong> {{ \Session::get('error') }}
</div>
@endif
