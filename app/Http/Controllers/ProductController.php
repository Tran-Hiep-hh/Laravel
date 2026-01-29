<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function showLoginForm()
    {
        return response()->view('auth.login');
    }

    public function handleLogin(Request $request)
    {
        $username = trim((string) $request->input('username', ''));
        $password = trim((string) $request->input('password', ''));

        if ($username === 'tranvanhiep' && $password === '0018367') {
            $request->session()->put('logged_in', true);
            $request->session()->put('username', $username);

            return redirect()->route('home');
        }

        return redirect()
            ->back()
            ->withInput($request->only('username'))
            ->with('error', 'Sai tài khoản hoặc mật khẩu');
    }
}
