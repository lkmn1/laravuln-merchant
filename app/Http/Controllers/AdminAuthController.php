<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function show()
    {
        return view('admin/login');
    }

    public function doLogin(Request $r)
    {
        $email = $r->input('email');
        $pass  = $r->input('password');

        $a = DB::table('admins')->where('email', $email)->first();

        if ($a && Hash::check($pass, $a->password_hash)) {
            session([
                'admin_uid' => $a->id,
                'admin_name' => $a->name,
                'admin_role' => $a->role,
            ]);
            return redirect('/admin/dashboard');
        }

        return back()->with('err', 'Email / password admin salah');
    }

    public function logout()
    {
        session()->forget(['admin_uid','admin_name','admin_role']);
        return redirect('/admin/login');
    }
}
