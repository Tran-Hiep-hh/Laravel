<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home</title>
    <style>
        body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif;margin:24px;line-height:1.4}
        .card{border:1px solid #e5e7eb;border-radius:12px;padding:16px;max-width:820px}
        a{color:#2563eb;text-decoration:none}
        a:hover{text-decoration:underline}
        ul{margin:8px 0 0 18px}
        .muted{color:#6b7280}
    </style>
</head>
<body>
    <div class="card">
        <h1>Trang Home</h1>
        <p class="muted">Bài tập route + view Laravel.</p>

        <h2>Liên kết nhanh</h2>
        <ul>
            <li><a href="{{ route('product.index') }}">/product</a> (danh sách sản phẩm)</li>
            <li><a href="{{ route('product.add') }}">/product/add</a> (form thêm mới) — ví dụ gọi route theo tên</li>
            <li><a href="{{ route('product.show', ['id' => '123']) }}">/product/123</a> (xem sản phẩm theo id)</li>
            <li><a href="{{ route('sinhvien') }}">/sinhvien</a> (mặc định name, mssv)</li>
            <li><a href="{{ route('sinhvien', ['name' => 'Luong Xuan Hieu', 'mssv' => '123456']) }}">/sinhvien/Luong%20Xuan%20Hieu/123456</a></li>
            <li><a href="{{ route('banco', ['n' => 8]) }}">/banco/8</a> (bàn cờ 8×8)</li>
        </ul>

        <p class="muted" style="margin-top:12px;">Gợi ý: gõ một URL không tồn tại để xem trang <code>error.404</code>.</p>
    </div>
</body>
</html>
