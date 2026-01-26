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
            return response('Chào Trần Văn Hiệp');
        }

        return response('Sai tài khoản hoặc mật khẩu', 401);
    }
}
