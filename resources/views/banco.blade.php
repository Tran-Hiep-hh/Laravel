<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bàn cờ {{ $n }}×{{ $n }}</title>
    <style>
        body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif;margin:24px;line-height:1.4}
        .wrap{max-width:980px}
        .muted{color:#6b7280}
        table{border-collapse:collapse;margin-top:12px}
        td{width:34px;height:34px;border:1px solid #111827}
        .black{background:#111827}
        .white{background:#f9fafb}
        a{color:#2563eb;text-decoration:none}
        a:hover{text-decoration:underline}
    </style>
</head>
<body>
<div class="wrap">
    <h1>Bàn cờ vua {{ $n }}×{{ $n }}</h1>
    <div class="muted">Route: <code>/banco/{n}</code> (n là số, hiện giới hạn 1..20 để dễ nhìn)</div>

    <table aria-label="Chessboard">
        @for ($row = 0; $row < $n; $row++)
            <tr>
                @for ($col = 0; $col < $n; $col++)
                    @php($isBlack = (($row + $col) % 2) === 1)
                    <td class="{{ $isBlack ? 'black' : 'white' }}"></td>
                @endfor
            </tr>
        @endfor
    </table>

    <p style="margin-top:12px;"><a href="{{ route('home') }}">Home</a></p>
</div>
</body>
</html>
