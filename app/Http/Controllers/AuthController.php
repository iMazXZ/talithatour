<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    function login()  {
        return view('login');
    }

    function loginSubmit(Request $request) {
        $kredensial= $request->only('email','password');

        if (Auth::attempt($kredensial)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        } 
        return redirect()->back()->with('gagal','email atau password salah');
    }

    function registrasi()  {
        return view('registrasi');
    }

    function registrasiSubmit(Request $request) {
        $nama = $request->nama;
        $email = $request->email;
        $password = $request->password;

        $cekuser = User::where('email',$email)->first();
        if ($cekuser) {
            return redirect()->back()->with('gagal','email pengguna sudah terdaftar, silahkan gunakan email yang lainnya.');
        }

       $user = new User();
       $user->nama = $nama;
       $user->email = $email;
       $user->password = bcrypt($password);
       $user->level = "konsumen";

       $user->save();
       return redirect('/login');

    }

    function logout()  {
        Auth::logout();
        return redirect('/');
        
    }

    function profil()  {
        $user=Auth::user();
        return view('halaman.profil', compact('user'));
    }

    function profil_update(Request $request) {
        $nama = $request->nama;
        $email = $request->email;

        $user = Auth::user();
        $user->nama = $nama;
        $user->email = $email;

        $user->save();
        return redirect()->back();

    }
    function password_update(Request $request) {
        $password_lama = $request->password_lama;
        $password_baru = $request->password_baru;

        $user = Auth::user();
        
        if (Hash::check($password_lama, $user->password)) {
            $user->password = bcrypt($password_baru);
        } else {
            return redirect()->back()->with('error', 'Password lama salah');
        }

        $user->save();
        return redirect()->back()->with('success', 'Berhasil merubah password');

    }
}
