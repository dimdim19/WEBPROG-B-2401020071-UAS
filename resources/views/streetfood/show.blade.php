<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $streetfood['name'] }}</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; color: #333; padding: 40px; }
        .card { max-width: 700px; margin: 0 auto; background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); padding: 20px; }
        img { width: 100%; border-radius: 10px; }
        h1 { margin-top: 20px; }
        p { margin-top: 10px; line-height: 1.6; }
        a { display: inline-block; margin-top: 20px; text-decoration: none; color: #007bff; }
    </style>
</head>
<body>
    <div class="card">
        <img src="{{ $streetfood['image'] }}" alt="{{ $streetfood['name'] }}">
        <h1>{{ $streetfood['name'] }}</h1>
        <p>{{ $streetfood['description'] }}</p>
        <p><strong>Lokasi:</strong> {{ $streetfood['location'] }}</p>
        <p><strong>No Tlp:</strong> {{ $streetfood['no_tlp'] }}</p>
        <a href="/">← Kembali ke daftar</a>
         <a href="{{ url('/streetfood/' . request()->route('id') . '/menu') }}" 
   style="display:inline-block; padding:10px 20px; background:#007bff; color:white; border-radius:8px; text-decoration:none;">
   🍽️ Lihat Menu
</a>
    </div>
</body>
</html>
