<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function index() {
        return view('auth.auth');
    }

    public function login(Request $request) {
        $validate = $request->validate([
            'username_login' => 'required',
            'password_login' => 'required'
        ]);

        try {
            $credentials = [
                'username' => $validate['username_login'],
                'password' => $validate['password_login']
            ];

            $user = User::where('username', $credentials['username'])->first();
            if(!$user || !Hash::check($credentials['password'], $user->password)) {
                return redirect()->back()->with('error', 'Username Atau Password Salah');
            }

            $is_aktif = $user->is_aktif;
            if($is_aktif == 0) {
                return redirect()->back()->with('error', 'Akun Anda Belum Diaktifasi');
            }

            Auth::login($user);

            $request->session()->regenerate();

            return redirect()->route('dashboard');

        } catch(Exception $e) {
            return redirect()->back()->with('error', 'Gagal Melakukan Login');
        }
    }

    public function logout(Request $request) {
        try {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login');

        } catch(Exception $e) {
            return redirect()->route('dashboard')->with('error', 'Gagal Melakukan Logout');
        }
    }

    public function register(Request $request) {
        $request->session()->flash('halaman_register', true);
        $validate = $request->validate([
            'nama' => 'required|min:3',
            'username' => 'required|min:3|unique:user,username',
            'password' => 'required|min:5|confirmed'
        ]);
        
        try {

            $validate['password'] = Hash::make($validate['password']);
            $validate['role_id'] = 2; // otomatis menjadi user

            User::create($validate);

            $request->session()->forget('halaman_register');

            return redirect()->route('login')->with('sukses', 'Berhasil Registrasi, Tunggu Aktifasi');
        } catch(Exception $e) {
            return redirect()->back()->with('error', 'Gagal Melakukan Registrasi')->with('halaman_register', true);
        }
        
    }
}
