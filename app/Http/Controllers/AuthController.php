<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function signIn()
    {
        return response()->view('signin');
    }


public function checkSignIn(Request $request)
{
    $username   = $request->input('username');
    $password   = $request->input('password');
    $repass     = $request->input('repass');
    $mssv       = $request->input('mssv');
    $lopmonhoc  = $request->input('lopmonhoc');
    $gioitinh   = $request->input('gioitinh');

    // Thông tin sinh viên mẫu (đề bài cho)
    if (
        $username === 'HiepTV' &&
        $password === '123' &&
        $repass === '123' &&
        $mssv === '0018367' &&
        $lopmonhoc === '67PM1' &&
        $gioitinh === 'nam'
    ) {
        return "Đăng ký thành công!";
    }

    return "Đăng ký thất bại";
}

}
