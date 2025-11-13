<!DOCTYPE html>
<html>
<head>
    <title>Menu {{ $streetfood['name'] }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fafafa;
            margin: 0;
            padding: 40px;
            text-align: center;
        }
        .menu-card {
            display: inline-block;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin: 10px;
            width: 250px;
        }
        .menu-card h3 { margin-bottom: 5px; }
        .menu-card p { color: #555; }
        a {
            text-decoration: none;
            color: #007bff;
        }
    </style>
</head>
<body>
    <h1>🍴 Menu di {{ $streetfood['name'] }}</h1>
    @foreach ($streetfood['menu'] as $item)
        <div class="menu-card">
            <h3>{{ $item['nama'] }}</h3>
            <p>{{ $item['harga'] }}</p>
        </div>
    @endforeach

    <br><br>
    <a href="{{ url('/streetfood/' . request()->route('id')) }}">← Kembali ke Detail</a>
</body>
</html>
