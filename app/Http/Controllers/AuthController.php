<?php
// app/Http/Controllers/AuthController.php
// app/Http/Controllers/AuthController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan form register
    public function showRegisterForm()
    {
        return view('register');
    }

    // Menangani proses registrasi
   // app/Http/Controllers/AuthController.php
public function register(Request $request)
{
    // Validasi input
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6|confirmed',  // Password dan konfirmasi password harus sama
    ]);

    // Simpan data pengguna ke dalam tabel users
    $user = new User();
    $user->name = $request->name;
    $user->email = $request->email;
    $user->password = Hash::make($request->password); // Enkripsi password
    $user->save();

    // Redirect ke halaman login setelah registrasi
    return redirect()->route('login')->with('success', 'Akun berhasil dibuat, silakan login.');
}


    // Menampilkan form login
    public function showLoginForm()
    {
        return view('login');
    }

    // Menangani proses login
    public function login(Request $request)
    {
        // Validasi input login
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // Autentikasi menggunakan email dan password
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            // Login sukses, arahkan ke halaman dashboard atau halaman lain
            return view('beranda'); // Sesuaikan dengan rute yang ada
        } else {
            // Jika login gagal
            return back()->withErrors(['email' => 'Email atau password salah']);
        }
    }

    // Logout pengguna
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}