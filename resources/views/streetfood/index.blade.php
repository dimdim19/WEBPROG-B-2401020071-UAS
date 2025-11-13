<!DOCTYPE html>
<html lang="id">
<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f8f9fa;
    padding: 40px;
}

h1 {
    text-align: center;
    margin-bottom: 40px;
}

.food-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
}

.food-card {
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    width: 300px;
    text-align: center;
    padding: 15px;
}

.food-image {
    width: 100%;
    height: 200px;           /* tinggi seragam */
    object-fit: cover;       /* potong otomatis biar proporsional */
    border-radius: 8px;
}

.food-name {
    font-weight: bold;
    margin-top: 10px;
}

.food-link {
    display: inline-block;
    margin-top: 10px;
    color: #007bff;
    text-decoration: none;
}
.food-link:hover {
    text-decoration: underline;
}
</style>

    <meta charset="UTF-8">
    <title>Streetfood Denpasar Area</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f8f8f8; color: #333; }
        h1 { text-align: center; margin-top: 30px; }
        .container { display: flex; justify-content: center; flex-wrap: wrap; gap: 20px; padding: 20px; }
        .card { background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 300px; text-align: center; padding: 15px; transition: 0.3s; }
        .card:hover { transform: scale(1.03); }
        img { width: 100%; border-radius: 10px; }
        a { text-decoration: none; color: #007bff; font-weight: bold; display: block; margin-top: 10px; }
    </style>

<style>
h1 {
    color: white;              /* warna teks  */
    text-align: center;        /* posisi tengah */
    margin-top: 30px;          /* jarak dari atas */
    text-shadow: 2px 2px 5px rgba(0,0,0,0.4); /* biar teks kelihatan di background */
}
</style>
<style>
body {
    font-family: Arial, sans-serif;
    background-image: url('{{ asset('https://i.pinimg.com/736x/ed/2b/55/ed2b55ef2a9bfa1658c0fd38b883ff7f.jpg') }}');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    color: black; /* ← ini bikin teks jadi hitam */
    padding: 40px;
    position: relative;
}

body::before {
    content: "";
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: inherit;
    background-size: cover;
    background-position: center;
    filter: blur(8px);
    transform: scale(1.1);
    z-index: -2;
}

body::after {
    content: "";
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.15); /* sedikit gelap biar tulisan hitam tetap jelas */
    z-index: -1;
}
</style>



<body>
    <h1>Streetfood Denpasar Area</h1>
    <div class="container">
        @foreach ($streetfoods as $food)
            <div class="card">
                <img src="{{ asset($food['image']) }}" alt="{{ $food['name'] }}" class="food-image">
                <h3>{{ $food['name'] }}</h3>
                <a href="/streetfood/{{ $food['id'] }}">Lihat Detail</a>
            </div>
        @endforeach
    </div>
</body>
</html>
