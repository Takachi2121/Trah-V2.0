<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Session;

class AuthController extends Controller
{
    public function adminLogin()
    {
        return view('admin.login');
    }
    public function authLogin(Request $request)
    {
        // Validasi input
        $request->validate([
            'emailUser' => 'required|email',
            'passUser' => 'required'
        ]);

        // Ambil user dari database berdasarkan email
        $user = User::where('email', $request->emailUser)->first();

        // Cek apakah user ada dan password cocok
        if (!$user || !Hash::check($request->passUser, $user->password)) {
            return back()->withErrors(['login' => 'Email atau password salah'])->withInput();
        }

        // Simpan data login ke session
        Session::put('login_user', $user->id);
        Session::put('login_user_email', $user->email);

        // Redirect ke halaman galeri admin
        return redirect()->route('galeriTrah')->with('success', 'Login berhasil');
    }

    public function logout(){
        Session::flush();
        return redirect()->route('adminLogin')->with('success', 'Logout berhasil');
    }
}
