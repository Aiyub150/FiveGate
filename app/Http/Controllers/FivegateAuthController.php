<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;

class FivegateAuthController extends Controller
{
    public function home(Request $request)
    {
        return view('home', [
            'openLogin' => $request->boolean('login') || session()->has('open_login'),
        ]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'uid' => ['required', 'string', 'max:50'],
            'nama' => ['required', 'string', 'max:100'],
        ]);

        $uid = trim($credentials['uid']);
        $nama = trim($credentials['nama']);
        $pengguna = Pengguna::where('uid', $uid)
            ->get()
            ->first(fn (Pengguna $pengguna) => strcasecmp($pengguna->nama, $nama) === 0);

        if (! $pengguna) {
            return redirect()
                ->route('home', ['login' => 1])
                ->withErrors([
                    'login' => 'UID dan nama tidak cocok dengan data pengguna.',
                ])
                ->withInput()
                ->with('open_login', true);
        }

        $request->session()->regenerate();
        $request->session()->put('fivegate_user', [
            'id' => (string) $pengguna->id,
            'uid' => $pengguna->uid,
            'nama' => $pengguna->nama,
            'role' => strtolower((string) ($pengguna->role ?? 'karyawan')),
        ]);

        return redirect()->intended(route('fivegate.dashboard'));
    }

    public function logout(Request $request)
    {
        $request->session()->forget('fivegate_user');
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
