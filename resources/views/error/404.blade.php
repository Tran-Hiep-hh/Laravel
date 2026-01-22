<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 - Not Found</title>
    <style>
        body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif;margin:24px;line-height:1.4}
        .card{border:1px solid #fee2e2;background:#fff;border-radius:12px;padding:16px;max-width:820px}
        h1{margin:0 0 8px}
        .muted{color:#6b7280}
        a{color:#2563eb;text-decoration:none}
        a:hover{text-decoration:underline}
    </style>
</head>
<body>
    <div class="card">
        <h1>404 - Không tìm thấy trang</h1>
        <p class="muted">Route bạn truy cập không tồn tại.</p>
        <p><a href="{{ route('home') }}">Quay về Home</a></p>
    </div>
</body>
</html>
