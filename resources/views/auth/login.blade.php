<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng nhập</title>
</head>
<body>
    @if (session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif
    <form method="post" action="{{ route('login.submit') }}">
        @csrf
        <label>
            Tài khoản:
            <input type="text" name="username" value="{{ old('username') }}" required>
        </label>
        <br>
        <label>
            Mật khẩu:
            <input type="password" name="password" required>
        </label>
        <br>
        <button type="submit">Đăng nhập</button><br>
        <button type="button" onclick="window.location.href='{{ route('signin') }}'">Đăng ký</button>
    </form>
</body>
</html>
