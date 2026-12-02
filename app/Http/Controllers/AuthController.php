<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showAuthForm()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('agent.dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login_id' => 'required|string',
            'password' => 'required|string',
        ], [
            'login_id.required' => 'Nomor HP atau Email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Cek apakah input berupa email atau nomor HP
        $fieldType = filter_var($request->login_id, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        $user = User::where($fieldType, $request->login_id)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withInput()->withErrors(['login_id' => 'Nomor HP/Email atau Password salah!']);
        }

        if ($user->status === 'suspended') {
            return back()->withInput()->withErrors(['login_id' => 'Akun Anda dinonaktifkan. Hubungi Admin CS.']);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $user->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('agent.dashboard');
    }

    public function register(Request $request)
    {
        $request->validate([
            'store_name' => 'required|string|max:100',
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20|unique:users,phone',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'pin' => 'required|digits:6',
        ], [
            'phone.unique' => 'Nomor HP sudah terdaftar.',
            'email.unique' => 'Email sudah terdaftar.',
            'pin.digits' => 'PIN Transaksi wajib 6 digit angka.',
        ]);

        $user = User::create([
            'role' => 'agent',
            'store_name' => $request->store_name,
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'pin' => Hash::make($request->pin),
            'balance' => 0,
            'status' => 'active', // Langsung aktif agar bisa langsung dites
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('agent.dashboard')->with('success', 'Pendaftaran konter berhasil! Selamat datang di SakuData.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}