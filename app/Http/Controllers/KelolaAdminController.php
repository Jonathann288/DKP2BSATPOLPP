<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class KelolaAdminController extends Controller
{
    public function index()
    {
        $admins = User::whereIn('role', ['admin', 'superadmin'])->get();
        return view('superadmin.kelolaAdmin', compact('admins'));
    }

    public function dashboard()
    {
        $adminCount = User::where('role', 'admin')->count();
        $superAdminCount = User::where('role', 'superadmin')->count();

        return view('superadmin.dashboard', compact('adminCount', 'superAdminCount'));
    }

    public function panduan()
    {
        return view('superadmin.panduan');
    }

    public function show($id)
    {
        $admin = User::findOrFail($id);

        // Hanya kirim password asli jika role superadmin
        $password = null;
        if (auth()->user()->role == 'superadmin') {
            // Menyediakan informasi jika superadmin menginginkan melihat password asli
            $password = "Tidak dapat ditampilkan (password terenkripsi)";
        }

        return view('superadmin.kelolaAdmin.show', compact('admin', 'password'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users|min:4',
            'password' => [
                'required',
                'min:8',
                'regex:/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[!@#$%^&*()_\-+=<>?]).+$/'
            ],
            'role' => 'required',
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username ini sudah digunakan.',
            'username.min' => 'Username minimal 4 karakter.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.regex' => 'Password harus mengandung huruf besar, huruf kecil, angka, dan karakter spesial.',
        ]);

        User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->back()->with('success', 'Admin berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $admin = User::findOrFail($id);

        $request->validate([
            'username' => 'required|min:4|unique:users,username,' . $id,
            'role' => 'required',
            'password' => [
                'nullable',
                'min:8',
                'regex:/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[!@#$%^&*()_\-+=<>?]).+$/'
            ],
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username ini sudah digunakan.',
            'username.min' => 'Username minimal 4 karakter.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.regex' => 'Password harus mengandung huruf besar, huruf kecil, angka, dan karakter spesial.',
        ]);

        $data = [
            'username' => $request->username,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $admin->update($data);

        return redirect()->back()->with('success', 'Data admin berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $admin = User::findOrFail($id);
        $admin->delete();

        return redirect()->back()->with('success', 'Admin berhasil dihapus!');
    }
}
