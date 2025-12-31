<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function show()
    {
        return view('login');
    }

    public function doLogin(Request $r)
    {
        $email = $r->input('email');
        $pass  = $r->input('password');

        $m = DB::table('merchants')->where('email', $email)->first();

        if ($m && Hash::check($pass, $m->password_hash)) {
            session([
                'uid' => $m->id,
                'merchant_name' => $m->name,
            ]);
            return redirect('/dashboard');
        }

        return back()->with('err', 'Email / password salah');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }
}
