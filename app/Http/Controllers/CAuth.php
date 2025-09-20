<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\UserAkses;
use Illuminate\Http\Request;

class CAuth extends Controller
{
    function index(){
        return view('auth.login');
    }

    function login(Request $r){
        //return $r->input();
        $user = Employee::where('User', $r->username)->first();

        if($user != null)
        {
            if($user->EmployeePassword == md5($r->password)){
                    session(['userid'   => $user->EmployeeID]);
                    session(['username' => $user->User]);
                    session(['name'     => $user->EmployeeName]);
                    session(['title'    => $user->Title]);
                    session(['foto'     => $user->Picture]);

                    $akses = UserAkses::select('Modul_Name', 'user_akses.*')
                    ->join('modules', 'modules.Modul_ID', '=', 'user_akses.Modul_ID')
                    ->where('Employee_ID', $user->EmployeeID)
                    ->get();

                    foreach ($akses as $a){
                        session([$a->Modul_Name => 1]);
                    }

                    return redirect('dashboard');

            } else {
                return back()->withInput()->with('error', 'Password salah.');
            }
        } else {
            return back()->withInput()->with('error', 'User tidak ditemukan.');
        }
    }


    function logout(){
        session()->flush();
        return redirect('/');
    }

    function update(Request $r){
        //return $r->input();
        $emp = Employee::find(\Session('userid'));

        if ($emp->EmployeePassword == md5($r->passLama)){
            if($r->passBaru == $r->passKonf){
                $emp-> EmployeePassword=md5($r->passBaru);
                $emp-> save();
            }
            else{
                return back()-> with('error','password baru dan konfirmasi password baru tidak cocok');
            }
        }
        else{
            return back()-> with('error','password lama salah');
        }

        return redirect('/logout');


    }

    function reset($id){
        $emp = Employee::find($id);
        $emp->EmployeePassword = md5('12345');
        $emp->save();

        return redirect('/master-pegawai')->with('info', 'Password '.$emp->User.' berhasil di reset.');
    }
}
