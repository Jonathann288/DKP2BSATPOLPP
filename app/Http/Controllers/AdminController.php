<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            session(['admin_id' => $user->id, 'role' => $user->role]);

            if ($user->role === 'superadmin') {
                return redirect()->route('superadmin.dashboard')
                    ->with('success', 'Login berhasil sebagai Super Admin!');
            } else {
                return redirect()->route('admin.dashboardAdmin')
                    ->with('success', 'Login berhasil sebagai Admin!');
            }
        }

        return back()->withErrors(['username' => 'Username atau password salah.']);
    }

    /**
     * Logout umum (Admin & Superadmin)
     */
    public function logout()
    {
        session()->forget(['admin_id', 'role']);
        return redirect()->route('admin.login')->with('success', 'Berhasil logout.');
    }

    /**
     * Logout khusus Super Admin
     */
    public function logoutSuperAdmin()
    {
        if (session('role') === 'superadmin') {
            session()->forget(['admin_id', 'role']);
            return redirect()->route('admin.login')->with('success', 'Super Admin berhasil logout.');
        }

        return redirect()->back()->with('error', 'Akses tidak diizinkan.');
    }
}
