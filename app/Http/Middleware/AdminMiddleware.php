<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $adminId = session('admin_id');
        $role = session('role');

        if (!$adminId) {
            return redirect()->route('admin.login')
                ->withErrors(['username' => 'Silakan login terlebih dahulu.']);
        }

        if ($role !== 'admin') {
            return redirect()->route('admin.login')
                ->withErrors(['username' => 'Akses Admin ditolak.']);
        }

        return $next($request);
    }
}
