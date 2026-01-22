<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Product - Show</title>
    <style>
        body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif;margin:24px;line-height:1.4}
        .card{border:1px solid #e5e7eb;border-radius:12px;padding:16px;max-width:720px}
        a{color:#2563eb;text-decoration:none}
        a:hover{text-decoration:underline}
        .muted{color:#6b7280}
    </style>
</head>
<body>
    <div class="card">
        <h1>Chi tiết sản phẩm</h1>
        <p><b>ID:</b> {{ $id }}</p>
        <p class="muted">Route: <code>/product/{id}</code> (id kiểu chuỗi, mặc định 123)</p>

        <p>
            <a href="{{ route('product.index') }}">Quay lại /product</a>
            &nbsp;|&nbsp;
            <a href="{{ route('home') }}">Home</a>
        </p>
    </div>
</body>
</html>
