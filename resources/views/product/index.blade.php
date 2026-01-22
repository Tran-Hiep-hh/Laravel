<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Product - Index</title>
    <style>
        body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif;margin:24px;line-height:1.4}
        .wrap{max-width:980px}
        .top{display:flex;align-items:center;justify-content:space-between;gap:12px}
        .btn{display:inline-block;background:#2563eb;color:#fff;padding:10px 12px;border-radius:10px;text-decoration:none}
        .btn:hover{filter:brightness(0.95)}
        .btn.secondary{background:#111827}
        table{width:100%;border-collapse:collapse;margin-top:12px}
        th,td{border:1px solid #e5e7eb;padding:10px;text-align:left}
        th{background:#f9fafb}
        .muted{color:#6b7280}
        .flash{background:#ecfeff;border:1px solid #a5f3fc;color:#155e75;padding:10px 12px;border-radius:12px;margin:12px 0}
        a{color:#2563eb;text-decoration:none}
        a:hover{text-decoration:underline}
    </style>
</head>
<body>
<div class="wrap">
    <div class="top">
        <div>
            <h1>Danh sách sản phẩm</h1>
            <div class="muted">Route: <code>/product</code></div>
        </div>
        <div>
            <a class="btn" href="{{ route('product.add') }}">+ Thêm mới sản phẩm</a>
            <a class="btn secondary" href="{{ route('home') }}">Home</a>
        </div>
    </div>

    @if (session('status'))
        <div class="flash">{{ session('status') }}</div>
    @endif

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Tên</th>
            <th>Giá (VND)</th>
            <th>Link</th>
        </tr>
        </thead>
        <tbody>
        @foreach($products as $p)
            <tr>
                <td>{{ $p['id'] }}</td>
                <td>{{ $p['name'] }}</td>
                <td>{{ number_format((int)$p['price']) }}</td>
                <td><a href="{{ route('product.show', ['id' => $p['id']]) }}">Xem /product/{{ $p['id'] }}</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <p class="muted" style="margin-top:12px;">
        Ghi chú: <code>/product/{id}</code> nhận <b>id kiểu chuỗi</b>, và nếu thiếu id thì mặc định là <b>123</b>.
    </p>
</div>
</body>
</html>
