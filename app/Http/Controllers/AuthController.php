<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Paksa username ke huruf kecil dan hapus spasi berlebih (mengatasi auto-capital keyboard HP)
        $username = strtolower(trim($request->username));
        $password = $request->password;

        $this->buatAdminPertama();

        if (Auth::attempt(['username' => $username, 'password' => $password], $request->filled('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'username' => 'Nama pengguna atau kata sandi salah.',
        ])->onlyInput('username');
    }

    /** Akun admin pertama diambil dari pengaturan server, hanya selama belum ada pengguna sama sekali. */
    private function buatAdminPertama(): void
    {
        $username = strtolower(trim((string) config('buku.admin_username')));
        $password = (string) config('buku.admin_password');
        if ($username === '' || strlen($password) < 8 || User::query()->exists()) {
            return;
        }

        User::create([
            'name' => 'Administrator',
            'username' => $username,
            'email' => $username . '@localhost',
            'password' => Hash::make($password),
            'role' => 'admin',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('dashboard');
    }
}
