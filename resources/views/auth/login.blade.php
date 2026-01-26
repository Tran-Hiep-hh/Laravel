<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng nhập</title>
</head>
<body>
    <form method="post" action="{{ route('login.submit') }}">
        @csrf
        <label>
            Tài khoản:
            <input type="text" name="username" required>
        </label>
        <br>
        <label>
            Mật khẩu:
            <input type="password" name="password" required>
        </label>
        <br>
        <button type="submit">Đăng nhập</button>
    </form>
</body>
</html>
