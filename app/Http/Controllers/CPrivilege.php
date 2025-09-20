<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Modules;
use App\Models\User;
use App\Models\UserAkses;
use Illuminate\Http\Request;

class CPrivilege extends Controller
{
    function index()
    {
        $emp = Employee::all();


        return view('userakses', [
            'emp' => $emp
        ]);
    }

    function store(Request $r)
    {
        $mod = Modules::orderBy('Modul_ID', 'ASC')->get();

        $user = UserAkses::where('Employee_ID', $r->emp)->delete();

        foreach ($mod as $m) {
            if ($r->input($m->Modul_Name)) {
                $akses = new UserAkses();
                $akses->Employee_ID = $r->emp;
                $akses->Modul_ID    = $m->Modul_ID;
                $akses->save();
            }
        }

        return redirect('/user')->with('info', 'Hak Akses User Berhasil Diperbarui.');
    }

    function akses(Request $r){
        $akses = UserAkses::select('Modul_Name')
        ->join('modules', 'modules.Modul_ID', '=', 'user_akses.Modul_ID')
        ->where('Employee_ID', $r->data)
        ->get();

        return $akses;
    }

    function sessions()
    {
        return session()->all();

    }
}
