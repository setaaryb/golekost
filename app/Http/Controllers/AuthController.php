<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function daftar(Request $request)
    {
        $request->merge(['email' => Str::lower((string) $request->input('email'))]);
        $data = $request->validate([
            'role' => 'required|in:pelanggan,owner',
            'nama_lengkap' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users,email',
            'no_hp' => ['required', 'regex:/^[0-9+]{9,15}$/'],
            'nama_bank' => 'exclude_unless:role,owner|required|string|max:50',
            'no_rekening' => ['exclude_unless:role,owner', 'required', 'regex:/^[0-9]{6,20}$/'],
            'password' => 'required|string|min:8|confirmed',
        ]);
        $data['status_akun'] = $data['role'] === 'owner' ? 'pending' : 'aktif';

        Auth::login(User::create($data));
        $request->session()->regenerate();

        return $this->keDashboard($data['role'])->with('success', 'Pendaftaran berhasil.');
    }

    public function masuk(Request $request)
    {
        $data = $request->validate(['role' => 'required|in:pelanggan,owner', 'email' => 'required|email', 'password' => 'required']);

        return $this->proses($request, $data['role']);
    }

    public function masukAdmin(Request $request)
    {
        $request->validate(['email' => 'required|email', 'password' => 'required']);

        return $this->proses($request, 'admin');
    }

    public function keluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda')->with('success', 'Anda sudah keluar.');
    }

    private function proses(Request $request, string $role)
    {
        $email = Str::lower((string) $request->input('email'));
        $kunci = 'masuk|'.$email.'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($kunci, 5)) {
            throw ValidationException::withMessages(['email' => 'Terlalu banyak percobaan. Coba lagi dalam '.RateLimiter::availableIn($kunci).' detik.']);
        }

        if (! Auth::attempt(['email' => $email, 'password' => $request->input('password'), 'role' => $role])) {
            RateLimiter::hit($kunci);
            throw ValidationException::withMessages(['email' => 'Email, password, atau peran tidak cocok.']);
        }

        RateLimiter::clear($kunci);

        if ($request->user()->status_akun === 'diblokir') {
            Auth::logout();
            throw ValidationException::withMessages(['email' => 'Akun Anda diblokir.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route($role.'.beranda'));
    }

    private function keDashboard(string $role)
    {
        return redirect()->route($role.'.beranda');
    }
}
