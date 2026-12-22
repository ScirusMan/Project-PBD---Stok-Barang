<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Menggunakan PDO dan SQL langsung
        $pdo = DB::connection()->getPdo();

        $stmt = $pdo->prepare(
            'SELECT iduser, username, password, idrole
             FROM user
             WHERE username = :username
             LIMIT 1'
        );

        $stmt->execute([
            'username' => $request->username
        ]);

        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$user || !Hash::check($request->password, $user['password'])) {
            return back()->withErrors([
                'username' => 'Username atau password salah.'
            ])->onlyInput('username');
        }

        $roles = [
            1 => 'admin',
            2 => 'kasir',
            3 => 'gudang',
        ];

        if (!isset($roles[$user['idrole']])) {
            return back()->withErrors([
                'username' => 'Role akun tidak dikenali.'
            ]);
        }

        $request->session()->regenerate();

        session([
            'iduser' => $user['iduser'],
            'username' => $user['username'],
            'idrole' => $user['idrole'],
            'role' => $roles[$user['idrole']],
        ]);

        return redirect()->route($roles[$user['idrole']] . '.dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
