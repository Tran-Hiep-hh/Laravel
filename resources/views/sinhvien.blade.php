<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sinh viên</title>
    <style>
        body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif;margin:24px;line-height:1.4}
        .card{border:1px solid #e5e7eb;border-radius:12px;padding:16px;max-width:820px}
        .muted{color:#6b7280}
        a{color:#2563eb;text-decoration:none}
        a:hover{text-decoration:underline}
        code{background:#f3f4f6;padding:2px 6px;border-radius:8px}
    </style>
</head>
<body>
    <div class="card">
        <h1>Thông tin sinh viên</h1>
        <p><b>Họ tên:</b> {{ $name }}</p>
        <p><b>MSSV:</b> {{ $mssv }}</p>

        <p class="muted">Route: <code>/sinhvien/{name?}/{mssv?}</code> (mặc định: "Luong Xuan Hieu" và "123456")</p>

        <p>
            <a href="{{ route('home') }}">Home</a>
        </p>
    </div>
</body>
</html>
