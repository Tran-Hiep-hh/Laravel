<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Product - Add</title>
    <style>
        body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif;margin:24px;line-height:1.4}
        .wrap{max-width:720px}
        label{display:block;font-weight:600;margin-top:12px}
        input{width:100%;padding:10px 12px;border:1px solid #d1d5db;border-radius:10px;margin-top:6px}
        .row{display:flex;gap:10px;align-items:center;margin-top:14px}
        .btn{display:inline-block;background:#2563eb;color:#fff;padding:10px 12px;border-radius:10px;text-decoration:none;border:none;cursor:pointer}
        .btn.secondary{background:#111827}
        .errors{background:#fef2f2;border:1px solid #fecaca;color:#7f1d1d;padding:10px 12px;border-radius:12px;margin-top:12px}
        .muted{color:#6b7280}
    </style>
</head>
<body>
<div class="wrap">
    <h1>Thêm mới sản phẩm</h1>
    <div class="muted">Route: <code>/product/add</code></div>

    @if ($errors->any())
        <div class="errors">
            <div><b>Lỗi:</b></div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="post" action="{{ route('product.store') }}">
        @csrf
        <label for="name">Tên sản phẩm</label>
        <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Ví dụ: Bút chì" required>

        <label for="price">Giá (VND)</label>
        <input id="price" name="price" type="number" value="{{ old('price') }}" min="0" step="1" placeholder="Ví dụ: 15000" required>

        <div class="row">
            <button class="btn" type="submit">Lưu</button>
            <a class="btn secondary" href="{{ route('product.index') }}">Quay lại danh sách</a>
        </div>
    </form>
</div>
</body>
</html>
