<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Menu {{ $streetfood->name }}</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fafafa;
            margin: 0;
            padding: 40px;
            text-align: center;
        }

        h1 {
            margin-bottom: 40px;
        }

        /* GRID AGAR SEJAJAR */
        .menu-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            max-width: 1000px;
            margin: 0 auto;
        }

        .menu-card {
            background: white;
            padding: 20px;
            border-radius: 14px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.1);
            text-align: center;
        }

        .menu-card img {
            width: 100%;
            height: 300px;          /* KUNCI SEJAJAR */
            object-fit: cover;      /* POTONG RAPI */
            border-radius: 10px;
            margin-bottom: 12px;
        }

        .menu-card h3 {
            margin: 10px 0 5px;
        }

        .menu-card p {
            color: #555;
            font-weight: bold;
        }

        a {
            text-decoration: none;
            color: #007bff;
        }

        .back {
            margin-top: 40px;
            display: inline-block;
        }
    </style>
</head>
<body>

    <h1>🍴 Menu {{ $streetfood->name }}</h1>

    <div class="menu-container">
        @forelse ($streetfood->menus as $menu)
            <div class="menu-card">

                {{-- GAMBAR MENU --}}
                @if ($menu->image)
                    <img 
                        src="{{ $menu->image ?? 'https://via.placeholder.com/300x200?text=No+Image' }}" 
                        alt="{{ $menu->nama }}"
                    >
                @else
                    <img src="https://via.placeholder.com/300x200?text=No+Image" alt="No Image">
                @endif

                <h3>{{ $menu->nama }}</h3>
                <p>Rp{{ number_format($menu->harga, 0, ',', '.') }}</p>
            </div>
        @empty
            <p>Menu belum tersedia</p>
        @endforelse
    </div>

    <a class="back" href="{{ url('/streetfood/' . $streetfood->id) }}">← Kembali ke Detail</a>

</body>
</html>
