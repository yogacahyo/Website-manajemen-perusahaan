<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Carbon\Carbon;
use Throwable;

use Illuminate\Http\Request;

class CEmployee extends Controller
{

    public function index()
    {
        $pegawai = Employee::all();
        return view('master.pegawai', [
            'pegawai'   => $pegawai

        ]);
    }

    public function store(Request $r)
    {
        $date   = Carbon::now('Asia/Jakarta')->format('dmYHis');

        try {
            $pegawai = new Employee();

            $pegawai->User              = $r->user;
            $pegawai->EmployeePassword  = md5('12345');
            $pegawai->EmployeeName      = $r->namaPegawai;
            $pegawai->EmployeePhone     = $r->nomorPegawai;
            $pegawai->BirthDate         = $r->tanggalLahir;
            $pegawai->HireDate          = $r->tanggalMasuk;
            $pegawai->Address           = $r->alamat;
            $pegawai->Title             = $r->jabatan;
            $pegawai->Komisi            = $r->komisi;

            if ($r->gambar) {
                $pegawai->Picture = 'pegawai/' . $r->input('gambar') . $date . '.jpg';
                $r->file('gambar')->storeAs('public/pegawai', $r->input('gambar') . $date . '.jpg');
            }

            $pegawai->save();
        } catch (Throwable $e) {
            return back()->withInput()->with('error', 'Pegawai gagal ditambahkan, mohon periksa ulang data yang anda tambahkan. ' . $e);
        }
        return redirect('/master-pegawai')->with('info', 'Pegawai berhasil ditambahkan.');

    }

    public function update(Request $r)
    {
        //return $r->input();
        $date   = Carbon::now('Asia/Jakarta')->format('dmYHis');

        try {
            $pegawai = Employee::find($r->id);

            $pegawai->User          = $r->user;
            $pegawai->EmployeeName  = $r->namaPegawai;
            $pegawai->EmployeePhone = $r->nomorPegawai;
            $pegawai->BirthDate     = $r->tanggalLahir;
            $pegawai->HireDate      = $r->tanggalMasuk;
            $pegawai->Address       = $r->alamat;
            $pegawai->Title         = $r->jabatan;
            $pegawai->Komisi        = $r->komisi;

            if ($r->gambar) {
                $pegawai->Picture = 'pegawai/' . $r->input('gambar') . $date . '.jpg';
                $r->file('gambar')->storeAs('public/pegawai', $r->input('gambar') . $date . '.jpg');
            }

            $pegawai->save();
        } catch (Throwable $e) {
            return back()->with('error', 'Pegawai gagal diperbarui, mohon periksa ulang data yang anda ubah.')->withInput();
        }

        return redirect('/master-pegawai')->with('info', 'Pegawai berhasil diperbarui.');

    }

    public function destroy($id)
    {
        //
    }
}
