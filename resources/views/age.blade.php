<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nhập tuổi</title>
</head>
<body>
    <form method="post" action="{{ route('age.store') }}">
        @csrf
        <label>
            Nhập tuổi:
            <input type="number" name="age" min="0" required>
        </label>
        <button type="submit">Lưu</button>
    </form>
</body>
</html>
